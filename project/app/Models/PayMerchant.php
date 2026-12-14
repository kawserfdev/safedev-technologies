<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PayMerchant extends Model
{
    protected $fillable = [
        'user_id',
        'business_name',
        'logo',
        'website_url',
        'support_phone',
        'webhook_url',
        'api_key',
        'api_secret',
        'payment_mode',
        'status',
        'plan',
        'subscription_expires_at',
    ];

    protected $hidden = ['api_secret'];

    protected $casts = [
        'api_secret'              => 'encrypted',
        'subscription_expires_at' => 'datetime',
    ];

    public const PLANS = License::CYCLES;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function methods()
    {
        return $this->hasMany(PayMethod::class, 'merchant_id');
    }

    public function transactions()
    {
        return $this->hasMany(PaymentTransaction::class, 'merchant_id');
    }

    public function subscriptionOrders()
    {
        return $this->hasMany(PaySubscriptionOrder::class, 'merchant_id');
    }

    /** Plan prices set by the admin: [plan => amount]. */
    public static function planPrices(): array
    {
        $gs = GeneralSettings::first();

        return [
            'monthly'    => (float) ($gs->spay_price_monthly ?? 200),
            'semiannual' => (float) ($gs->spay_price_semiannual ?? 1100),
            'yearly'     => (float) ($gs->spay_price_yearly ?? 2000),
        ];
    }

    public static function planPrice(string $plan): ?float
    {
        return self::planPrices()[$plan] ?? null;
    }

    public static function generateApiKey(): string
    {
        do {
            $key = 'spk_' . Str::random(40);
        } while (self::where('api_key', $key)->exists());

        return $key;
    }

    public static function generateApiSecret(): string
    {
        return 'sps_' . Str::random(48);
    }

    public function logoUrl(): ?string
    {
        return $this->logo ? asset_image('assets/images/paylogo/' . $this->logo) : null;
    }

    public function isEnabled(): bool
    {
        return $this->status === 'active';
    }

    /** The merchant's own paid Surokkha Pay plan is running. */
    public function hasPaidPlan(): bool
    {
        return $this->subscription_expires_at !== null && $this->subscription_expires_at->isFuture();
    }

    /**
     * A paid, running service subscription (e.g. school management) of the same user;
     * while it lasts Surokkha Pay is free.
     */
    public function freeServiceLicense(): ?License
    {
        if (! array_key_exists('free_service_license', $this->relations)) {
            $this->setRelation('free_service_license', License::with('product')
                ->where('user_id', $this->user_id)
                ->subscriptions()
                ->where('status', 1)
                ->where('expiry_date', '>', now())
                ->orderByDesc('expiry_date')
                ->first());
        }

        return $this->getRelation('free_service_license');
    }

    public function isFreeViaService(): bool
    {
        return ! $this->hasPaidPlan() && $this->freeServiceLicense() !== null;
    }

    public function isSubscribed(): bool
    {
        return $this->hasPaidPlan() || $this->freeServiceLicense() !== null;
    }

    /** Date until which the gateway works (own plan or free service, whichever lasts longer). */
    public function accessExpiresAt(): ?\Carbon\Carbon
    {
        $dates = array_filter([
            $this->hasPaidPlan() ? $this->subscription_expires_at : null,
            $this->freeServiceLicense()?->expiry_date,
        ]);

        return $dates ? max($dates) : $this->subscription_expires_at;
    }

    public function canAcceptPayments(): bool
    {
        return $this->isEnabled() && $this->isSubscribed();
    }

    public function daysLeft(): int
    {
        if (! $this->isSubscribed()) {
            return 0;
        }

        return (int) ceil(now()->diffInHours($this->accessExpiresAt()) / 24);
    }

    public function planLabel(): ?string
    {
        return self::PLANS[$this->plan]['label'] ?? null;
    }

    public function extendSubscription(string $plan): void
    {
        $months = self::PLANS[$plan]['months'] ?? 1;
        $base = $this->hasPaidPlan() ? $this->subscription_expires_at->copy() : now();

        $this->update([
            'plan'                    => $plan,
            'subscription_expires_at' => $base->addMonthsNoOverflow($months),
        ]);
    }

    public function isSmsVerifyMode(): bool
    {
        return $this->payment_mode === 'sms';
    }
}
