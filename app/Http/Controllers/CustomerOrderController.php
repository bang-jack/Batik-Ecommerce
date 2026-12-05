<?php

namespace App\Http\Controllers;

use App\Mail\CustomerOrderCreated;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CustomerOrderController extends Controller
{
    public function checkout(): View
    {
        $customer = Auth::guard('customer')->user();
        if (! $customer instanceof Customer) {
            abort(401);
        }

        $products = Product::query()
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->get(['id', 'name', 'price', 'stock', 'image_path'])
            ->keyBy('id')
            ->map(static fn (Product $product): array => [
                'id' => (int) $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'stock' => (int) $product->stock,
                'image' => $product->image_url,
            ]);

        return view('store.checkout', compact('customer', 'products'));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1', 'max:50'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:99'],
            'items.*.size' => ['required', 'string', 'max:30'],
            'items.*.color' => ['required', 'string', 'max:100'],
            'buyer.name' => ['required', 'string', 'max:200'],
            'buyer.email' => ['nullable', 'email', 'max:255'],
            'shipping.phone' => ['required', 'string', 'max:30'],
            'shipping.city' => ['required', 'string', 'max:150'],
            'shipping.address' => ['required', 'string', 'max:2000'],
            'payment_method' => ['required', Rule::in(['QRIS', 'E-Wallet', 'COD'])],
            'terms_accepted' => ['accepted'],
        ]);

        $customer = Auth::guard('customer')->user();
        if (! $customer instanceof Customer) {
            abort(401);
        }

        $order = DB::transaction(function () use ($validated, $customer): Order {
            $productIds = collect($validated['items'])->pluck('product_id')->unique();
            $products = Product::query()
                ->whereIn('id', $productIds)
                ->where('is_active', true)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            $quantities = collect($validated['items'])
                ->groupBy('product_id')
                ->map(fn ($items) => $items->sum('quantity'));

            foreach ($quantities as $productId => $quantity) {
                $product = $products->get($productId);
                if (! $product || $quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'items' => 'Stok produk berubah atau tidak mencukupi. Periksa kembali keranjang.',
                    ]);
                }
            }

            $subtotal = 0;
            foreach ($validated['items'] as $index => $item) {
                $product = $products->get($item['product_id']);
                $sizes = $product?->sizes ?: ['S', 'M', 'L'];
                $colorways = $product?->colorways ?: [
                    ['name' => 'Warna utama', 'hex' => '#8A5A36'],
                ];
                $colors = array_column($colorways, 'name');

                if (! $product || ! in_array($item['size'], $sizes, true) || ! in_array($item['color'], $colors, true)) {
                    throw ValidationException::withMessages([
                        "items.{$index}" => 'Pilihan produk sudah tidak tersedia. Muat ulang katalog dan coba kembali.',
                    ]);
                }

                $subtotal += (float) $product->price * $item['quantity'];
            }

            $shippingCost = $subtotal >= 750000 ? 0 : 20000;
            $order = Order::create([
                'order_number' => 'ORD-'.now()->format('Ymd').'-'.Str::upper(Str::random(8)),
                'customer_id' => $customer->id,
                'customer_name' => trim($validated['buyer']['name']),
                'customer_email' => $validated['buyer']['email'] ?: null,
                'customer_phone' => $validated['shipping']['phone'],
                'shipping_address' => trim($validated['shipping']['address']).', '.trim($validated['shipping']['city']),
                'status' => 'pending',
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'total_amount' => $subtotal + $shippingCost,
                'placed_at' => now(),
            ]);

            foreach ($validated['items'] as $item) {
                $product = $products->get($item['product_id']);
                $lineSubtotal = (float) $product->price * $item['quantity'];

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'sku' => $product->sku,
                    'size' => $item['size'],
                    'color' => $item['color'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'subtotal' => $lineSubtotal,
                ]);
            }

            foreach ($quantities as $productId => $quantity) {
                $products->get($productId)->decrement('stock', $quantity);
            }

            Payment::create([
                'order_id' => $order->id,
                'method' => $validated['payment_method'],
                'amount' => $order->total_amount,
                'status' => 'pending',
            ]);

            return $order;
        }, 3);

        $order->load(['items', 'payment']);
        if ($order->customer_email) {
            try {
                Mail::to($order->customer_email)->queue(new CustomerOrderCreated($order));
            } catch (\Throwable $mailException) {
                Log::warning('Order confirmation email could not be queued', [
                    'order_id' => $order->id,
                    'customer_id' => $customer->id,
                    'message' => $mailException->getMessage(),
                ]);
            }
        }

        return response()->json([
            'message' => 'Pesanan berhasil dibuat.',
            'order_number' => $order->order_number,
            'total_amount' => (float) $order->total_amount,
            'payment_method' => $order->payment->method,
            'order_url' => route('customer.orders.show', $order),
        ], 201);
    }
}
