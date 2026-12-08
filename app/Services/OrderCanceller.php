<?php

// app/Services/OrderCanceller.php
namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderCanceller
{
    public function cancel(Order $order, string $reason): void
    {
        DB::transaction(function () use ($order, $reason) {
            // Lock agar dua request cancel bersamaan tidak mengembalikan stok dua kali.
            $locked = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== 'pending') {
                throw ValidationException::withMessages([
                    'order' => 'Pesanan ini sudah diproses dan tidak dapat dibatalkan.',
                ]);
            }

            foreach ($locked->items as $item) {
                Product::whereKey($item->product_id)->increment('stock', $item->quantity);
            }

            // Pastikan 'cancelled' valid di kolom payments.status (jika enum, tambahkan).
            Payment::where('order_id', $locked->id)->where('status', 'pending')
                ->update(['status' => 'cancelled']);

            // TODO(pembayaran): bila sudah ada transaksi di gateway, batalkan/biarkan expired.
            // TODO(pengiriman): bila ada shipment RajaOngkir (ro_order_no), panggil cancelOrder() dulu.

            $locked->update([
                'status'        => 'cancelled',
                'cancelled_at'  => now(),
                'cancel_reason' => $reason,
            ]);
        });
    }
}
