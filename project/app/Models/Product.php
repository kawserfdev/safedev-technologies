<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    // ১. fillable অ্যারে আপডেট করা হয়েছে (SEO ফিল্ডসহ)
    protected $fillable = [
        'name', 
        'slug', 
        'photo', 
        'price', 
        'description', 
        'details', 
        'demo_link',
        'demo_links',
        'purchase_link', 
        'tutorials',
        'status',
        'is_digital',
        'require_install_domain',
        'subscription_enabled',
        'lifetime_enabled',
        'price_monthly',
        'price_semiannual',
        'price_yearly',
        'price_2year',
        'price_3year',
        'price_5year',
        'setup_fee',
        'subscription_ns1',
        'subscription_ns2',
        'google_drive_file_id',
        'google_drive_folder_id',
        'drive_folder_access_enabled',
        'digital_file_name',
        'download_limit',
        'meta_title', 
        'meta_keyword', 
        'meta_description'
    ];

    // ২. ডাটা টাইপ কাস্টিং (অপশনাল কিন্তু ভালো প্র্যাকটিস)
    // এটি নিশ্চিত করে যে প্রাইস সবসময় সংখ্যা এবং স্ট্যাটাস সত্য/মিথ্যা হিসেবে আসবে
    protected $casts = [
        'status'         => 'boolean',
        'is_digital'                  => 'boolean',
        'require_install_domain'      => 'boolean',
        'subscription_enabled'        => 'boolean',
        'lifetime_enabled'            => 'boolean',
        'drive_folder_access_enabled' => 'boolean',
        'price'                       => 'double',
        'download_limit'              => 'integer',
        'tutorials'  => 'array',
        'demo_links' => 'array',
    ];

    public function orders()
    {
        return $this->hasMany(ProductOrder::class);
    }

    public function isDigitalProduct(): bool
    {
        return (bool) $this->is_digital;
    }

    public function hasDirectDownload(): bool
    {
        return trim((string) $this->google_drive_file_id) !== '';
    }

    public function hasDriveFolderAccess(): bool
    {
        return (bool) $this->drive_folder_access_enabled
            && trim((string) $this->google_drive_folder_id) !== '';
    }

    /** Delivery is via Drive folder — hide site download / success page. */
    public function deliversViaDriveFolder(): bool
    {
        return $this->hasDriveFolderAccess();
    }

    public function isDeliverableDigital(): bool
    {
        return $this->isDigitalProduct() && ($this->hasDirectDownload() || $this->hasDriveFolderAccess());
    }

    /**
     * @return array<int, array{label: string, url: string}>
     */
    public function demoButtons(): array
    {
        $buttons = [];

        foreach (is_array($this->demo_links) ? $this->demo_links : [] as $item) {
            $url = trim((string) ($item['url'] ?? ''));
            if ($url === '') {
                continue;
            }

            $label = trim((string) ($item['label'] ?? '')) ?: 'লাইভ দেখুন';
            $buttons[] = ['label' => $label, 'url' => $url];
        }

        if ($buttons === [] && trim((string) $this->demo_link) !== '') {
            $buttons[] = [
                'label' => 'লাইভ দেখুন',
                'url'   => trim((string) $this->demo_link),
            ];
        }

        return $buttons;
    }

    public function hasMultipleDemoButtons(): bool
    {
        return count($this->demoButtons()) > 1;
    }

    /**
     * Purchase plans offered at checkout, keyed by billing cycle ('lifetime' = one-time price).
     *
     * @return array<string, array{label: string, price: float, months: int|null, short: string}>
     */
    public function purchasePlans(): array
    {
        $plans = [];
        if ($this->subscription_enabled) {
            // Theme subscriptions are year-based only (1 / 2 / 3 / 5 years).
            foreach (['yearly', '2year', '3year', '5year'] as $key) {
                $cycle = License::CYCLES[$key] ?? null;
                if (!$cycle) {
                    continue;
                }
                $price = (float) $this->{'price_' . $key};
                if ($price > 0) {
                    $plans[$key] = [
                        'label'  => $cycle['label'],
                        'price'  => $price,
                        'months' => $cycle['months'],
                        'short'  => $cycle['short'],
                        'years'  => $cycle['years'] ?? null,
                    ];
                }
            }
        }

        return $plans ?: ['lifetime' => ['label' => 'Lifetime', 'price' => (float) $this->price, 'months' => null, 'short' => 'one-time']];
    }

    public function hasSubscription(): bool
    {
        return (bool) $this->subscription_enabled
            && count(array_diff(array_keys($this->purchasePlans()), ['lifetime'])) > 0;
    }

    /** One-time setup fee charged with the first payment and again every 12 months. */
    public function subscriptionSetupFee(): float
    {
        return $this->hasSubscription() ? max(0.0, (float) $this->setup_fee) : 0.0;
    }

    /** Plan shown as "the price" of a subscription product: monthly if offered, else the cheapest. */
    public function displayPlan(): ?array
    {
        if (! $this->hasSubscription()) {
            return null;
        }
        $plans = $this->purchasePlans();

        return $plans['yearly'] ?? $this->startingSubscriptionPlan();
    }

    /** "৳ 500 / month" for subscriptions, "৳ 5,000" otherwise. */
    public function priceLabel(bool $short = false): string
    {
        $plan = $this->displayPlan();
        if (! $plan) {
            return '৳ ' . number_format((float) $this->price, 0);
        }
        $term = $short && $plan['short'] === 'month' ? 'mo' : $plan['short'];

        return '৳ ' . number_format($plan['price'], 0) . ' / ' . $term;
    }

    /** Nameservers a subscription customer must point their domain to. */
    public function subscriptionNameservers(): array
    {
        $own = array_values(array_filter([trim((string) $this->subscription_ns1), trim((string) $this->subscription_ns2)]));
        if ($own) {
            return $own;
        }

        $gs = \Illuminate\Support\Facades\DB::table('generalsettings')->first();
        $global = array_values(array_filter([trim((string) ($gs->nameserver1 ?? '')), trim((string) ($gs->nameserver2 ?? ''))]));
        if ($global) {
            return $global;
        }

        $server = HostingServer::query()->whereNotNull('ns1')->where('ns1', '!=', '')->orderBy('id')->first();

        return $server ? array_values(array_filter([$server->ns1, $server->ns2])) : [];
    }

    /** Cheapest subscription plan, for "from ৳X / month" labels. */
    public function startingSubscriptionPlan(): ?array
    {
        $subs = array_diff_key($this->purchasePlans(), ['lifetime' => true]);

        return $subs ? collect($subs)->sortBy('price')->first() : null;
    }

    public function requiresInstallDomain(): bool
    {
        return (bool) ($this->require_install_domain ?? true);
    }

    /**
     * File download → domain modal + license.
     * Drive folder only → direct payment, no domain modal.
     */
    public function needsDomainAtCheckout(): bool
    {
        if (!$this->isDeliverableDigital()) {
            return false;
        }

        if ($this->hasSubscription()) {
            return true;
        }

        if ($this->deliversViaDriveFolder() && !$this->hasDirectDownload()) {
            return false;
        }

        return $this->hasDirectDownload() && $this->requiresInstallDomain();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function tutorialEmbedUrl(string $url): ?string
    {
        $parts = parse_url($url);
        $host = strtolower((string) ($parts['host'] ?? ''));
        $path = trim((string) ($parts['path'] ?? ''), '/');
        parse_str((string) ($parts['query'] ?? ''), $query);

        $videoId = null;

        if (in_array($host, ['youtu.be', 'www.youtu.be'], true)) {
            $videoId = explode('/', $path)[0] ?? null;
        } elseif (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'music.youtube.com'], true)) {
            if ($path === 'watch') {
                $videoId = $query['v'] ?? null;
            } elseif (preg_match('#^(?:embed|shorts)/([^/]+)#', $path, $matches)) {
                $videoId = $matches[1];
            }
        }

        if (!is_string($videoId) || !preg_match('/^[A-Za-z0-9_-]{6,20}$/', $videoId)) {
            return null;
        }

        return 'https://www.youtube.com/embed/' . $videoId;
    }

    public function tutorialVideoId(string $url): ?string
    {
        $parts = parse_url($url);
        $host = strtolower((string) ($parts['host'] ?? ''));
        $path = trim((string) ($parts['path'] ?? ''), '/');
        parse_str((string) ($parts['query'] ?? ''), $query);

        if (in_array($host, ['youtu.be', 'www.youtu.be'], true)) {
            $videoId = explode('/', $path)[0] ?? null;
        } elseif (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'music.youtube.com'], true)) {
            if ($path === 'watch') {
                $videoId = $query['v'] ?? null;
            } elseif (preg_match('#^(?:embed|shorts)/([^/]+)#', $path, $matches)) {
                $videoId = $matches[1];
            } else {
                $videoId = null;
            }
        } else {
            $videoId = null;
        }

        return is_string($videoId) && preg_match('/^[A-Za-z0-9_-]{6,20}$/', $videoId)
            ? $videoId
            : null;
    }

    public function tutorialThumbnailUrl(?string $videoId): ?string
    {
        if (!$videoId) {
            return null;
        }

        return 'https://img.youtube.com/vi/' . $videoId . '/hqdefault.jpg';
    }

    // ৩. অটো স্লাগ তৈরির লজিক
    protected static function boot() {
        parent::boot();

        static::creating(function ($product) {
            // যদি কন্ট্রোলার থেকে স্লাগ না আসে, তবেই নাম থেকে অটো জেনারেট হবে
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });

        static::updating(function ($product) {
             // আপডেটের সময় নাম পরিবর্তন হলে এবং স্লাগ ফাঁকা থাকলে নতুন স্লাগ তৈরি হবে
             if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });
    }
}