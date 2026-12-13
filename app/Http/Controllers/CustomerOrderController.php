<?php

namespace App\Http\Controllers;

use App\Integrations\RajaOngkir\PaymentService;
use App\Integrations\RajaOngkir\ShippingService;
use App\Mail\CustomerOrderCreated;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Services\OrderCanceller;
use App\Services\PaymentManager;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class CustomerOrderController extends Controller
{
    public function __construct(
        private PaymentService $payment_service,
        private ShippingService $shipping_service,
        private PaymentManager $payments
    ) {}

    private function customer(): Customer
    {
        $customer = Auth::guard('customer')->user();
        abort_unless($customer instanceof Customer, 401);

        return $customer;
    }

    private function authorizeOrder(Order $order): void
    {
        abort_unless($order->customer_id === $this->customer()->id, 404);
    }

    /* ---------------------------------------------------------------- Checkout */

    public function checkout(): View
    {
        $customer = $this->customer();

        // Payment menyusul: kegagalan API tidak boleh memblokir checkout.
        try {
            $methods_data = $this->payment_service->getMethods()['data'] ?? [];
        } catch (Throwable $e) {
            report($e);
            $methods_data = [];
        }

        $products = Product::query()
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->get(['id', 'name', 'price', 'stock', 'image_path'])
            ->keyBy('id')
            ->map(static fn (Product $product): array => [
                'id'    => (int) $product->id,
                'name'  => $product->name,
                'price' => (float) $product->price,
                'stock' => (int) $product->stock,
                'image' => $product->image_url,
            ]);

        return view('store.checkout', compact('customer', 'products', 'methods_data'));
    }

    public function searchDestination(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'keyword' => ['required', 'string', 'min:3', 'max:100'],
        ]);

        try {
            return response()->json($this->shipping_service->searchDestination($validated['keyword']));
        } catch (RequestException|ConnectionException $e) {
            report($e);

            return response()->json(['message' => 'Pencarian lokasi sedang tidak tersedia. Coba lagi sebentar.'], 502);
        }
    }

    public function shippingOptions(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'destination_id'       => ['required', 'integer'],
            'items'                => ['required', 'array', 'min:1', 'max:50'],
            'items.*.product_id'   => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity'     => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $cart = $this->priceCart($validated['items']);

        try {
            $response = $this->shipping_service->calculatePrice(
                $this->calculateParams((int) $validated['destination_id'], $cart)
            );
        } catch (RequestException|ConnectionException $e) {
            report($e);

            return response()->json(['message' => 'Ongkos kirim belum dapat dihitung. Coba lagi sebentar.'], 502);
        }

        $data = $response['data'] ?? [];

        $options = collect(ShippingService::ALLOWED_TYPES)
            ->flatMap(fn ($type) => $data[$type] ?? [])
            ->map(fn ($o) => [
                'courier' => $o['shipping_name'],
                'service' => $o['service_name'],
                'cost'    => (int) $o['shipping_cost_net'],   // lihat catatan di bawah
                'etd'     => $o['etd'] ?? '',
            ])
            ->sortBy('cost')
            ->values();

        return response()->json(['options' => $options]);
    }

    /* ------------------------------------------------------------ Create order */

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'items'                      => ['required', 'array', 'min:1', 'max:50'],
            'items.*.product_id'         => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity'           => ['required', 'integer', 'min:1', 'max:99'],
            'items.*.size'               => ['required', 'string', 'max:30'],
            'items.*.color'              => ['required', 'string', 'max:100'],

            'buyer.name'                 => ['required', 'string', 'max:200'],
            'buyer.email'                => ['nullable', 'email', 'max:255'],

            'shipping.phone'             => ['required', 'regex:/^(0|62)[0-9]{8,13}$/'],
            'shipping.recipient_name'    => ['nullable', 'string', 'max:200'],
            'shipping.destination_id'    => ['required', 'integer'],
            'shipping.destination_label' => ['required', 'string', 'max:255'],
            'shipping.address'           => ['required', 'string', 'max:2000'],
            'shipping.courier'           => ['required', 'string', 'max:50'],
            'shipping.service'           => ['required', 'string', 'max:50'],

            'payment_type'               => ['nullable', 'in:va,qris'],   // opsional: payment menyusul
            'channel_code'               => ['nullable', 'string', 'max:50'],
            'terms_accepted'             => ['accepted'],
        ], [
            'shipping.phone.regex' => 'Nomor telepon harus diawali 0 atau 62 (tanpa tanda +).',
        ]);

        $customer = $this->customer();

        // 1) Harga dan ongkir dihitung server. Panggilan API eksternal DI LUAR transaksi DB.
        $cart = $this->priceCart($validated['items'], strict: true);

        try {
            $quote = $this->shipping_service->getValidatedShippingCost(
                $this->calculateParams((int) $validated['shipping']['destination_id'], $cart),
                $validated['shipping']['courier'],
                $validated['shipping']['service'],
            );
        } catch (RequestException|ConnectionException $e) {
            report($e);

            throw ValidationException::withMessages([
                'shipping' => 'Ongkos kirim belum dapat dihitung. Coba lagi sebentar.',
            ]);
        }

        // 2) Buat order + reservasi stok (atomik).
        $order = DB::transaction(function () use ($validated, $customer, $cart, $quote): Order {
            $products = Product::query()
                ->whereIn('id', collect($validated['items'])->pluck('product_id')->unique())
                ->where('is_active', true)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $quantities = collect($validated['items'])
                ->groupBy('product_id')
                ->map(fn ($rows) => $rows->sum('quantity'));

            foreach ($quantities as $productId => $quantity) {
                $product = $products->get($productId);

                if (! $product || $quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'items' => 'Stok produk berubah atau tidak mencukupi. Periksa kembali tas belanja.',
                    ]);
                }
            }

            $subtotal = collect($validated['items'])->sum(
                fn ($i) => (float) $products->get($i['product_id'])->price * $i['quantity']
            );

            if (abs($subtotal - $cart['subtotal']) > 0.01) {
                throw ValidationException::withMessages([
                    'items' => 'Harga produk berubah. Muat ulang halaman dan coba lagi.',
                ]);
            }

            $shippingCost = (float) $quote['shipping_cost_net'];
            $shipping     = $validated['shipping'];

            $order = Order::create([
                'order_number'      => 'ORD-' . now()->format('Ymd') . '-' . Str::upper(Str::random(8)),
                'customer_id'       => $customer->id,
                'customer_name'     => trim($validated['buyer']['name']),
                'customer_email'    => $validated['buyer']['email'] ?: null,
                'customer_phone'    => $shipping['phone'],
                'recipient_name'    => trim($shipping['recipient_name'] ?? '') ?: trim($validated['buyer']['name']),
                'shipping_address'  => trim($shipping['address']) . ', ' . trim($shipping['destination_label']),
                'destination_id'    => $shipping['destination_id'],
                'shipping_courier'  => $quote['shipping_name'],
                'shipping_service'  => $quote['service_name'],
                'shipping_cashback' => (float) ($quote['shipping_cashback'] ?? 0),
                'shipping_etd'      => $quote['etd'] ?? null,
                'status'            => 'pending',
                'subtotal'          => $subtotal,
                'shipping_cost'     => $shippingCost,
                'total_amount'      => $subtotal + $shippingCost,
                'placed_at'         => now(),
            ]);

            foreach ($validated['items'] as $item) {
                $product = $products->get($item['product_id']);

                $order->items()->create([
                    'product_id'   => $product->id,
                    'product_name' => $product->name,
                    'sku'          => $product->sku,
                    'size'         => $item['size'],
                    'color'        => $item['color'],
                    'quantity'     => $item['quantity'],
                    'unit_price'   => $product->price,
                    'subtotal'     => $product->price * $item['quantity'],
                ]);
            }

            foreach ($quantities as $productId => $quantity) {
                $products->get($productId)->decrement('stock', $quantity);
            }

            return $order;
        }, 3);

        // 3) Email konfirmasi: gagal kirim tidak boleh menggagalkan order.
        $order->loadMissing('items');
        if ($order->customer_email) {
            try {
                Mail::to($order->customer_email)->queue(new CustomerOrderCreated($order));
            } catch (Throwable $e) {
                Log::warning('Order confirmation email could not be queued', [
                    'order_id' => $order->id,
                    'message'  => $e->getMessage(),
                ]);
            }
        }

        $payment = null;
        $paymentError = null;

        if (! empty($validated['payment_type'])) {
            try {
                $payment = $this->payments->initiate($order, $validated['payment_type'], $validated['channel_code'] ?? null);
            } catch (ValidationException $e) {
                $paymentError = collect($e->errors())->flatten()->first();
            } catch (Throwable $e) {
                report($e);
                $paymentError = 'Pembayaran belum dapat dibuat. Anda dapat membayar dari halaman pesanan.';
            }
        }

        return response()->json([
            'message'       => 'Pesanan berhasil dibuat.',
            'order_number'  => $order->order_number,
            'total_amount'  => (float) $order->total_amount,
            'shipping_cost' => (float) $order->shipping_cost,
            'payment'       => $payment ? ['method' => $payment->method, 'status' => $payment->status] : null,
            'payment_error' => $paymentError,   // order tetap tersimpan; bayar nanti dari halaman pesanan
            'order_url'     => route('customer.orders.show', $order),
        ], 201);
    }

    /* --------------------------------------------------------------- Get order */

    public function index(): View
    {
        $orders = Order::query()
            ->where('customer_id', $this->customer()->id)
            ->withCount('items')
            ->latest('id')
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));   // sesuaikan nama view
    }

    public function show(Order $order, PaymentManager $payments): View
    {
        $this->authorizeOrder($order);
        $order->load(['items', 'payments']);

        $methods = $order->status === 'pending' ? rescue(fn () => $payments->methods(), [], true) : [];

        return view('customer.orders.show', compact('order', 'methods'));

    }

    /* ------------------------------------------------------------ Cancel order */

    public function cancel(Request $request, Order $order, OrderCanceller $canceller): RedirectResponse
    {
        $this->authorizeOrder($order);

        $data = $request->validate(['reason' => ['nullable', 'string', 'max:255']]);

        $canceller->cancel($order, $data['reason'] ?? 'Dibatalkan oleh pelanggan');

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }

    /* ----------------------------------------------------------------- Helpers */

    /** Subtotal dan berat dihitung dari database, bukan dari browser. */
    private function priceCart(array $items, bool $strict = false): array
    {
        $products = Product::query()
            ->whereIn('id', collect($items)->pluck('product_id')->unique())
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        $subtotal = 0;
        $grams    = 0;

        foreach ($items as $index => $item) {
            $product = $products->get($item['product_id']);

            if (! $product) {
                throw ValidationException::withMessages(["items.{$index}" => 'Produk sudah tidak tersedia.']);
            }

            if ($strict) {   // validasi ukuran dan warna, seperti versi lama
                $sizes  = $product->sizes ?: ['S', 'M', 'L'];
                $colors = array_column($product->colorways ?: [['name' => 'Warna utama']], 'name');

                if (! in_array($item['size'], $sizes, true) || ! in_array($item['color'], $colors, true)) {
                    throw ValidationException::withMessages([
                        "items.{$index}" => 'Pilihan produk sudah tidak tersedia. Muat ulang katalog dan coba kembali.',
                    ]);
                }
            }

            $subtotal += (float) $product->price * $item['quantity'];
            $grams    += ($product->weight_gram ?: config('shop.default_weight_gram', 500)) * $item['quantity'];
        }

        return ['subtotal' => $subtotal, 'grams' => $grams];
    }

    private function calculateParams(int $destinationId, array $cart): array
    {
        $origin = config('shop.origin');
        $weight = config('rajaongkir.shipping.weight_unit', 'kg') === 'gram'
            ? $cart['grams']
            : round($cart['grams'] / 1000, 2);

        return [
            'shipper_destination_id'  => $origin['destination_id'],
            'receiver_destination_id' => $destinationId,
            'origin_pin_point'        => $origin['pin_point'],
            'destination_pin_point'   => $origin['pin_point'],   // TODO: pin point pelanggan (peta); sementara = origin
            'weight'                  => $weight,
            'item_value'              => (int) $cart['subtotal'],
            'cod'                     => 'no',
        ];
    }
}
