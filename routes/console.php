<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    $payments = app(\App\Services\PaymentManager::class);

    // Percobaan bayar yang gagal sebelum mendapat id dari gateway
    \App\Models\Payment::where('status', 'pending')->whereNull('transaction_id')
        ->where('created_at', '<', now()->subMinutes(5))->update(['status' => 'failed']);

    // Rekonsiliasi cadangan jika callback tidak sampai
    \App\Models\Payment::where('status', 'pending')->whereNotNull('transaction_id')
        ->where('created_at', '>', now()->subDays(2))
        ->each(fn ($p) => rescue(fn () => $payments->sync($p)));
})->everyFiveMinutes()->name('payments-sync-pending')->withoutOverlapping();

Schedule::call(function () {
    $payments  = app(\App\Services\PaymentManager::class);
    $canceller = app(\App\Services\OrderCanceller::class);

    \App\Models\Order::where('status', 'pending')
        ->where('placed_at', '<', now()->subHours(config('shop.payment_window_hours', 24)))
        ->each(function ($order) use ($payments, $canceller) {
            // Pastikan pembayaran yang terlambat terdeteksi dulu sebelum order dibatalkan
            $order->payments()->where('status', 'pending')->each(fn ($p) => rescue(fn () => $payments->sync($p)));

            if ($order->refresh()->status === 'pending') {
                rescue(fn () => $canceller->cancel($order, 'Kedaluwarsa: belum dibayar'));
            }
        });
})->everyTenMinutes()->name('orders-cancel-expired')->withoutOverlapping();
