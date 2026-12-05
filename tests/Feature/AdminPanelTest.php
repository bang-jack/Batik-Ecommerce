<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_is_available_without_login(): void
    {
        $this->get(route('admin.dashboard'))->assertOk();
        $this->get('/admin/login')->assertNotFound();
    }

    public function test_dashboard_shows_new_orders_and_low_stock_products(): void
    {
        $this->actingAs(User::factory()->create(), 'admin');

        Product::create([
            'name' => 'Batik Tulis',
            'slug' => 'batik-tulis',
            'price' => 250000,
            'stock' => 2,
            'low_stock_threshold' => 5,
            'is_active' => true,
        ]);
        $order = Order::create([
            'order_number' => 'ORD-0001',
            'customer_name' => 'Pelanggan Uji',
            'status' => 'pending',
            'subtotal' => 250000,
            'shipping_cost' => 0,
            'total_amount' => 250000,
        ]);
        Payment::create([
            'order_id' => $order->id,
            'method' => 'transfer',
            'amount' => 250000,
            'status' => 'pending',
        ]);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Pesanan Baru')
            ->assertSee('Stok Rendah')
            ->assertSee('Nilai Pesanan')
            ->assertSee('Stok Produk Rendah')
            ->assertSee('Batik Tulis')
            ->assertSee('ORD-0001');
    }

    public function test_admin_menu_routes_render_their_pages(): void
    {
        foreach ([
            'admin.orders.index',
            'admin.payments.index',
            'admin.products.index',
            'admin.categories.index',
            'admin.pages.index',
            'admin.audit-logs.index',
            'admin.admins.index',
            'admin.profile',
            'admin.password',
        ] as $routeName) {
            $this->get(route($routeName))->assertOk();
        }
    }
}
