<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\StaticPage;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard(Request $request): View
    {
        $currentYear = (int) now()->year;
        $firstOrderDate = Order::query()->oldest('created_at')->value('created_at');
        $firstOrderYear = $firstOrderDate ? Carbon::parse($firstOrderDate)->year : $currentYear;
        $availableYears = array_reverse(range(min($firstOrderYear, $currentYear), $currentYear));
        $validated = $request->validate([
            'year' => ['nullable', 'integer', Rule::in($availableYears)],
            'month' => ['nullable', 'integer', 'between:1,12'],
        ]);
        $selectedYear = (int) ($validated['year'] ?? $currentYear);
        $selectedMonth = isset($validated['month']) ? (int) $validated['month'] : null;
        $periodExpression = $this->orderChartPeriodExpression($selectedMonth !== null);
        $periodTotals = Order::query()
            ->where('status', '!=', 'cancelled')
            ->whereYear('created_at', $selectedYear)
            ->when($selectedMonth !== null, fn ($query) => $query->whereMonth('created_at', $selectedMonth))
            ->selectRaw("{$periodExpression} as period, SUM(total_amount) as total")
            ->groupByRaw($periodExpression)
            ->get()
            ->mapWithKeys(fn ($row) => [(int) $row->period => (float) $row->total]);

        $monthNames = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
        $lastPeriod = $selectedMonth !== null
            ? Carbon::createFromDate($selectedYear, $selectedMonth, 1)->daysInMonth
            : ($selectedYear === $currentYear ? (int) now()->month : 12);
        if ($selectedMonth === (int) now()->month && $selectedYear === $currentYear) {
            $lastPeriod = min($lastPeriod, (int) now()->day);
        }
        $ordersChartData = collect(range(1, $lastPeriod))->map(fn (int $period) => [
            'label' => $selectedMonth === null ? $monthNames[$period] : (string) $period,
            'total' => (float) ($periodTotals[$period] ?? 0),
        ]);

        return view('admin.index', [
            'newOrdersCount' => Order::where('status', 'pending')->count(),
            'monthlyOrderValue' => Order::query()
                ->where('status', '!=', 'cancelled')
                ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->sum('total_amount'),
            'lowStockCount' => Product::where('is_active', true)
                ->whereColumn('stock', '<=', 'low_stock_threshold')
                ->count(),
            'pendingPaymentsCount' => Payment::where('status', 'pending')->count(),
            'recentOrders' => Order::latest()->limit(8)->get(),
            'ordersChartData' => $ordersChartData,
            'ordersChartTotal' => $ordersChartData->sum('total'),
            'availableYears' => $availableYears,
            'selectedYear' => $selectedYear,
            'selectedMonth' => $selectedMonth,
            'monthNames' => $monthNames,
            'lowStockProducts' => Product::with('category')
                ->where('is_active', true)
                ->whereColumn('stock', '<=', 'low_stock_threshold')
                ->orderBy('stock')
                ->limit(8)
                ->get(),
        ]);
    }

    private function orderChartPeriodExpression(bool $daily): string
    {
        return match (DB::connection()->getDriverName()) {
            'sqlite' => $daily
                ? "CAST(strftime('%d', created_at) AS INTEGER)"
                : "CAST(strftime('%m', created_at) AS INTEGER)",
            'pgsql' => $daily ? 'EXTRACT(DAY FROM created_at)' : 'EXTRACT(MONTH FROM created_at)',
            default => $daily ? 'DAY(created_at)' : 'MONTH(created_at)',
        };
    }

    public function orders(): View
    {
        return $this->listing(
            'Pesanan',
            'Daftar pesanan toko.',
            Order::withCount('items')->with('payments')->latest()->paginate(15),
            [
                'Nomor' => 'order_number',
                'Pelanggan' => 'customer_name',
                'Item' => 'items_count',
                'Pembayaran' => 'payments.0.method',
                'Status' => 'status',
                'Total' => 'total_amount',
                'Tanggal' => 'created_at',
            ]
        );
    }

    public function payments(): View
    {
        return $this->listing(
            'Pembayaran',
            'Daftar transaksi pembayaran.',
            Payment::with('order')->latest()->paginate(15),
            [
                'Pesanan' => 'order.order_number',
                'Metode' => 'method',
                'Jumlah' => 'amount',
                'Status' => 'status',
                'Dibayar' => 'paid_at',
            ]
        );
    }

    public function products(): View
    {
        return view('admin.products.index', [
            'products' => Product::with('category')->latest()->paginate(15),
        ]);
    }

    public function pages(): View
    {
        return $this->listing(
            'Halaman Statis',
            'Konten Tentang, Kebijakan Privasi, dan halaman informatif lainnya.',
            StaticPage::latest()->paginate(15),
            [
                'Judul' => 'title',
                'Slug' => 'slug',
                'Status' => 'is_published',
                'Diperbarui' => 'updated_at',
            ]
        );
    }

    public function auditLogs(): View
    {
        return $this->listing(
            'Aktivitas Sistem',
            'Riwayat aktivitas admin yang tersimpan di audit log.',
            AuditLog::with('user')->latest()->paginate(15),
            [
                'Aksi' => 'action',
                'Deskripsi' => 'description',
                'Admin' => 'user.name',
                'IP' => 'ip_address',
                'Waktu' => 'created_at',
            ]
        );
    }

    public function admins(): View
    {
        return $this->listing(
            'Admin',
            'Akun yang memiliki akses admin.',
            User::where('is_superadmin', true)->latest()->paginate(15),
            [
                'Nama' => 'name',
                'Email' => 'email',
                'Dibuat' => 'created_at',
            ]
        );
    }

    public function profile(): View
    {
        return view('admin.profile');
    }

    public function password(): View
    {
        return view('admin.password');
    }

    private function listing(
        string $title,
        string $description,
        LengthAwarePaginator $items,
        array $columns
    ): View {
        return view('admin.module', compact('title', 'description', 'items', 'columns'));
    }
}
