<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayMethod extends Model
{
    protected $fillable = ['merchant_id', 'method', 'enabled', 'config'];

    protected $casts = [
        'enabled' => 'boolean',
        'config'  => 'encrypted:array',
    ];

    /**
     * kind: wallet = customer sends money and submits TrxID,
     *       manual = bank / QR transfer approved by the owner,
     *       api    = redirect to the provider's hosted checkout.
     */
    public const TYPES = [
        'bkash' => [
            'label' => 'bKash', 'kind' => 'wallet', 'color' => '#E2136E', 'icon' => 'fa-mobile-alt',
            'fields' => [
                'number'       => ['label' => 'bKash নম্বর', 'type' => 'text', 'required' => true],
                'account_type' => ['label' => 'অ্যাকাউন্ট টাইপ', 'type' => 'account_type', 'required' => true],
            ],
        ],
        'nagad' => [
            'label' => 'Nagad', 'kind' => 'wallet', 'color' => '#F6921E', 'icon' => 'fa-mobile-alt',
            'fields' => [
                'number'       => ['label' => 'Nagad নম্বর', 'type' => 'text', 'required' => true],
                'account_type' => ['label' => 'অ্যাকাউন্ট টাইপ', 'type' => 'account_type', 'required' => true],
            ],
        ],
        'rocket' => [
            'label' => 'Rocket', 'kind' => 'wallet', 'color' => '#8C3494', 'icon' => 'fa-mobile-alt',
            'fields' => [
                'number'       => ['label' => 'Rocket নম্বর', 'type' => 'text', 'required' => true],
                'account_type' => ['label' => 'অ্যাকাউন্ট টাইপ', 'type' => 'account_type', 'required' => true],
            ],
        ],
        'bank' => [
            'label' => 'Bank Transfer', 'kind' => 'manual', 'color' => '#1a4480', 'icon' => 'fa-university',
            'fields' => [
                'bank_name'      => ['label' => 'ব্যাংকের নাম', 'type' => 'text', 'required' => true],
                'account_name'   => ['label' => 'অ্যাকাউন্টের নাম', 'type' => 'text', 'required' => true],
                'account_number' => ['label' => 'অ্যাকাউন্ট নম্বর', 'type' => 'text', 'required' => true],
                'branch'         => ['label' => 'ব্রাঞ্চ', 'type' => 'text', 'required' => false],
                'routing_number' => ['label' => 'রাউটিং নম্বর', 'type' => 'text', 'required' => false],
                'note'           => ['label' => 'কাস্টমারের জন্য নোট', 'type' => 'textarea', 'required' => false],
            ],
        ],
        'bangla_qr' => [
            'label' => 'Bangla QR', 'kind' => 'manual', 'color' => '#006a4e', 'icon' => 'fa-qrcode',
            'fields' => [
                'merchant_name' => ['label' => 'মার্চেন্ট / দোকানের নাম', 'type' => 'text', 'required' => true],
                'qr_image'      => ['label' => 'Bangla QR ছবি', 'type' => 'image', 'required' => true],
                'note'          => ['label' => 'কাস্টমারের জন্য নোট', 'type' => 'textarea', 'required' => false],
            ],
        ],
        'bkash_api' => [
            'label' => 'bKash Merchant API', 'kind' => 'api', 'color' => '#E2136E', 'icon' => 'fa-plug',
            'fields' => [
                'username'   => ['label' => 'Username', 'type' => 'text', 'required' => true],
                'password'   => ['label' => 'Password', 'type' => 'secret', 'required' => true],
                'app_key'    => ['label' => 'App Key', 'type' => 'text', 'required' => true],
                'app_secret' => ['label' => 'App Secret', 'type' => 'secret', 'required' => true],
                'sandbox'    => ['label' => 'Sandbox (টেস্ট মোড)', 'type' => 'checkbox', 'required' => false],
            ],
        ],
        'nagad_api' => [
            'label' => 'Nagad Merchant API', 'kind' => 'api', 'color' => '#EE1C24', 'icon' => 'fa-plug',
            'fields' => [
                'merchant_id'          => ['label' => 'Merchant ID', 'type' => 'text', 'required' => true],
                'merchant_number'      => ['label' => 'Merchant নম্বর', 'type' => 'text', 'required' => true],
                'pg_public_key'        => ['label' => 'Nagad PG Public Key', 'type' => 'textarea', 'required' => true],
                'merchant_private_key' => ['label' => 'Merchant Private Key', 'type' => 'secret_textarea', 'required' => true],
                'sandbox'              => ['label' => 'Sandbox (টেস্ট মোড)', 'type' => 'checkbox', 'required' => false],
            ],
        ],
    ];

    /** bKash's public tokenized-checkout sandbox account (for testing only). */
    public const BKASH_SANDBOX = [
        'username'   => 'sandboxTokenizedUser02',
        'password'   => 'sandboxTokenizedUser02@12345',
        'app_key'    => '4f6o0cjiki2rfm34kfdadl1eqq',
        'app_secret' => '2is7hdktrekvrbljjh44ll3d9l1dtjo4pasmjvs5vl5qr3fug4b',
    ];

    /** The admin keeps bKash / Nagad / Rocket numbers in the general settings. */
    public const ADMIN_TYPES = ['bank', 'bangla_qr', 'bkash_api', 'nagad_api'];

    public const MERCHANT_TYPES = ['bkash', 'nagad', 'rocket', 'bank', 'bangla_qr', 'bkash_api', 'nagad_api'];

    public static function typesFor(?int $merchantId): array
    {
        return $merchantId ? self::MERCHANT_TYPES : self::ADMIN_TYPES;
    }

    public static function kindOf(string $method): ?string
    {
        return self::TYPES[$method]['kind'] ?? null;
    }

    public static function isSecretField(array $field): bool
    {
        return in_array($field['type'], ['secret', 'secret_textarea'], true);
    }

    public function type(): array
    {
        return self::TYPES[$this->method] ?? [];
    }

    public function get(string $key, $default = null)
    {
        return ($this->config ?? [])[$key] ?? $default;
    }

    public function isComplete(): bool
    {
        foreach ($this->type()['fields'] ?? [] as $name => $field) {
            if ($field['required'] && trim((string) $this->get($name, '')) === '') {
                return false;
            }
        }

        return true;
    }

    public function qrImageUrl(): ?string
    {
        $file = $this->get('qr_image');

        return $file ? asset_image('assets/images/payqr/' . $file) : null;
    }
}
