<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayAppDevice extends Model
{
    protected $fillable = [
        'merchant_id',
        'user_id',
        'token_hash',
        'device_name',
        'app_version',
        'login_method',
        'ip_address',
        'last_seen_at',
        'last_sms_at',
        'sms_count',
    ];

    protected $hidden = ['token_hash'];

    protected $casts = [
        'last_seen_at' => 'datetime',
        'last_sms_at'  => 'datetime',
    ];

    public function merchant()
    {
        return $this->belongsTo(PayMerchant::class, 'merchant_id');
    }

    /** Seen by the server within the last 15 minutes (the app syncs every 5). */
    public function isOnline(): bool
    {
        return $this->last_seen_at !== null && $this->last_seen_at->gt(now()->subMinutes(15));
    }
}
