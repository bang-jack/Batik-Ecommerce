<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'customer_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'tracking_number',
        'shipped_at',
        'status',
        'subtotal',
        'shipping_cost',
        'total_amount',
        'placed_at',

        'destination_id',
        'recipient_name',
        'shipping_courier',
        'shipping_service',
        'shipping_cashback',
        'shipping_etd',
        'cancelled_at',
        'cancel_reason'
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'placed_at' => 'datetime',
            'shipped_at' => 'datetime',
            'cancelled_at' => 'datetime'
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function paymentDeadline(): \Illuminate\Support\Carbon
    {
        return ($this->placed_at ?? $this->created_at)->copy()
            ->addHours(config('shop.payment_window_hours', 24));
    }

    public function notificationEmail(): ?string
    {
        return $this->customer_email ?: $this->customer?->email;
    }

}
