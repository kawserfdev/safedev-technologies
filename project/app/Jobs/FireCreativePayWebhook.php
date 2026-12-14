<?php

namespace App\Jobs;

use App\Models\PaymentTransaction;
use App\Services\CreativePayService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FireCreativePayWebhook implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 12;

    public int $tries = 2;

    public function __construct(public int $transactionId) {}

    public function handle(CreativePayService $pay): void
    {
        $txn = PaymentTransaction::find($this->transactionId);
        if (!$txn || empty($txn->webhook_url)) {
            return;
        }

        $payload = $pay->formatResponse($txn);
        $headers = [
            'Content-Type' => 'application/json',
            'Accept'       => 'application/json',
        ];

        if ($txn->merchant_id) {
            $merchant = $txn->merchant;
            if (!$merchant) {
                return;
            }
            $body = json_encode($payload);
            $headers['X-SUROKKHAPAY-API-KEY']   = $merchant->api_key;
            $headers['X-SUROKKHAPAY-SIGNATURE'] = hash_hmac('sha256', $body, (string) $merchant->api_secret);
        } else {
            $headers['X-CREATIVEPAY-API-KEY'] = $pay->getApiKey();
        }

        try {
            $request = Http::withoutVerifying()
                ->timeout(8)
                ->connectTimeout(3)
                ->withHeaders($headers);

            isset($body)
                ? $request->withBody($body, 'application/json')->post($txn->webhook_url)
                : $request->post($txn->webhook_url, $payload);

            $txn->update(['webhook_sent_at' => now()]);
        } catch (\Throwable $e) {
            Log::error('CreativePay webhook failed', [
                'invoice' => $txn->invoice_id,
                'url'     => $txn->webhook_url,
                'error'   => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
