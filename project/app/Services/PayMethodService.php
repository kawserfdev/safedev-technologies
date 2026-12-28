<?php

namespace App\Services;

use App\Models\PayMethod;
use App\Models\PaymentTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PayMethodService
{
    /** Saved method rows of an owner (null = admin), keyed by method. */
    public function savedFor(?int $merchantId)
    {
        if (! \Illuminate\Support\Facades\Schema::hasTable('pay_methods')) {
            return collect();
        }

        return PayMethod::query()
            ->when($merchantId, fn ($q) => $q->where('merchant_id', $merchantId), fn ($q) => $q->whereNull('merchant_id'))
            ->whereIn('method', PayMethod::typesFor($merchantId))
            ->get()
            ->keyBy('method');
    }

    /**
     * Methods a customer can pay a transaction with, keyed by method:
     * label, kind, color, number, account_type (wallet), details / qr / note (manual).
     */
    public function checkoutMethods(PaymentTransaction $txn): array
    {
        $merchantId = $txn->merchant_id ? (int) $txn->merchant_id : null;
        $methods = [];

        if (! $merchantId) {
            foreach (app(CreativePayService::class)->paymentMethods() as $key => $m) {
                $methods[$key] = $m + ['kind' => 'wallet'];
            }
        }

        foreach ($this->savedFor($merchantId) as $key => $row) {
            if (! $row->enabled || ! $row->isComplete()) {
                continue;
            }
            $methods[$key] = $this->present($row);
        }

        return $methods;
    }

    public function present(PayMethod $row): array
    {
        $type = $row->type();
        $data = [
            'label' => $type['label'],
            'kind'  => $type['kind'],
            'color' => $type['color'],
            'number' => '',
        ];

        if ($type['kind'] === 'wallet') {
            $data['number'] = (string) $row->get('number');
            $data['account_type'] = PaymentInstructionService::normalizeType($row->get('account_type', 'personal'));
        }

        if ($row->method === 'bank') {
            $data['number'] = (string) $row->get('account_number');
            $data['details'] = array_filter([
                'ব্যাংক'          => $row->get('bank_name'),
                'অ্যাকাউন্টের নাম' => $row->get('account_name'),
                'অ্যাকাউন্ট নম্বর' => $row->get('account_number'),
                'ব্রাঞ্চ'          => $row->get('branch'),
                'রাউটিং নম্বর'     => $row->get('routing_number'),
            ]);
            $data['note'] = $row->get('note');
        }

        if ($row->method === 'bangla_qr') {
            $data['details'] = array_filter(['মার্চেন্ট' => $row->get('merchant_name')]);
            $data['qr'] = $row->qrImageUrl();
            $data['note'] = $row->get('note');
        }

        return $data;
    }

    /** Switches a saved method on/off; a method can only be switched on once its required fields are filled. */
    public function toggle(?int $merchantId, string $method): array
    {
        abort_unless(in_array($method, PayMethod::typesFor($merchantId), true), 404);

        $row = $this->savedFor($merchantId)->get($method);
        $label = PayMethod::TYPES[$method]['label'];

        if (! $row || (! $row->enabled && ! $row->isComplete())) {
            return ['error', "আগে {$label} এর তথ্য দিয়ে সেভ করুন, তারপর চালু করুন।"];
        }

        $row->update(['enabled' => ! $row->enabled]);

        return ['success', $label . ($row->enabled ? ' চালু করা হয়েছে।' : ' বন্ধ করা হয়েছে।')];
    }

    /** Validates and stores one method form; secret fields left blank keep their saved value. */
    public function saveFromRequest(Request $request, ?int $merchantId, string $method): PayMethod
    {
        abort_unless(in_array($method, PayMethod::typesFor($merchantId), true), 404);

        $type = PayMethod::TYPES[$method];
        $row = PayMethod::firstOrNew(['merchant_id' => $merchantId, 'method' => $method]);
        $old = $row->config ?? [];
        $enabled = $request->boolean('enabled');
        $config = [];
        $errors = [];

        foreach ($type['fields'] as $name => $field) {
            $input = "cfg_{$name}";

            if ($field['type'] === 'checkbox') {
                $config[$name] = $request->boolean($input);
                continue;
            }

            if ($field['type'] === 'image') {
                $config[$name] = $old[$name] ?? null;
                if ($request->hasFile($input)) {
                    $file = $request->file($input);
                    if (! $file->isValid() || ! in_array(strtolower($file->getClientOriginalExtension()), ['png', 'jpg', 'jpeg', 'webp'], true)
                        || $file->getSize() > 2 * 1024 * 1024) {
                        $errors[$input] = 'QR ছবি PNG/JPG/WEBP (সর্বোচ্চ 2MB) হতে হবে।';
                        continue;
                    }
                    $name2 = 'qr-' . ($merchantId ?: 'admin') . '-' . Str::random(10) . '.' . strtolower($file->getClientOriginalExtension());
                    try {
                        // Raw bytes via the shared service: local folder or
                        // Supabase bucket depending on MEDIA_STORAGE. QR
                        // images are never recompressed.
                        app(AdminImageUploadService::class)->storePublicContents(
                            (string) file_get_contents($file->getRealPath()),
                            'assets/images/payqr',
                            $name2
                        );
                    } catch (\Throwable $e) {
                        $errors[$input] = 'QR ছবি সেভ করা যায়নি: ' . $e->getMessage();
                        continue;
                    }
                    $config[$name] = $name2;
                }
            } else {
                $value = trim((string) $request->input($input, ''));
                if ($value === '' && PayMethod::isSecretField($field)) {
                    $value = (string) ($old[$name] ?? '');
                }
                if (mb_strlen($value) > 5000) {
                    $errors[$input] = $field['label'] . ' অনেক বড়।';
                }
                if ($name === 'number' && $value !== '' && ! preg_match('/^01[3-9]\d{8}$/', preg_replace('/\D+/', '', $value))) {
                    $errors[$input] = 'সঠিক মোবাইল নম্বর দিন (01XXXXXXXXX)।';
                }
                if ($field['type'] === 'account_type') {
                    $value = PaymentInstructionService::normalizeType($value ?: 'personal');
                }
                $config[$name] = $value;
            }

            if ($enabled && $field['required'] && trim((string) ($config[$name] ?? '')) === '' && ! isset($errors[$input])) {
                $errors[$input] = $field['label'] . ' দিন।';
            }
        }

        if ($errors) {
            throw ValidationException::withMessages($errors);
        }

        $row->fill(['enabled' => $enabled, 'config' => $config])->save();

        return $row;
    }
}
