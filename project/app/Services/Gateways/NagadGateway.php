<?php

namespace App\Services\Gateways;

use App\Models\PayMethod;
use Illuminate\Support\Facades\Http;

/** Nagad merchant checkout (remote payment gateway, API v-0.2.0). */
class NagadGateway
{
    public function __construct(private PayMethod $method) {}

    private function baseUrl(): string
    {
        return $this->method->get('sandbox')
            ? 'https://sandbox-ssl.mynagad.com/api/dfs'
            : 'https://api.mynagad.com/api/dfs';
    }

    private static function pem(string $key, string $type): string
    {
        $key = trim($key);
        if (str_contains($key, '-----BEGIN')) {
            return $key;
        }

        return "-----BEGIN {$type}-----\n" . chunk_split(preg_replace('/\s+/', '', $key), 64, "\n") . "-----END {$type}-----";
    }

    private function encrypt(string $data): string
    {
        $key = openssl_get_publickey(self::pem($this->method->get('pg_public_key'), 'PUBLIC KEY'));
        if (! $key || ! openssl_public_encrypt($data, $out, $key)) {
            throw new \RuntimeException('Nagad PG public key সঠিক নয়।');
        }

        return base64_encode($out);
    }

    private function decrypt(string $data): string
    {
        $key = openssl_get_privatekey(self::pem($this->method->get('merchant_private_key'), 'PRIVATE KEY'));
        if (! $key || ! openssl_private_decrypt(base64_decode($data), $out, $key)) {
            throw new \RuntimeException('Nagad response decrypt করা যায়নি (merchant private key চেক করুন)।');
        }

        return $out;
    }

    private function sign(string $data): string
    {
        $key = openssl_get_privatekey(self::pem($this->method->get('merchant_private_key'), 'PRIVATE KEY'));
        if (! $key || ! openssl_sign($data, $signature, $key, OPENSSL_ALGO_SHA256)) {
            throw new \RuntimeException('Nagad merchant private key সঠিক নয়।');
        }

        return base64_encode($signature);
    }

    private function http()
    {
        return Http::timeout(30)->acceptJson()->withHeaders([
            'X-KM-Api-Version' => 'v-0.2.0',
            'X-KM-IP-V4'       => request()->ip() ?: '127.0.0.1',
            'X-KM-Client-Type' => 'PC_WEB',
        ]);
    }

    /** Nagad order ids must be short and alphanumeric. */
    public static function orderIdFor(string $invoiceId): string
    {
        return substr(preg_replace('/[^A-Za-z0-9]/', '', $invoiceId), 0, 14) . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
    }

    /** @return array{payment_ref:string, order_id:string, redirect_url:string} */
    public function create(string $invoiceId, float $amount, string $callbackUrl): array
    {
        $merchantId = $this->method->get('merchant_id');
        $orderId = self::orderIdFor($invoiceId);
        $dateTime = now('Asia/Dhaka')->format('YmdHis');

        $sensitive = json_encode([
            'merchantId' => $merchantId,
            'datetime'   => $dateTime,
            'orderId'    => $orderId,
            'challenge'  => bin2hex(random_bytes(20)),
        ]);

        $init = $this->http()->post($this->baseUrl() . "/check-out/initialize/{$merchantId}/{$orderId}", [
            'accountNumber' => $this->method->get('merchant_number'),
            'dateTime'      => $dateTime,
            'sensitiveData' => $this->encrypt($sensitive),
            'signature'     => $this->sign($sensitive),
        ])->json() ?? [];

        if (empty($init['sensitiveData'])) {
            throw new \RuntimeException('Nagad পেমেন্ট শুরু করা যায়নি: ' . ($init['message'] ?? 'unknown error'));
        }

        $plain = json_decode($this->decrypt($init['sensitiveData']), true) ?? [];
        if (empty($plain['paymentReferenceId']) || empty($plain['challenge'])) {
            throw new \RuntimeException('Nagad response সঠিক নয়।');
        }

        $orderData = json_encode([
            'merchantId'   => $merchantId,
            'orderId'      => $orderId,
            'currencyCode' => '050',
            'amount'       => number_format($amount, 2, '.', ''),
            'challenge'    => $plain['challenge'],
        ]);

        $complete = $this->http()->post($this->baseUrl() . '/check-out/complete/' . $plain['paymentReferenceId'], [
            'sensitiveData'       => $this->encrypt($orderData),
            'signature'           => $this->sign($orderData),
            'merchantCallbackURL' => $callbackUrl,
        ])->json() ?? [];

        if (($complete['status'] ?? null) !== 'Success' || empty($complete['callBackUrl'])) {
            throw new \RuntimeException('Nagad পেমেন্ট শুরু করা যায়নি: ' . ($complete['message'] ?? 'unknown error'));
        }

        return [
            'payment_ref'  => $plain['paymentReferenceId'],
            'order_id'     => $orderId,
            'redirect_url' => $complete['callBackUrl'],
        ];
    }

    public function verify(string $paymentRef): array
    {
        $res = $this->http()->get($this->baseUrl() . '/verify/payment/' . urlencode($paymentRef))->json() ?? [];

        return [
            'completed' => ($res['status'] ?? null) === 'Success',
            'trx_id'    => $res['issuerPaymentRefNo'] ?? $paymentRef,
            'amount'    => isset($res['amount']) ? (float) $res['amount'] : null,
            'sender'    => $res['clientMobileNo'] ?? null,
            'order_id'  => $res['orderId'] ?? null,
            'message'   => $res['message'] ?? null,
        ];
    }
}
