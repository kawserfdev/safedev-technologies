<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class License extends Model
{
    use HasFactory;

    /**
     * ডাটাবেস টেবিল নেম (যদি ডিফল্ট 'licenses' না হয়ে অন্য কিছু হয় তবে এটি প্রয়োজন)
     */
    protected $table = 'licenses';

    /**
     * Mass Assignment এর জন্য অনুমোদিত ফিল্ডসমূহ।
     * 'user_id' এখানে থাকা বাধ্যতামূলক যাতে ইউজার সিলেক্ট করলে সেটি সেভ হয়।
     */
    public const CYCLES = [
        'monthly'    => ['label' => 'Monthly', 'months' => 1, 'short' => 'month', 'years' => null],
        'semiannual' => ['label' => '6 Months', 'months' => 6, 'short' => '6 months', 'years' => null],
        'yearly'     => ['label' => '1 Year', 'months' => 12, 'short' => 'year', 'years' => 1],
        '2year'      => ['label' => '2 Years', 'months' => 24, 'short' => '2 years', 'years' => 2],
        '3year'      => ['label' => '3 Years', 'months' => 36, 'short' => '3 years', 'years' => 3],
        '5year'      => ['label' => '5 Years', 'months' => 60, 'short' => '5 years', 'years' => 5],
    ];

    public const DUE_SOON_DAYS = 7;

    /** Default admin password of a managed (subscription) site; the customer should change it after first login. */
    public const MANAGED_ADMIN_PASSWORD = '12345678';

    /**
     * Admin login + nameserver setup for a subscription site hosted by us.
     */
    public static function managedAccessFor(string $domain, ?Product $product = null): array
    {
        $domain = strtolower(trim($domain));

        return [
            'domain'      => $domain,
            'site_url'    => 'https://' . $domain,
            'admin_url'   => 'https://' . $domain . '/admin',
            'username'    => 'info@' . $domain,
            'password'    => self::MANAGED_ADMIN_PASSWORD,
            'nameservers' => $product?->subscriptionNameservers() ?? [],
        ];
    }

    public function managedAccess(): ?array
    {
        if (!$this->isSubscription() || !$this->domain_name) {
            return null;
        }

        return self::managedAccessFor($this->domain_name, $this->product);
    }

    protected $fillable = [
        'user_id', 
        'product_id',
        'billing_cycle',
        'renewal_price',
        'setup_fee',
        'setup_fee_due_at',
        'domain_name', 
        'license_key',
        'signature_key',
        'site_path',
        'validity_years', 
        'expiry_date', 
        'status'
    ];

    /**
     * তারিখ ফরম্যাট ম্যানেজমেন্ট।
     * এটি expiry_date কলামকে কার্বন অবজেক্টে রূপান্তর করবে।
     */
    protected $dates = ['expiry_date'];

    /**
     * Lifetime লাইসেন্স কিনা চেক করে (expiry_date null মানে Lifetime)
     */
    public function isLifetime(): bool
    {
        return $this->expiry_date === null;
    }

    /**
     * ডিফল্ট ডাটা টাইপ কাস্টিং।
     */
    protected $casts = [
        'status' => 'integer',
        'expiry_date' => 'datetime',
        'setup_fee_due_at' => 'datetime',
    ];

    /**
     * ইউজারের সাথে রিলেশনশিপ (Belongs To)।
     * এই মেথডটির মাধ্যমেই ডাটাটেবিলে $row->user->name দেখা সম্ভব হয়।
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function isSubscription(): bool
    {
        return isset(self::CYCLES[$this->billing_cycle]);
    }

    public function cycleLabel(): ?string
    {
        return self::CYCLES[$this->billing_cycle]['label'] ?? null;
    }

    public function cycleMonths(): int
    {
        return self::CYCLES[$this->billing_cycle]['months'] ?? 12;
    }

    /** active | due_soon | payment_due | null (not a subscription) */
    public function subscriptionState(): ?string
    {
        if (! $this->isSubscription()) {
            return null;
        }
        if (! $this->expiry_date || $this->expiry_date->isPast()) {
            return 'payment_due';
        }

        return $this->expiry_date->lte(now()->addDays(self::DUE_SOON_DAYS)) ? 'due_soon' : 'active';
    }

    public function needsSubscriptionPayment(): bool
    {
        return in_array($this->subscriptionState(), ['payment_due', 'due_soon'], true);
    }

    /** Renewal payment is only offered once the period is about to end (or has ended). */
    public function canPaySubscription(): bool
    {
        return $this->needsSubscriptionPayment() && (float) $this->renewal_price > 0;
    }

    public function paymentOpensAt(): ?\Carbon\Carbon
    {
        return $this->expiry_date?->copy()->subDays(self::DUE_SOON_DAYS);
    }

    /** Start of the period the next renewal payment covers. */
    public function renewalBase(): \Carbon\Carbon
    {
        return $this->expiry_date && $this->expiry_date->isFuture() ? $this->expiry_date->copy() : now();
    }

    public function nextExpiryAfterPayment(): \Carbon\Carbon
    {
        return $this->renewalBase()->addMonthsNoOverflow($this->cycleMonths());
    }

    /** The yearly setup fee is added to the renewal whose period starts on/after its due date. */
    public function renewalSetupFee(): float
    {
        if (! $this->isSubscription() || (float) $this->setup_fee <= 0 || ! $this->setup_fee_due_at) {
            return 0.0;
        }

        return $this->renewalBase()->gte($this->setup_fee_due_at) ? (float) $this->setup_fee : 0.0;
    }

    public function renewalAmount(): float
    {
        return (float) $this->renewal_price + $this->renewalSetupFee();
    }

    /** License attributes to save once a renewal that included $setupFee has been paid. */
    public function setupFeePaidAttributes(float $setupFee): array
    {
        if ($setupFee <= 0 || ! $this->setup_fee_due_at) {
            return [];
        }

        $next = $this->setup_fee_due_at->copy();
        $base = $this->renewalBase();
        while ($next->lte($base)) {
            $next->addYearNoOverflow();
        }

        return ['setup_fee_due_at' => $next];
    }

    public function subscriptionPayUrl(): string
    {
        return route('user.license.renew', $this->id);
    }

    /** Signed, login-free payment link used by the popup on the client's own site. */
    public function publicCheckoutUrl(): ?string
    {
        if (! $this->isSubscription() || (float) $this->renewal_price <= 0) {
            return null;
        }

        return \Illuminate\Support\Facades\URL::signedRoute('subscription.pay', $this->id);
    }

    /** Subscription software (shown under "Services"). */
    public function scopeSubscriptions($query)
    {
        return $query->whereIn('billing_cycle', array_keys(self::CYCLES));
    }

    /** Regular theme licenses (shown under "Licenses"). */
    public function scopeThemeLicenses($query)
    {
        return $query->where(fn ($q) => $q->whereNull('billing_cycle')->orWhereNotIn('billing_cycle', array_keys(self::CYCLES)));
    }

    public function scopeSubscriptionDue($query, bool $includeDueSoon = true)
    {
        return $query->whereIn('billing_cycle', array_keys(self::CYCLES))
            ->where(fn ($q) => $q->whereNull('expiry_date')
                ->orWhere('expiry_date', '<=', $includeDueSoon ? now()->addDays(self::DUE_SOON_DAYS) : now()));
    }

    /** Extra fields merged into verify-license responses for subscription licenses. */
    public function subscriptionApiPayload(): array
    {
        if (! $this->isSubscription()) {
            return [];
        }
        $state = $this->subscriptionState();

        return [
            'billing_cycle'    => $this->billing_cycle,
            'subscription'     => $state,
            'payment_required' => $state === 'payment_due',
            'renewal_price'    => $this->renewalAmount(),
            'setup_fee'        => $this->renewalSetupFee(),
            'pay_url'          => route('user.licenses'),
            'checkout_url'     => $this->publicCheckoutUrl(),
            'notice'           => $state === 'payment_due'
                ? 'Your subscription for ' . $this->domain_name . ' expired on ' . optional($this->expiry_date)->format('d M Y') . '. Please pay your subscription to keep receiving updates and support.'
                : null,
        ];
    }

    /**
     * API/ক্লায়েন্ট ডোমেইন স্ট্রিং নরমালাইজ (verify-license / check-update)।
     */
    public static function normalizeHostInput($value): ?string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }

        $value = preg_replace('#^https?://#i', '', $value);
        $value = preg_replace('#^www\.#i', '', $value);
        $value = explode('/', $value)[0];

        return strtolower(trim($value));
    }

    /**
     * নরমালাইজড ডোমেইন + কী দিয়ে লাইসেন্স খুঁজে (ডাটাবেসে www/URL/কেস ভিন্ন হলেও মিলবে)।
     */
    public static function findForApiVerification(string $normalizedDomain, string $licenseKey): ?self
    {
        $key = trim($licenseKey);
        if ($key === '' || $normalizedDomain === '') {
            return null;
        }

        $variants = array_values(array_unique(array_filter([
            $key,
            strtoupper($key),
            strtolower($key),
        ])));

        $candidates = static::query()->whereIn('license_key', $variants)->get();
        foreach ($candidates as $row) {
            if (static::normalizeHostInput($row->domain_name) === $normalizedDomain) {
                return $row;
            }
        }

        return null;
    }

    /** verify / check-update এ সক্রিয় স্ট্যাটাস */
    public static function isActiveForApi(self $license): bool
    {
        $status = $license->status;
        if ($status === 'active' || $status === 'Active') {
            return true;
        }

        return (int) $status === 1;
    }
}