<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTransaction extends Model
{
    protected $fillable = [
        'merchant_id',
        'invoice_id',
        'full_name',
        'email',
        'amount',
        'currency',
        'metadata',
        'redirect_url',
        'cancel_url',
        'webhook_url',
        'status',
        'gateway_provider',
        'gateway_invoice_id',
        'payment_method',
        'sender_number',
        'transaction_id',
        'admin_note',
        'paid_at',
        'webhook_sent_at',
    ];

    protected $casts = [
        'metadata' => 'array',
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'webhook_sent_at' => 'datetime',
    ];

    public function merchant()
    {
        return $this->belongsTo(PayMerchant::class, 'merchant_id');
    }

    /** Transactions of the platform itself (not of a Surokkha Pay merchant). */
    public function scopePlatform($query)
    {
        return $query->whereNull('merchant_id');
    }

    public function scopeOwnedBy($query, ?int $merchantId)
    {
        return $merchantId ? $query->where('merchant_id', $merchantId) : $query->whereNull('merchant_id');
    }

    public function methodKind(): ?string
    {
        return $this->payment_method ? PayMethod::kindOf($this->payment_method) ?? 'wallet' : null;
    }

    public function isPaid(): bool
    {
        return $this->status === 'completed';
    }

    public function verifyStatus(): string
    {
        return match ($this->status) {
            'completed' => 'COMPLETED',
            'failed' => 'FAILED',
            'cancelled' => 'CANCELLED',
            default => 'PENDING',
        };
    }
}
