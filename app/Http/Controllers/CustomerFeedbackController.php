<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerFeedbackController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
            'category' => ['nullable', 'string', 'in:umum,produk,pengiriman'],
            'order_id' => ['nullable', 'integer', 'exists:orders,id'],
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
        ]);

        $customer = Auth::guard('customer')->user();
        abort_unless($customer instanceof Customer, 401);

        if (! empty($data['order_id'])) {
            $order = Order::findOrFail($data['order_id']);
            $ownsOrder = $order->customer_id === $customer->id
                || (is_null($order->customer_id) && $order->customer_email === $customer->email);
            abort_unless($ownsOrder, 404);

            if (! empty($data['product_id'])) {
                abort_unless($order->items()->where('product_id', $data['product_id'])->exists(), 404);
            }
        }

        Testimonial::create([
            'customer_id' => $customer->id,
            'customer_name' => trim($customer->first_name.' '.$customer->last_name),
            'rating' => $data['rating'],
            'message' => $data['message'],
            'category' => $data['category'] ?? 'umum',
            'order_id' => $data['order_id'] ?? null,
            'product_id' => $data['product_id'] ?? null,
        ]);

        return redirect()->route('customer.profile')->with('status', 'Terima kasih! Feedback menunggu persetujuan admin sebelum ditampilkan.');
    }
}
