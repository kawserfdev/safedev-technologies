<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\GeneralSettings;
use App\Models\PaymentSmsLog;
use App\Models\PaymentTransaction;
use App\Jobs\FireCreativePayWebhook;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CreativePayService
{
    public function __construct(
        private PaymentSmsParser $smsParser
    ) {}

    public function getApiKey(): ?string
    {
        $gs = GeneralSettings::first();

        return $gs->uddoktapay_api_key ?? null;
    }

    public function getPaymentMode(): string
    {
        $gs = GeneralSettings::first();
        $mode = $gs->payment_mode ?? 'sms';

        return in_array($mode, ['sms', 'manual'], true) ? $mode : 'sms';
    }

    public function isSmsVerifyMode(): bool
    {
        return $this->getPaymentMode() === 'sms';
    }

    public function validateAppRequest(Request $request): bool
    {
        $key = $this->getApiKey();
        if (empty($key)) {
            return false;
        }

        return $request->header('X-CREATIVEPAY-APP-KEY') === $key
            || $request->header('X-CREATIVEPAY-API-KEY') === $key;
    }

    /**
     * Owner of an SMS app request: the platform key gives merchant_id null,
     * a merchant API key scopes the SMS to that merchant. Null = unauthorized.
     */
    public function resolveSmsAppOwner(Request $request): ?array
    {
        if ($this->validateAppRequest($request)) {
            return ['merchant_id' => null, 'mode' => $this->getPaymentMode()];
        }

        return null;
    }

    public function resolveAdminFromAppRequest(Request $request): ?Admin
    {
        if (!$this->validateAppRequest($request)) {
            return null;
        }

        $token = trim((string) $request->header('X-CREATIVEPAY-ADMIN-TOKEN', ''));
        if ($token === '') {
            return null;
        }

        return Admin::query()
            ->where('token', $token)
            ->where('role_id', 1)
            ->where('verify', 1)
            ->first();
    }

    public function validateAdminAppRequest(Request $request): bool
    {
        return $this->resolveAdminFromAppRequest($request) !== null;
    }

    public function createCheckout(array $data): array
    {
        $invoiceId = 'CP-' . strtoupper(Str::random(12)) . '-' . time();
        $metadata = array_merge($data['metadata'] ?? [], ['cp_invoice_id' => $invoiceId]);

        PaymentTransaction::create([
            'merchant_id'  => $data['merchant_id'] ?? null,
            'invoice_id'   => $invoiceId,
            'full_name'    => $data['full_name'] ?? 'Customer',
            'email'        => $data['email'] ?? null,
            'amount'       => $data['amount'],
            'metadata'     => $metadata,
            'redirect_url' => $data['redirect_url'],
            'cancel_url'   => $data['cancel_url'] ?? null,
            'webhook_url'  => $data['webhook_url'] ?? null,
            'status'       => 'pending',
            'gateway_provider' => null,
        ]);

        return [
            'invoice_id'  => $invoiceId,
            'payment_url' => route('payment.checkout.show', $invoiceId),
        ];
    }

    public function verify(string $invoiceId): ?array
    {
        $txn = PaymentTransaction::where('invoice_id', $invoiceId)->first();
        if (!$txn) {
            return null;
        }

        if ($this->smsModeFor($txn) && $txn->status === 'pending' && !empty($txn->transaction_id)) {
            $this->retrySmsMatchForTransaction($txn);
            $txn->refresh();
        }

        return $this->formatResponse($txn);
    }

    public function formatResponse(PaymentTransaction $txn): array
    {
        return [
            'status'         => $txn->verifyStatus(),
            'invoice_id'     => $txn->invoice_id,
            'amount'         => (string) $txn->amount,
            'metadata'       => $txn->metadata ?? [],
            'payment_method' => $txn->payment_method
                ? (\App\Models\PayMethod::TYPES[$txn->payment_method]['label'] ?? ucfirst($txn->payment_method))
                : 'Surokkha Pay',
            'transaction_id' => $txn->transaction_id,
            'sender_number'  => $txn->sender_number,
        ];
    }

    public function validateWebhookRequest(Request $request): bool
    {
        $key = $this->getApiKey();
        if (empty($key)) {
            return false;
        }

        return $request->header('X-CREATIVEPAY-API-KEY') === $key;
    }

    public function findByInvoice(string $invoiceId): ?PaymentTransaction
    {
        return PaymentTransaction::where('invoice_id', $invoiceId)->first();
    }

    public function submitCustomerPayment(PaymentTransaction $txn, array $input): PaymentTransaction
    {
        $trxId = strtoupper(trim($input['transaction_id']));
        $method = strtolower(trim($input['payment_method']));
        $isWallet = (\App\Models\PayMethod::kindOf($method) ?? 'wallet') === 'wallet';

        if ($this->isDuplicateTrxId($trxId, $txn->id)) {
            throw new \RuntimeException('এই Transaction ID ইতিমধ্যে ব্যবহার হয়েছে।');
        }

        $txn->update([
            'payment_method'  => $method,
            'sender_number'   => $isWallet
                ? $this->smsParser->normalizePhone($input['sender_number'])
                : mb_substr(trim($input['sender_number']), 0, 120),
            'transaction_id'  => $trxId,
            'status'          => 'pending',
            'paid_at'         => null,
        ]);
        $txn->refresh();

        if ($isWallet && $this->smsModeFor($txn)) {
            $matched = $this->retrySmsMatchForTransaction($txn, $input['sender_number'] ?? null);
            if ($matched) {
                return $txn->fresh();
            }

            $smsLogs = PaymentSmsLog::where('transaction_id', $trxId)
                ->where(fn ($q) => $this->scopeOwner($q, $txn->merchant_id))
                ->get();
            if ($smsLogs->isNotEmpty()) {
                $reason = $this->describeSmsMismatch($txn, $smsLogs->first(), $input['sender_number'] ?? null);
                $txn->update(['admin_note' => $reason]);
            }
        }

        $this->notify($txn, 'pending', 'submitted');

        return $txn->fresh();
    }

    /** SMS verification mode of the transaction's owner (merchant or platform). */
    public function smsModeFor(PaymentTransaction $txn): bool
    {
        if ($txn->merchant_id) {
            return (bool) $txn->merchant?->isSmsVerifyMode();
        }

        return $this->isSmsVerifyMode();
    }

    private function scopeOwner($query, $merchantId)
    {
        return $merchantId ? $query->where('merchant_id', $merchantId) : $query->whereNull('merchant_id');
    }

    /** Customer e-mails only go out for platform payments; merchants are informed by webhook. */
    private function notify(PaymentTransaction $txn, string $event, string $source = 'auto'): void
    {
        if ($txn->merchant_id) {
            return;
        }

        $service = app(PaymentNotificationService::class);
        match ($event) {
            'paid'    => $service->notifyPaid($txn, $source),
            'pending' => $service->notifyPending($txn, $source),
            'failed'  => $service->notifyFailed($txn, $source),
        };
    }

    /** Completes a transaction confirmed by a gateway API (bKash / Nagad merchant). */
    public function completeFromGateway(PaymentTransaction $txn, string $method, string $trxId, ?string $sender, string $gatewayRef): PaymentTransaction
    {
        if ($txn->isPaid()) {
            return $txn;
        }

        $txn->update([
            'status'             => 'completed',
            'paid_at'            => now(),
            'payment_method'     => $method,
            'transaction_id'     => strtoupper($trxId),
            'sender_number'      => $sender,
            'gateway_provider'   => $method,
            'gateway_invoice_id' => $gatewayRef,
            'admin_note'         => null,
        ]);
        $txn->refresh();

        if (! $txn->merchant_id) {
            app(PosOrderActivationService::class)->syncOrderAndActivate($txn->invoice_id);
        }
        $this->fireWebhook($txn);
        $this->notify($txn, 'paid', 'gateway');

        return $txn;
    }

    public function tryMatchPendingBySms(PaymentSmsLog $sms): bool
    {
        $pending = PaymentTransaction::where('transaction_id', $sms->transaction_id)
            ->where('status', 'pending')
            ->where(fn ($q) => $this->scopeOwner($q, $sms->merchant_id))
            ->get();

        foreach ($pending as $txn) {
            if ($this->matchTransactionWithSms($txn, $sms, $txn->sender_number)) {
                return true;
            }

            $txn->update([
                'admin_note' => $this->describeSmsMismatch($txn, $sms, $txn->sender_number),
            ]);
        }

        return false;
    }

    public function retrySmsMatchForTransaction(PaymentTransaction $txn, ?string $customerSender = null): bool
    {
        if ($txn->isPaid() || empty($txn->transaction_id)) {
            return false;
        }

        $sender = $customerSender ?: $txn->sender_number;
        $smsLogs = PaymentSmsLog::where('transaction_id', strtoupper($txn->transaction_id))
            ->where('status', 'available')
            ->where(fn ($q) => $this->scopeOwner($q, $txn->merchant_id))
            ->orderByDesc('id')
            ->get();

        foreach ($smsLogs as $sms) {
            if ($this->matchTransactionWithSms($txn, $sms, $sender)) {
                return true;
            }
        }

        return false;
    }

    public function matchTransactionWithSms(
        PaymentTransaction $txn,
        PaymentSmsLog $sms,
        ?string $customerSender = null
    ): bool {
        if (!$sms->isAvailable() || $txn->isPaid()) {
            return false;
        }

        if (strtoupper($txn->transaction_id ?? '') !== strtoupper($sms->transaction_id ?? '')) {
            return false;
        }

        if (!$this->smsParser->amountsMatch((float) $txn->amount, (float) $sms->amount)) {
            return false;
        }

        $wasPaid = $txn->isPaid();

        $txn->update([
            'status'         => 'completed',
            'paid_at'        => now(),
            'payment_method' => $txn->payment_method ?: $sms->provider,
            'sender_number'  => $txn->sender_number ?: $sms->sender_number,
            'admin_note'     => null,
        ]);

        $sms->update([
            'status'                 => 'matched',
            'payment_transaction_id' => $txn->id,
            'matched_at'             => now(),
        ]);

        $txn->refresh();

        if (!$wasPaid && $txn->isPaid()) {
            if (!$txn->merchant_id) {
                app(PosOrderActivationService::class)->syncOrderAndActivate($txn->invoice_id);
            }
            $this->fireWebhook($txn);
            $this->notify($txn, 'paid');
        }

        return true;
    }

    protected function describeSmsMismatch(
        PaymentTransaction $txn,
        PaymentSmsLog $sms,
        ?string $customerSender = null
    ): string {
        $issues = [];

        if (strtoupper($txn->transaction_id ?? '') !== strtoupper($sms->transaction_id ?? '')) {
            $issues[] = 'TrxID mismatch';
        }

        if (!$this->smsParser->amountsMatch((float) $txn->amount, (float) $sms->amount)) {
            $issues[] = 'amount mismatch (expected ' . $txn->amount . ', SMS ' . $sms->amount . ')';
        }

        if (empty($issues)) {
            return 'SMS পাওয়া গেছে — verify pending';
        }

        return 'SMS verify failed: ' . implode('; ', $issues);
    }

    protected function isDuplicateTrxId(string $trxId, int $excludeId): bool
    {
        return PaymentTransaction::where('transaction_id', $trxId)
            ->where('id', '!=', $excludeId)
            ->whereIn('status', ['pending', 'completed'])
            ->exists();
    }

    public function approve(PaymentTransaction $txn, ?string $note = null, bool $fireWebhook = true): PaymentTransaction
    {
        $wasPaid = $txn->isPaid();

        $txn->update([
            'status'     => 'completed',
            'paid_at'    => now(),
            'admin_note' => $note,
        ]);
        $txn->refresh();

        if ($fireWebhook) {
            $this->fireWebhook($txn);
        }

        if (!$wasPaid && $txn->isPaid()) {
            $this->notify($txn, 'paid', 'admin_approved');
        }

        return $txn;
    }

    public function approveAndActivate(PaymentTransaction $txn, ?string $note = null): bool
    {
        if ($txn->status !== 'pending') {
            return false;
        }

        $this->approve($txn, $note, fireWebhook: false);

        return app(PosOrderActivationService::class)->syncOrderAndActivate($txn->invoice_id);
    }

    public function reject(PaymentTransaction $txn, ?string $note = null): PaymentTransaction
    {
        $txn->update([
            'status'     => 'failed',
            'admin_note' => $note,
        ]);

        $this->notify($txn, 'failed', $note ?? 'Admin rejected');

        return $txn;
    }

    public function fireWebhook(PaymentTransaction $txn): void
    {
        if (empty($txn->webhook_url)) {
            return;
        }

        FireCreativePayWebhook::dispatch($txn->id)->afterResponse();
    }

    public function isConfigured(): bool
    {
        $adminMethods = \Illuminate\Support\Facades\Schema::hasTable('pay_methods')
            && \App\Models\PayMethod::whereNull('merchant_id')->where('enabled', true)->exists();

        if ($this->isSmsVerifyMode()) {
            return (!empty($this->paymentMethods()) && !empty($this->getApiKey())) || $adminMethods;
        }

        return !empty($this->paymentMethods()) || $adminMethods;
    }

    public function paymentMethods(): array
    {
        $gs = GeneralSettings::first();
        $methods = [];

        if (!empty($gs->payment_bkash_number) && ($gs->payment_bkash_enabled ?? true)) {
            $methods['bkash'] = [
                'label'        => 'bKash',
                'number'       => $gs->payment_bkash_number,
                'color'        => '#E2136E',
                'account_type' => PaymentInstructionService::normalizeType($gs->payment_bkash_account_type ?? 'personal'),
            ];
        }
        if (!empty($gs->payment_nagad_number) && ($gs->payment_nagad_enabled ?? true)) {
            $methods['nagad'] = [
                'label'        => 'Nagad',
                'number'       => $gs->payment_nagad_number,
                'color'        => '#F6921E',
                'account_type' => PaymentInstructionService::normalizeType($gs->payment_nagad_account_type ?? 'personal'),
            ];
        }
        if (!empty($gs->payment_rocket_number) && ($gs->payment_rocket_enabled ?? true)) {
            $methods['rocket'] = [
                'label'        => 'Rocket',
                'number'       => $gs->payment_rocket_number,
                'color'        => '#8C3494',
                'account_type' => PaymentInstructionService::normalizeType($gs->payment_rocket_account_type ?? 'personal'),
            ];
        }

        return $methods;
    }
}
