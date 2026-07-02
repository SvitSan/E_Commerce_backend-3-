<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'total_price',
        'subtotal',
        'discount_amount',
        'coupon_id',
        'status',
        'shipping_address',
        'payment_method',
        'payment_status',
        'delivery_status',
        'tracking_number',
        'delivery_notes',
        'return_status',
        'refund_status',
    ];

    protected $casts = [
        'total_price' => 'float',
        'subtotal' => 'float',
        'discount_amount' => 'float',
        'return_status' => 'string',
        'refund_status' => 'string',
    ];

    protected $appends = [
        'total_amount',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function getTotalAmountAttribute(): float
    {
        return (float) $this->total_price;
    }

    public function getPaymentStatusBadgeAttribute(): string
    {
        return match($this->payment_status) {
            'paid' => 'bg-emerald-100 text-emerald-800',
            'pending' => 'bg-amber-100 text-amber-800',
            'failed' => 'bg-red-100 text-red-800',
            'refunded' => 'bg-slate-100 text-slate-800',
            default => 'bg-slate-100 text-slate-800',
        };
    }

    public function getDeliveryStatusBadgeAttribute(): string
    {
        return match($this->delivery_status) {
            'delivered' => 'bg-emerald-100 text-emerald-800',
            'out_for_delivery' => 'bg-blue-100 text-blue-800',
            'shipped' => 'bg-indigo-100 text-indigo-800',
            'processing' => 'bg-purple-100 text-purple-800',
            'confirmed' => 'bg-cyan-100 text-cyan-800',
            'pending' => 'bg-amber-100 text-amber-800',
            'cancelled' => 'bg-red-100 text-red-800',
            default => 'bg-slate-100 text-slate-800',
        };
    }

    public function getReturnStatusBadgeAttribute(): string
    {
        return match($this->return_status) {
            'approved' => 'bg-emerald-100 text-emerald-800',
            'rejected' => 'bg-red-100 text-red-800',
            'processing' => 'bg-purple-100 text-purple-800',
            'requested' => 'bg-amber-100 text-amber-800',
            default => 'bg-slate-100 text-slate-800',
        };
    }

    public function getRefundStatusBadgeAttribute(): string
    {
        return match($this->refund_status) {
            'completed' => 'bg-emerald-100 text-emerald-800',
            'processing' => 'bg-purple-100 text-purple-800',
            'requested' => 'bg-amber-100 text-amber-800',
            'rejected' => 'bg-red-100 text-red-800',
            default => 'bg-slate-100 text-slate-800',
        };
    }

    public function canCancel(): bool
    {
        return in_array($this->status, ['pending', 'confirmed']) && $this->payment_status !== 'refunded';
    }

    public function canReturn(): bool
    {
        return $this->status === 'delivered' && is_null($this->return_status);
    }
}
