<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductOrder extends Model
{
    protected $fillable = [
        'product_id',
        'product_snapshot',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'install_domain',
        'billing_cycle',
        'license_id',
        'invoice_id',
        'amount',
        'setup_fee',
        'status',
        'download_token',
        'download_count',
        'download_limit',
        'paid_at',
        'drive_access_granted_at',
        'drive_access_email',
        'drive_permission_id',
    ];

    protected $casts = [
        'amount'          => 'decimal:2',
        'setup_fee'       => 'decimal:2',
        'download_count'  => 'integer',
        'download_limit'  => 'integer',
        'product_snapshot'=> 'array',
        'paid_at'                 => 'datetime',
        'drive_access_granted_at' => 'datetime',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Live product when it still exists; otherwise a Product hydrated from snapshot
     * so downloads / Drive / tutorials keep working after theme delete.
     */
    public function deliveryProduct(): Product
    {
        if ($this->relationLoaded('product') && $this->product) {
            return $this->product;
        }

        if ($this->product_id) {
            $live = $this->product()->first();
            if ($live) {
                return $live;
            }
        }

        return new Product(is_array($this->product_snapshot) ? $this->product_snapshot : []);
    }

    public static function buildProductSnapshot(Product $product): array
    {
        return [
            'name' => $product->name,
            'photo' => $product->photo,
            'is_digital' => (bool) $product->is_digital,
            'google_drive_file_id' => $product->google_drive_file_id,
            'google_drive_folder_id' => $product->google_drive_folder_id,
            'drive_folder_access_enabled' => (bool) $product->drive_folder_access_enabled,
            'digital_file_name' => $product->digital_file_name,
            'download_limit' => (int) ($product->download_limit ?: 3),
            'tutorials' => is_array($product->tutorials) ? $product->tutorials : [],
        ];
    }

    public function captureProductSnapshot(?Product $product = null): void
    {
        $product = $product ?: $this->product;
        if (! $product) {
            return;
        }

        $this->forceFill([
            'product_snapshot' => self::buildProductSnapshot($product),
        ])->save();
    }

    public function productDisplayName(): string
    {
        return (string) ($this->deliveryProduct()->name ?: 'Digital Product');
    }

    public function productPhotoUrl(): ?string
    {
        $photo = $this->deliveryProduct()->photo;
        if (! $photo) {
            return null;
        }

        return asset_image('assets/images/products/' . $photo);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function license(): BelongsTo
    {
        return $this->belongsTo(License::class);
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    /** Subscription orders are hosted by us: no file download, only admin access. */
    public function isSubscription(): bool
    {
        return isset(License::CYCLES[$this->billing_cycle]);
    }

    /** Theme / file orders only — subscription software is listed under "Services". */
    public function scopeDownloadable($query)
    {
        return $query->where(fn ($q) => $q->whereNull('billing_cycle')->orWhereNotIn('billing_cycle', array_keys(License::CYCLES)));
    }

    public function scopeSubscriptions($query)
    {
        return $query->whereIn('billing_cycle', array_keys(License::CYCLES));
    }

    public function managedAccess(): ?array
    {
        $domain = $this->install_domain ?: $this->license?->domain_name;
        if (!$this->isSubscription() || !$domain) {
            return null;
        }

        return License::managedAccessFor($domain, $this->deliveryProduct());
    }

    public function downloadsRemaining(): int
    {
        if ($this->isSubscription()) {
            return 0;
        }

        return max(0, $this->download_limit - $this->download_count);
    }

    public function canDownload(): bool
    {
        return $this->isPaid() && !$this->isSubscription() && $this->downloadsRemaining() > 0;
    }

    public function downloadUrl(): string
    {
        return route('digital-product.download', ['token' => $this->download_token]);
    }

    public function successPageUrl(): string
    {
        return route('digital-product.order.success', ['token' => $this->download_token]);
    }

    public function hasDriveAccess(): bool
    {
        return $this->drive_access_granted_at !== null;
    }

    public function driveFolderUrl(): ?string
    {
        $folderId = $this->deliveryProduct()->google_drive_folder_id;
        if (!$folderId) {
            return null;
        }

        return app(\App\Services\GoogleDriveService::class)->folderWebUrl((string) $folderId);
    }

    public function driveFileUrl(): ?string
    {
        $raw = trim((string) ($this->deliveryProduct()->google_drive_file_id ?? ''));
        if ($raw === '') {
            return null;
        }

        return app(\App\Services\GoogleDriveService::class)->fileWebUrl($raw);
    }

    /**
     * @return array<int, array{label: string, url: string}>
     */
    public function driveShareLinks(): array
    {
        $links = [];
        $product = $this->deliveryProduct();

        if ($product->hasDirectDownload() && ($url = $this->driveFileUrl())) {
            $links[] = ['label' => 'Google Drive ফাইল', 'url' => $url];
        }

        if ($product->hasDriveFolderAccess() && ($url = $this->driveFolderUrl())) {
            $links[] = ['label' => 'Google Drive ফোল্ডার', 'url' => $url];
        }

        return $links;
    }
}
