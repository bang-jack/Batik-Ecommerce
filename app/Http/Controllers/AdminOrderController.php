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
            'orders' => Order::withCount('items')->with('payments')->latest()->paginate(15),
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

        $order->update([
            ...$data,
            'shipped_at' => $data['status'] === 'shipped'
                ? ($order->shipped_at ?? now())
                : $order->shipped_at,
        ]);

        return back()->with('status', 'Status dan informasi pengiriman pesanan berhasil diperbarui.');
    }
}
