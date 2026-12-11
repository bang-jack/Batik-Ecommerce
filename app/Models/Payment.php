<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'order_id', 'reference', 'method', 'channel_code', 'transaction_id', 'amount', 'status',
        'va_number', 'qr_string', 'payment_url', 'expired_at', 'paid_at',
        'merchant_receives', 'gateway_response', 'proof_image_path',
    ];


    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'merchant_receives' => 'decimal:2',
            'expired_at' => 'datetime',
            'paid_at' => 'datetime',
            'gateway_response' => 'array',
        ];

    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function isActive(): bool
    {
        return $this->status === "pending" && (!$this->expired_at || $this->expired_at->isFuture());
    }

    /** Biaya gateway = nominal dibayar - nilai yang diterima merchant. */
    protected function feeAmount(): Attribute
    {
        return Attribute::get(fn () => $this->merchant_receives === null
            ? null
            : (float) $this->amount - (float) $this->merchant_receives);
    }

    /** Pembayaran masuk tetapi order sudah dibatalkan: perlu ditangani admin (refund / buka kembali). */
    public function scopeNeedsReview($query)
    {
        return $query->where('status', 'paid')
            ->whereHas('order', fn ($o) => $o->where('status', 'cancelled'));
    }

    // public function qrSvg(): ?string
    // {
    //     if (! $this->qr_string) return null;

    //     return (new \BaconQrCode\Writer(new \BaconQrCode\Renderer\ImageRenderer(
    //         new \BaconQrCode\Renderer\RendererStyle\RendererStyle(240),
    //         new \BaconQrCode\Renderer\Image\SvgImageBackEnd()
    //     )))->writeString($this->qr_string);
    // }

}
