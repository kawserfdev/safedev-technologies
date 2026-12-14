<?php

namespace App\Services;

use App\Models\PayAppDevice;
use App\Models\PayMerchant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Login sessions of the merchant mobile app (Surokkha Pay).
 * Only a SHA-256 hash of each device token is stored.
 */
class SurokkhaPayAppService
{
    public const QR_TTL = 180;
    public const MAX_DEVICES = 5;

    public function issueQr(PayMerchant $merchant): array
    {
        $token = Str::random(48);
        Cache::put($this->qrKey($token), ['merchant_id' => $merchant->id], now()->addSeconds(self::QR_TTL));

        $serverUrl = rtrim(config('app.url') ?: url('/'), '/');

        return [
            'qr_payload' => json_encode(['v' => 1, 'app' => 'spay', 't' => $token, 'u' => $serverUrl], JSON_UNESCAPED_SLASHES),
            'expires_in' => self::QR_TTL,
            'expires_at' => now()->addSeconds(self::QR_TTL)->format('h:i:s A'),
        ];
    }

    public function consumeQr(string $token): ?PayMerchant
    {
        $data = Cache::pull($this->qrKey(trim($token)));

        return $data ? PayMerchant::find($data['merchant_id'] ?? 0) : null;
    }

    /** @return array{0: PayAppDevice, 1: string} device and the plain token (shown once). */
    public function createDevice(PayMerchant $merchant, Request $request, string $method): array
    {
        $plain = 'spt_' . Str::random(60);

        $device = PayAppDevice::create([
            'merchant_id'  => $merchant->id,
            'user_id'      => $merchant->user_id,
            'token_hash'   => hash('sha256', $plain),
            'device_name'  => mb_substr(trim(strip_tags((string) $request->input('device_name', 'Android'))), 0, 120) ?: 'Android',
            'app_version'  => mb_substr((string) $request->input('app_version', ''), 0, 20) ?: null,
            'login_method' => $method,
            'ip_address'   => $request->ip(),
            'last_seen_at' => now(),
        ]);

        $stale = PayAppDevice::where('merchant_id', $merchant->id)
            ->orderByDesc('last_seen_at')->orderByDesc('id')
            ->skip(self::MAX_DEVICES)->take(100)->pluck('id');
        if ($stale->isNotEmpty()) {
            PayAppDevice::whereIn('id', $stale)->delete();
        }

        return [$device, $plain];
    }

    public function tokenFrom(Request $request): string
    {
        $token = (string) ($request->header('X-SPAY-APP-TOKEN') ?: $request->bearerToken() ?: '');

        return str_starts_with($token, 'spt_') ? $token : '';
    }

    public function resolveDevice(Request $request): ?PayAppDevice
    {
        $token = $this->tokenFrom($request);
        if ($token === '') {
            return null;
        }

        $device = PayAppDevice::with('merchant')->where('token_hash', hash('sha256', $token))->first();
        if (!$device || !$device->merchant) {
            return null;
        }

        if (!$device->last_seen_at || $device->last_seen_at->lt(now()->subMinute())) {
            $device->forceFill(['last_seen_at' => now(), 'ip_address' => $request->ip()])->save();
        }

        return $device;
    }

    private function qrKey(string $token): string
    {
        return 'spay_app_qr:' . $token;
    }
}
