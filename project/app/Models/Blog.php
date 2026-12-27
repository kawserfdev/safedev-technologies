<?php

namespace App\Models;

use App\Services\InqordHomeContent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Blog extends Model
{
    public const IMAGE_DIR = 'assets/images/blog';

    protected $fillable = [
        'admin_id', 'title', 'slug', 'categories', 'excerpt', 'content', 'image', 'author', 'author_photo',
        'meta_title', 'meta_description', 'status', 'views', 'published_at',
    ];

    protected $casts = [
        'status' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function scopePublished($query)
    {
        return $query->with('admin')->where('status', true)
            ->where(fn ($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()))
            ->orderByDesc('published_at')->orderByDesc('id');
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'post';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    /** Seeded posts keep Inqord theme paths (images/..., uploads/...); admin uploads are bare filenames. */
    public static function mediaUrl(?string $path, string $fallback = ''): string
    {
        if (! $path) {
            return $fallback;
        }
        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }
        if (Str::contains($path, '/')) {
            return app(InqordHomeContent::class)->img($path);
        }

        return asset_image(self::IMAGE_DIR . '/' . $path);
    }

    public function getImageUrlAttribute(): string
    {
        return self::mediaUrl($this->image, asset_image('assets/images/noimage.png'));
    }

    public function getAuthorNameAttribute(): string
    {
        return $this->author ?: ($this->admin->name ?? 'Admin');
    }

    public function getAuthorPhotoUrlAttribute(): string
    {
        $admin = $this->admin ?? Admin::orderBy('id')->first();
        if ($admin && $admin->photo) {
            $file = dirname(base_path()) . '/assets/images/admin/' . ltrim((string) $admin->photo, '/');
            if (is_file($file)) {
                return asset_image('assets/images/admin/' . $admin->photo);
            }
        }

        return url('assets/inqord/uploads/safedev-logo.png');
    }

    public function getCategoryListAttribute(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->categories))));
    }

    public function getUrlAttribute(): string
    {
        return route('front.blog.show', $this->slug);
    }

    public function getSummaryAttribute(): string
    {
        return $this->excerpt ?: Str::limit(trim(strip_tags((string) $this->content)), 160);
    }

    public function getReadingTimeAttribute(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags((string) $this->content)) / 200));
    }
}
