<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaySubscriptionOrder extends Model
{
    protected $fillable = [
        'merchant_id',
        'user_id',
        'plan',
        'amount',
        'invoice_id',
        'status',
        'paid_at',
    ];

    protected $casts = [
        'amount'  => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function merchant()
    {
        return $this->belongsTo(PayMerchant::class, 'merchant_id');
    }

    public function planLabel(): string
    {
        return PayMerchant::PLANS[$this->plan]['label'] ?? $this->plan;
    }

    /** Marks the order paid and extends the merchant subscription once. */
    public function markPaid(): bool
    {
        $claimed = self::whereKey($this->id)
            ->where('status', '!=', 'paid')
            ->update(['status' => 'paid', 'paid_at' => now()]);

        if (! $claimed) {
            return false;
        }

        $this->refresh();
        $this->merchant?->extendSubscription($this->plan);

        return true;
    }
}
