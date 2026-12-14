<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\GeneralSettings;
use App\Models\PayMethod;
use App\Models\PaymentTransaction;
use App\Services\CreativePayService;
use App\Services\Gateways\BkashTokenizedGateway;
use App\Services\Gateways\NagadGateway;
use App\Services\PayMethodService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function __construct(
        private CreativePayService $pay,
        private PayMethodService $methods
    ) {}

    public function show(string $invoice)
    {
        $txn = $this->pay->findByInvoice($invoice);
        if (!$txn) {
            abort(404, 'পেমেন্ট পাওয়া যায়নি।');
        }

        if ($txn->isPaid()) {
            return redirect($this->successUrl($txn));
        }

        if ($txn->status === 'cancelled') {
            return redirect($txn->cancel_url ?: url('/'));
        }

        $methods = $this->methods->checkoutMethods($txn);
        if (empty($methods)) {
            return view('payment.not_configured');
        }

        $gs = GeneralSettings::first();
        $merchant = $txn->merchant;

        return view('payment.checkout', compact('txn', 'methods', 'gs', 'merchant'));
    }

    public function submit(Request $request, string $invoice)
    {
        $txn = $this->pay->findByInvoice($invoice);
        if (!$txn || $txn->isPaid()) {
            return back()->with('error', 'অবৈধ পেমেন্ট রিকোয়েস্ট।');
        }

        $available = array_filter(
            $this->methods->checkoutMethods($txn),
            fn ($m) => $m['kind'] !== 'api'
        );
        $isManual = ($available[$request->payment_method]['kind'] ?? null) === 'manual';

        $request->validate([
            'payment_method'  => 'required|in:' . implode(',', array_keys($available)),
            'sender_number'   => $isManual ? 'required|string|min:3|max:120' : 'required|string|min:11|max:15',
            'transaction_id'  => $isManual ? 'required|string|min:4|max:32' : 'required|string|min:6|max:32',
        ], [
            'payment_method.required' => 'পেমেন্ট মেথড নির্বাচন করুন।',
            'sender_number.required'  => $isManual ? 'আপনার নাম / অ্যাকাউন্ট নম্বর দিন।' : 'আপনার মোবাইল নম্বর দিন।',
            'transaction_id.required' => $isManual ? 'রেফারেন্স / ট্রানজেকশন নম্বর দিন।' : 'Transaction ID দিন।',
        ]);

        try {
            $this->pay->submitCustomerPayment($txn, [
                'payment_method' => $request->payment_method,
                'sender_number'  => $request->sender_number,
                'transaction_id' => strtoupper(trim($request->transaction_id)),
            ]);
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        $txn->refresh();

        $url = $this->successUrl($txn);
        if ($txn->isPaid()) {
            $msg = 'success';
            $text = 'পেমেন্ট verify হয়েছে! TrxID ও amount মিলেছে।';
        } elseif (!$isManual && $this->pay->smsModeFor($txn)) {
            $msg = 'info';
            if (!empty($txn->admin_note) && str_contains($txn->admin_note, 'mismatch')) {
                $text = 'পেমেন্ট PENDING — SMS-এ TrxID/amount/mobile match হয়নি। সঠিক তথ্য দিয়ে আবার চেষ্টা করুন।';
            } else {
                $text = 'পেমেন্ট PENDING — SMS verify হলে স্বয়ংক্রিয়ভাবে Paid হবে। ১-২ মিনিট অপেক্ষা করে পেজ refresh করুন।';
            }
        } else {
            $msg = 'info';
            $text = 'আপনার পেমেন্ট PENDING। যাচাই করার পর সক্রিয় হবে।';
        }

        return redirect($url)->with($msg, $text);
    }

    /** Starts a bKash / Nagad merchant API payment and redirects to the provider. */
    public function gateway(string $invoice, string $method)
    {
        $txn = $this->pay->findByInvoice($invoice);
        if (!$txn || $txn->isPaid() || $txn->status === 'cancelled') {
            return redirect()->route('payment.checkout.show', $invoice);
        }

        $row = $this->apiMethod($txn, $method);
        if (!$row) {
            return back()->with('error', 'এই পেমেন্ট মেথড এখন চালু নেই।');
        }

        $callback = route('payment.checkout.gateway.callback', [$txn->invoice_id, $method]);

        try {
            if ($method === 'bkash_api') {
                $res = (new BkashTokenizedGateway($row))->create($txn->invoice_id, (float) $txn->amount, $callback);
                $ref = $res['payment_id'];
            } else {
                $res = (new NagadGateway($row))->create($txn->invoice_id, (float) $txn->amount, $callback);
                $ref = $res['payment_ref'];
                $txn->metadata = array_merge($txn->metadata ?? [], ['nagad_order_id' => $res['order_id']]);
            }
        } catch (\Throwable $e) {
            Log::warning('Surokkha Pay gateway start failed', ['invoice' => $invoice, 'method' => $method, 'error' => $e->getMessage()]);

            return redirect()->route('payment.checkout.show', $invoice)
                ->with('error', $e instanceof \RuntimeException ? $e->getMessage() : 'গেটওয়েতে সংযোগ করা যায়নি, আবার চেষ্টা করুন।');
        }

        $txn->gateway_provider = $method;
        $txn->gateway_invoice_id = $ref;
        $txn->save();

        return redirect()->away($res['redirect_url']);
    }

    public function gatewayCallback(Request $request, string $invoice, string $method)
    {
        $txn = $this->pay->findByInvoice($invoice);
        if (!$txn) {
            abort(404);
        }
        if ($txn->isPaid()) {
            return redirect($this->successUrl($txn));
        }

        $row = $this->apiMethod($txn, $method);
        $ref = $method === 'bkash_api' ? $request->query('paymentID') : $request->query('payment_ref_id');
        $status = strtolower((string) $request->query('status'));

        if (!$row || !$ref || $ref !== $txn->gateway_invoice_id) {
            return redirect()->route('payment.checkout.show', $invoice)->with('error', 'অবৈধ গেটওয়ে রেসপন্স।');
        }
        if (!in_array($status, ['success', 'successful'], true)) {
            return redirect()->route('payment.checkout.show', $invoice)->with('error', 'পেমেন্ট সম্পন্ন হয়নি বা বাতিল হয়েছে।');
        }

        try {
            if ($method === 'bkash_api') {
                $result = (new BkashTokenizedGateway($row))->execute($ref);
            } else {
                $result = (new NagadGateway($row))->verify($ref);
                $expectedOrder = $txn->metadata['nagad_order_id'] ?? null;
                if ($result['order_id'] && $expectedOrder && $result['order_id'] !== $expectedOrder) {
                    $result['completed'] = false;
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Surokkha Pay gateway verify failed', ['invoice' => $invoice, 'method' => $method, 'error' => $e->getMessage()]);
            $result = ['completed' => false];
        }

        $amountOk = isset($result['amount']) && $result['amount'] + 0.01 >= (float) $txn->amount;
        if (empty($result['completed']) || !$amountOk) {
            return redirect()->route('payment.checkout.show', $invoice)
                ->with('error', 'পেমেন্ট যাচাই করা যায়নি। টাকা কেটে থাকলে সাপোর্টে যোগাযোগ করুন। Ref: ' . $ref);
        }

        $this->pay->completeFromGateway($txn, $method, (string) ($result['trx_id'] ?: $ref), $result['sender'] ?? null, $ref);

        return redirect($this->successUrl($txn->fresh()))->with('success', 'পেমেন্ট সফল হয়েছে!');
    }

    private function apiMethod(PaymentTransaction $txn, string $method): ?PayMethod
    {
        if (!in_array($method, ['bkash_api', 'nagad_api'], true)) {
            return null;
        }

        $row = $this->methods->savedFor($txn->merchant_id ? (int) $txn->merchant_id : null)->get($method);

        return $row && $row->enabled && $row->isComplete() ? $row : null;
    }

    public function status(string $invoice)
    {
        $txn = $this->pay->findByInvoice($invoice);
        if (!$txn) {
            return response()->json(['ok' => false, 'message' => 'Not found'], 404);
        }

        $result = $this->pay->verify($invoice);

        return response()->json([
            'ok'      => true,
            'status'  => $result['status'] ?? 'PENDING',
            'paid'    => ($result['status'] ?? '') === 'COMPLETED',
            'amount'  => $result['amount'] ?? null,
            'invoice' => $invoice,
        ]);
    }

    public function cancel(string $invoice)
    {
        $txn = $this->pay->findByInvoice($invoice);
        if ($txn && !$txn->isPaid()) {
            $txn->update(['status' => 'cancelled']);
        }
        $cancel = $txn->cancel_url ?? url('/');
        return redirect($cancel)->with('error', 'পেমেন্ট বাতিল হয়েছে।');
    }

    private function successUrl($txn): string
    {
        $base = $txn->redirect_url;
        $sep = str_contains($base, '?') ? '&' : '?';
        return $base . $sep . 'invoice_id=' . urlencode($txn->invoice_id);
    }
}
