<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AdminDashboardOrderChartTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_chart_filters_orders_by_year_and_month(): void
    {
        $this->actingAs(User::factory()->create(), 'admin');

        $year = (int) now()->year;
        $month = (int) now()->month;
        $targetDate = Carbon::createFromDate($year, $month, 1);
        $this->createOrder('ORD-CHART-TARGET', 120000, $targetDate);
        $this->createOrder('ORD-CHART-CANCELLED', 80000, $targetDate, 'cancelled');
        $this->createOrder(
            'ORD-CHART-OTHER-MONTH',
            200000,
            Carbon::createFromDate($year, $month, 1)->subMonth()
        );
        $this->createOrder(
            'ORD-CHART-OTHER-YEAR',
            300000,
            Carbon::createFromDate($year - 1, $month, 1)
        );

        $this->get(route('admin.dashboard', ['year' => $year, 'month' => $month]))
            ->assertOk()
            ->assertSee('name="year"', false)
            ->assertSee('name="month"', false)
            ->assertSee('Rp 120.000')
            ->assertSee('Nilai Pesanan Bulan Ini')
            ->assertSee('"label":"' . $targetDate->day . '","total":120000', false);
    }

    public function test_dashboard_chart_shows_monthly_totals_for_selected_year(): void
    {
        $this->actingAs(User::factory()->create(), 'admin');

        $year = (int) now()->year - 1;
        $this->createOrder('ORD-CHART-APRIL', 120000, Carbon::createFromDate($year, 4, 5));
        $this->createOrder('ORD-CHART-AUGUST', 200000, Carbon::createFromDate($year, 8, 10));
        $this->createOrder('ORD-CHART-OTHER-YEAR', 300000, Carbon::createFromDate($year - 1, 4, 5));

        $this->get(route('admin.dashboard', ['year' => $year]))
            ->assertOk()
            ->assertSee('Ringkasan tahunan ' . $year)
            ->assertSee('Rp 320.000')
            ->assertSee('"label":"April","total":120000', false)
            ->assertSee('"label":"Agustus","total":200000', false)
            ->assertSee('"label":"Januari","total":0', false);
    }

    public function test_monthly_order_value_includes_all_non_cancelled_orders(): void
    {
        $this->actingAs(User::factory()->create(), 'admin');
        $createdAt = Carbon::now()->startOfMonth();

        for ($number = 1; $number <= 10; $number++) {
            $this->createOrder('ORD-MONTHLY-' . $number, 10000, $createdAt);
        }
        $this->createOrder('ORD-MONTHLY-CANCELLED', 50000, $createdAt, 'cancelled');

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Nilai Pesanan Bulan Ini')
            ->assertSee('Rp 100.000');
    }

    private function createOrder(
        string $orderNumber,
        int $total,
        Carbon $createdAt,
        string $status = 'pending'
    ): void
    {
        $order = Order::create([
            'order_number' => $orderNumber,
            'customer_name' => 'Pelanggan Uji',
            'status' => $status,
            'subtotal' => $total,
            'shipping_cost' => 0,
            'total_amount' => $total,
        ]);
        $order->created_at = $createdAt;
        $order->updated_at = $createdAt;
        $order->save();
    }
}
