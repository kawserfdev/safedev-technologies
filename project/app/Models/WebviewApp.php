<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class WebviewApp extends Model
{
    protected $fillable = [
        'user_id',
        'invoice_id',
        'payment_status',
        'build_price',
        'paid_at',
        'name',
        'app_name',
        'package_id',
        'website_url',
        'splash_tagline',
        'splash_loading_message',
        'splash_color_start',
        'splash_color_center',
        'splash_color_end',
        'push_enabled',
        'google_services_path',
        'fcm_server_key',
        'exit_title',
        'exit_message',
        'exit_yes',
        'exit_no',
        'version_name',
        'version_code',
        'icon_path',
        'keystore_path',
        'keystore_store_password',
        'keystore_alias',
        'keystore_key_password',
        'status',
        'build_log',
        'build_callback_token',
        'github_run_id',
        'apk_path',
        'release_apk_path',
        'aab_path',
        'download_token',
        'last_built_at',
    ];

    protected $hidden = [
        'keystore_store_password',
        'keystore_key_password',
        'fcm_server_key',
    ];

    protected $casts = [
        'version_code'  => 'integer',
        'push_enabled'  => 'boolean',
        'build_price'   => 'decimal:2',
        'last_built_at' => 'datetime',
        'paid_at'       => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function paymentStatusLabel(): string
    {
        return match ($this->payment_status) {
            'paid'    => 'Paid',
            'pending' => 'Pending',
            'failed'  => 'Failed',
            default   => 'Unpaid',
        };
    }

    public function paymentBadgeClass(): string
    {
        return match ($this->payment_status) {
            'paid'    => 'badge-success',
            'pending' => 'badge-warning',
            'failed'  => 'badge-danger',
            default   => 'badge-secondary',
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'building' => 'Building…',
            'built'    => 'Ready',
            'failed'   => 'Failed',
            default    => 'Draft',
        };
    }

    public function statusHint(): ?string
    {
        if ($this->status === 'building' && config('webview_app.build_driver') === 'github') {
            return 'GitHub Actions — usually 5–15 min. Refresh page.';
        }

        if ($this->status === 'failed') {
            $log = (string) ($this->build_log ?? '');
            if (str_contains($log, 'APK সার্ভারে আসেনি') || str_contains($log, 'No APK') || str_contains($log, 'without APK')) {
                return 'GitHub build OK, কিন্তু APK সার্ভারে আসেনি — আবার Release চাপুন (workflow আপডেট দরকার)।';
            }
            if (str_contains($log, 'ERROR:')) {
                if (preg_match('/ERROR:\s*(.+)/', $log, $m)) {
                    return \Illuminate\Support\Str::limit(trim($m[1]), 120);
                }
            }

            return 'Build failed — Log বাটনে বিস্তারিত দেখুন।';
        }

        return null;
    }

    public function userStatusHint(): ?string
    {
        return match ($this->status) {
            'building' => 'আপনার অ্যাপ তৈরি হচ্ছে — সাধারণত ৫–১৫ মিনিট সময় লাগে।',
            'failed'   => 'অ্যাপ তৈরি করা যায়নি — সহায়তার জন্য সাপোর্টে যোগাযোগ করুন।',
            default    => null,
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'building' => 'badge-warning',
            'built'    => 'badge-success',
            'failed'   => 'badge-danger',
            default    => 'badge-secondary',
        };
    }

    public function fcmTopic(): string
    {
        return preg_replace('/[^a-zA-Z0-9\-_.~%]/', '_', $this->package_id) ?: 'app_' . $this->id;
    }

    public function publicDownloadUrl(): ?string
    {
        if (!$this->download_token || !$this->isPubliclyDownloadable()) {
            return null;
        }

        return route('webview-app.download.page', ['token' => $this->download_token]);
    }

    /** পাবলিক QR/ডাউনলোড — টোকেন + ডিস্কে APK দুটোই থাকতে হবে */
    public function isPubliclyDownloadable(): bool
    {
        return $this->hasReleaseApkFile() || $this->hasDebugApkFile();
    }

    public function hasReleaseApkFile(): bool
    {
        return (bool) $this->release_apk_path
            && Storage::disk('local')->exists($this->release_apk_path);
    }

    public function hasDebugApkFile(): bool
    {
        return (bool) $this->apk_path
            && Storage::disk('local')->exists($this->apk_path);
    }

    public function iconFilePath(): ?string
    {
        if (!$this->icon_path) {
            return null;
        }

        return storage_path('app/public/' . ltrim($this->icon_path, '/'));
    }

    public function hasStoredIcon(): bool
    {
        $path = $this->iconFilePath();

        return $path !== null && is_file($path);
    }

    public function iconUrl(): ?string
    {
        if (!$this->hasStoredIcon()) {
            return null;
        }

        return Storage::disk('public')->url($this->icon_path);
    }

    public function iconBuildErrorMessage(): string
    {
        if (!$this->icon_path) {
            return 'App icon upload করা হয়নি। Edit → Replace Icon → Update করুন।';
        }

        return 'Icon file server-এ নেই। Edit থেকে icon আবার upload করুন। Folder: storage/app/public/webview-app-icons/';
    }
}
