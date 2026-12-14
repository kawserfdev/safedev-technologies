<?php

namespace App\Services\Gateways;

use App\Models\PayMethod;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/** bKash Tokenized Checkout (v1.2.0-beta). */
class BkashTokenizedGateway
{
    public function __construct(private PayMethod $method) {}

    private function baseUrl(): string
    {
        return $this->method->get('sandbox')
            ? 'https://tokenized.sandbox.bka.sh/v1.2.0-beta/tokenized/checkout'
            : 'https://tokenized.pay.bka.sh/v1.2.0-beta/tokenized/checkout';
    }

    private function token(): string
    {
        $cacheKey = 'bkash_token:' . $this->method->id . ':' . md5($this->method->get('app_key') . $this->method->get('username'));

        return Cache::remember($cacheKey, now()->addMinutes(50), function () {
            $res = Http::timeout(30)->acceptJson()->withHeaders([
                'username' => $this->method->get('username'),
                'password' => $this->method->get('password'),
            ])->post($this->baseUrl() . '/token/grant', [
                'app_key'    => $this->method->get('app_key'),
                'app_secret' => $this->method->get('app_secret'),
            ])->json();

            if (empty($res['id_token'])) {
                throw new \RuntimeException('bKash token পাওয়া যায়নি: ' . ($res['statusMessage'] ?? $res['msg'] ?? 'unknown error'));
            }

            return $res['id_token'];
        });
    }

    private function call(string $path, array $body): array
    {
        return Http::timeout(30)->acceptJson()->withHeaders([
            'Authorization' => $this->token(),
            'X-APP-Key'     => $this->method->get('app_key'),
        ])->post($this->baseUrl() . $path, $body)->json() ?? [];
    }

    /** @return array{payment_id:string, redirect_url:string} */
    public function create(string $invoiceId, float $amount, string $callbackUrl): array
    {
        $res = $this->call('/create', [
            'mode'                  => '0011',
            'payerReference'        => substr($invoiceId, 0, 50),
            'callbackURL'           => $callbackUrl,
            'amount'                => number_format($amount, 2, '.', ''),
            'currency'              => 'BDT',
            'intent'                => 'sale',
            'merchantInvoiceNumber' => substr($invoiceId, 0, 50),
        ]);

        if (empty($res['paymentID']) || empty($res['bkashURL'])) {
            throw new \RuntimeException('bKash পেমেন্ট শুরু করা যায়নি: ' . ($res['statusMessage'] ?? 'unknown error'));
        }

        return ['payment_id' => $res['paymentID'], 'redirect_url' => $res['bkashURL']];
    }

    /** Executes the payment; falls back to a status query if execute was already done. */
    public function execute(string $paymentId): array
    {
        $res = $this->call('/execute', ['paymentID' => $paymentId]);

        if (($res['transactionStatus'] ?? null) !== 'Completed') {
            $res = $this->call('/payment/status', ['paymentID' => $paymentId]);
        }

        return [
            'completed' => ($res['transactionStatus'] ?? null) === 'Completed',
            'trx_id'    => $res['trxID'] ?? null,
            'amount'    => isset($res['amount']) ? (float) $res['amount'] : null,
            'sender'    => $res['customerMsisdn'] ?? null,
            'message'   => $res['statusMessage'] ?? null,
        ];
    }
}
