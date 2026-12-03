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

class AdminController extends Controller
{
    public function dashboard(): View
    {
        return view('admin.index', [
            'newOrdersCount' => Order::where('status', 'pending')->count(),
            'lowStockCount' => Product::where('is_active', true)
                ->whereColumn('stock', '<=', 'low_stock_threshold')
                ->count(),
            'pendingPaymentsCount' => Payment::where('status', 'pending')->count(),
            'recentOrders' => Order::latest()->limit(8)->get(),
            'lowStockProducts' => Product::with('category')
                ->where('is_active', true)
                ->whereColumn('stock', '<=', 'low_stock_threshold')
                ->orderBy('stock')
                ->limit(8)
                ->get(),
        ]);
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
