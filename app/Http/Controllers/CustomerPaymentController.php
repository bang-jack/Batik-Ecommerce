<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\PaymentManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Throwable;

class CustomerPaymentController extends Controller
{
    public function __construct(private PaymentManager $payments) {}

    private function authorizeOrder(Order $order): void
    {
        abort_unless($order->customer_id === Auth::guard('customer')->id(), 404);
    }

    /** "Bayar sekarang" dari halaman detail pesanan. Nilai method: "va:BCA" atau "qris:". */
    public function store(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeOrder($order);

        $data = $request->validate([
            'method' => ['required', 'regex:/^(va:[A-Za-z0-9_]+|qris:)$/'],
        ], ['method.required' => 'Pilih metode pembayaran.', 'method.regex' => 'Metode pembayaran tidak valid.']);

        [$type, $channel] = explode(':', $data['method'], 2);

        $this->payments->initiate($order, $type, $channel ?: null);   // ValidationException -> kembali dengan pesan

        return back()->with('success', 'Instruksi pembayaran telah dibuat dan dikirim ke email Anda.');
    }

    /** Tombol "Cek status pembayaran" (berguna saat callback belum sampai / dev lokal). */
    public function refresh(Order $order, Payment $payment): RedirectResponse
    {
        $this->authorizeOrder($order);
        abort_unless($payment->order_id === $order->id, 404);

        try {
            $payment = $this->payments->sync($payment);
        } catch (Throwable $e) {
            report($e);

            return back()->withErrors(['payment' => 'Status pembayaran belum dapat dicek. Coba lagi sebentar.']);
        }

        return back()->with('success', $payment->status === 'paid'
            ? 'Pembayaran diterima. Terima kasih!'
            : 'Belum ada pembayaran yang terdeteksi.');
    }
}
