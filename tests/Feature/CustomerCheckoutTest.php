<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_includes_csrf_token_for_checkout_request(): void
    {
        $this->get(route('index'))
            ->assertOk()
            ->assertSee('name="csrf-token"', false)
            ->assertDontSee('Konfirmasi &amp; Checkout');
    }

    public function test_authenticated_customer_can_open_separate_checkout_page(): void
    {
        $customer = $this->customer();
        $this->product();

        $this->actingAs($customer, 'customer')
            ->get(route('customer.checkout'))
            ->assertOk()
            ->assertSee('Checkout')
            ->assertSee('Alamat tujuan')
            ->assertSee('Kontak untuk pesanan')
            ->assertSee('COD')
            ->assertSee('E-Wallet')
            ->assertSee('QRIS')
            ->assertDontSee('Pilih layanan pengiriman')
            ->assertSee($customer->email);
    }

    public function test_checkout_is_saved_and_visible_in_admin(): void
    {
        $customer = $this->customer();
        $product = $this->product();

        $response = $this->actingAs($customer, 'customer')->postJson(
            route('customer.orders.store'),
            $this->checkoutData($product)
        );

        $response->assertCreated()
            ->assertJsonPath('total_amount', 260000);

        $order = Order::with('items')->firstOrFail();
        $this->assertSame(1, $order->items->count());
        $this->assertSame(3, $product->fresh()->stock);
        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Maya Putri',
            'customer_email' => $customer->email,
            'customer_phone' => '081234567890',
            'shipping_address' => 'Jalan Batik 10, Yogyakarta',
            'subtotal' => 240000,
            'shipping_cost' => 20000,
            'total_amount' => 260000,
        ]);
        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'method' => 'E-Wallet',
            'status' => 'pending',
        ]);

        $admin = User::factory()->create();
        $this->actingAs($admin, 'admin')
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('Maya Putri')
            ->assertSee('Rp 260.000');

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee($order->order_number);
    }

    public function test_checkout_rejects_insufficient_stock_without_saving_an_order(): void
    {
        $customer = $this->customer();
        $product = $this->product(['stock' => 1]);

        $this->actingAs($customer, 'customer')
            ->postJson(route('customer.orders.store'), $this->checkoutData($product))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('items');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
        $this->assertDatabaseCount('payments', 0);
        $this->assertSame(1, $product->fresh()->stock);
    }

    private function customer(): Customer
    {
        return Customer::create([
            'first_name' => 'Maya',
            'last_name' => 'Putri',
            'email' => 'maya@example.test',
            'phone_number' => '081234567890',
            'gender' => 'female',
            'password' => 'password',
        ]);
    }

    private function product(array $overrides = []): Product
    {
        return Product::create(array_merge([
            'name' => 'Kemeja Batik Checkout',
            'slug' => 'kemeja-batik-checkout',
            'price' => 120000,
            'stock' => 5,
            'is_active' => true,
            'sizes' => ['M', 'L'],
            'colorways' => [['name' => 'Merah', 'hex' => '#CC3344']],
        ], $overrides));
    }

    private function checkoutData(Product $product): array
    {
        return [
            'items' => [[
                'product_id' => $product->id,
                'quantity' => 2,
                'size' => 'M',
                'color' => 'Merah',
                'price' => 1,
            ]],
            'buyer' => [
                'name' => 'Maya Putri',
                'email' => 'maya@example.test',
            ],
            'shipping' => [
                'phone' => '081234567890',
                'city' => 'Yogyakarta',
                'address' => 'Jalan Batik 10',
            ],
            'payment_method' => 'E-Wallet',
            'total' => 1,
            'terms_accepted' => true,
        ];
    }
}
