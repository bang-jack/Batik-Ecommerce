<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminOrderController extends Controller
{
    public function index(): View
    {
        return view('admin.orders.index', [
            'orders' => Order::withCount('items')->with('payment')->latest()->paginate(15)
            ->withExists(['payments as is_paid' => fn ($q) => $q->where('status', 'paid')]),
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'string', 'in:pending,processing,shipped,completed,cancelled'],
            'tracking_number' => ['nullable', 'string', 'max:100'],
        ]);

        if ($data['status'] === 'shipped' && ! $data['tracking_number']) {
            return back()->withErrors([
                'tracking_number' => 'Nomor resi wajib diisi sebelum pesanan ditandai dikirim.',
            ]);
        }

        $new = $request->validated()['status'];

        if (in_array($new, ['processing', 'shipped', 'completed'], true)
            && ! $order->payments()->where('status', 'paid')->exists()) {
            return back()->withErrors(['status' => 'Pesanan belum dibayar.']);
        }

        if ($new === 'cancelled') {
            app(\App\Services\OrderCanceller::class)->cancel($order, 'Dibatalkan oleh admin');

            return back()->with('success', 'Pesanan dibatalkan.');
        }

        $order->update([
            ...$data,
            'shipped_at' => $data['status'] === 'shipped'
                ? ($order->shipped_at ?? now())
                : $order->shipped_at,
        ]);

        return back()->with('status', 'Status dan informasi pengiriman pesanan berhasil diperbarui.');
    }
}
