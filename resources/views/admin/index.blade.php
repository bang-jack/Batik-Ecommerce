@extends('layouts.admin')

@section('page-title', 'Ringkasan')

@section('content')
  @php
    $stockChartData = $lowStockProducts->map(fn ($product) => [
        'name' => $product->name,
        'stock' => (int) $product->stock,
        'threshold' => (int) $product->low_stock_threshold,
    ])->values();
    $recentTotalAmount = $recentOrders->sum(fn ($order) => (float) $order->total_amount);
  @endphp

  <style>
    .admin-dashboard {
      padding-top: 24px;
    }

    /* Header & Breadcrumb */
    .admin-dashboard .dashboard-heading {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
      margin-bottom: 28px;
    }

    .admin-dashboard .dashboard-heading h2 {
      margin: 0;
      color: #1a2142;
      font-size: 26px;
      font-weight: 700;
      letter-spacing: -0.3px;
    }

    .admin-dashboard .dashboard-breadcrumb {
      color: #5d657b;
      font-size: 14px;
      white-space: nowrap;
    }

    .admin-dashboard .dashboard-breadcrumb span.sep {
      padding: 0 6px;
      color: #8a93a8;
    }

    .admin-dashboard .dashboard-breadcrumb span.active {
      color: #365cf5;
      font-weight: 500;
    }

    /* Stat Cards (4 Kolom ala PlainAdmin) */
    .admin-dashboard .dashboard-stat-card {
      display: flex;
      align-items: center;
      padding: 24px 22px;
      border: 1px solid #efefef;
      border-radius: 10px;
      background: #fff;
      box-shadow: 0 10px 30px rgba(26, 33, 66, 0.03);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .admin-dashboard .dashboard-stat-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 14px 32px rgba(54, 92, 245, 0.08);
    }

    .admin-dashboard .dashboard-stat-icon {
      display: flex;
      flex: 0 0 46px;
      align-items: center;
      justify-content: center;
      width: 46px;
      height: 46px;
      margin-right: 16px;
      border-radius: 10px;
      font-size: 20px;
    }

    .admin-dashboard .dashboard-stat-icon.purple {
      color: #9b51e0;
      background: rgba(155, 81, 224, 0.12);
    }

    .admin-dashboard .dashboard-stat-icon.green {
      color: #219653;
      background: rgba(33, 150, 83, 0.12);
    }

    .admin-dashboard .dashboard-stat-icon.blue {
      color: #365cf5;
      background: rgba(54, 92, 245, 0.12);
    }

    .admin-dashboard .dashboard-stat-icon.orange {
      color: #f2994a;
      background: rgba(242, 153, 74, 0.12);
    }

    .admin-dashboard .dashboard-stat-content {
      min-width: 0;
    }

    .admin-dashboard .dashboard-stat-content h6 {
      margin-bottom: 6px;
      color: #262d3f;
      font-size: 14px;
      font-weight: 600;
    }

    .admin-dashboard .dashboard-stat-content h3 {
      margin-bottom: 6px;
      color: #1a2142;
      font-size: 24px;
      font-weight: 700;
      line-height: 1.2;
    }

    .admin-dashboard .dashboard-stat-meta {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      font-size: 12.5px;
      text-decoration: none;
    }

    .admin-dashboard .dashboard-stat-meta.up {
      color: #219653;
    }

    .admin-dashboard .dashboard-stat-meta.down {
      color: #eb5757;
    }

    .admin-dashboard .dashboard-stat-meta span {
      color: #8a93a8;
    }

    .admin-dashboard .dashboard-stat-meta:hover span {
      color: #365cf5;
    }

    /* Panel Utama */
    .admin-dashboard .dashboard-panel {
      height: calc(100% - 30px);
      padding: 26px 28px;
      border: 1px solid #efefef;
      border-radius: 10px;
      background: #fff;
      box-shadow: 0 10px 30px rgba(26, 33, 66, 0.03);
    }

    .admin-dashboard .dashboard-panel-heading {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 12px;
      margin-bottom: 22px;
    }

    .admin-dashboard .dashboard-panel-title h6 {
      margin: 0;
      color: #262d3f;
      font-size: 16px;
      font-weight: 600;
    }

    .admin-dashboard .dashboard-panel-title h3 {
      margin: 6px 0 0;
      color: #1a2142;
      font-size: 26px;
      font-weight: 700;
    }

    /* Pill / Select Filter ala PlainAdmin */
    .admin-dashboard .panel-filter-link {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 7px 14px;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      background: #fff;
      color: #5d657b;
      font-size: 13px;
      font-weight: 500;
      text-decoration: none;
      white-space: nowrap;
      transition: all 0.2s ease;
    }

    .admin-dashboard .panel-filter-link:hover {
      border-color: #365cf5;
      color: #365cf5;
    }

    .admin-dashboard .dashboard-chart-filters {
      display: flex;
      align-items: flex-end;
      gap: 8px;
    }

    .admin-dashboard .dashboard-chart-filters label {
      display: grid;
      gap: 4px;
      margin: 0;
      color: #8a93a8;
      font-size: 11px;
    }

    .admin-dashboard .dashboard-chart-filters select {
      min-width: 90px;
      padding: 7px 10px;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      background: #fff;
      color: #5d657b;
      font-size: 13px;
    }

    .admin-dashboard .dashboard-chart-filters button {
      padding: 7px 12px;
      border: 1px solid #365cf5;
      border-radius: 8px;
      background: #365cf5;
      color: #fff;
      font-size: 13px;
      white-space: nowrap;
    }

    .admin-dashboard .dashboard-chart {
      position: relative;
      height: 290px;
    }

    /* Tabel */
    .admin-dashboard .table {
      margin-bottom: 0;
      vertical-align: middle;
    }

    .admin-dashboard .table thead th {
      padding: 12px 10px;
      border-bottom: 1px solid #eef0f5;
      color: #8a93a8;
      font-size: 12px;
      font-weight: 600;
      white-space: nowrap;
    }

    .admin-dashboard .table tbody td {
      padding: 14px 10px;
      border-bottom: 1px solid #f1f3f7;
      color: #262d3f;
      font-size: 13.5px;
    }

    .admin-dashboard .table tbody tr:last-child td {
      border-bottom: 0;
    }

    @media (max-width: 767px) {
      .admin-dashboard .dashboard-heading {
        align-items: flex-start;
        flex-direction: column;
      }

      .admin-dashboard .dashboard-panel {
        padding: 20px 16px;
      }

      .admin-dashboard .dashboard-panel-heading {
        flex-wrap: wrap;
      }

      .admin-dashboard .dashboard-chart-filters {
        width: 100%;
        flex-wrap: wrap;
      }
    }
  </style>

  <div class="admin-dashboard">
    {{-- Header --}}
    <div class="dashboard-heading">
      <h2>Ringkasan Toko</h2>
      <div class="dashboard-breadcrumb">
        Dashboard <span class="sep">/</span> <span class="active">Ringkasan</span>
      </div>
    </div>

    {{-- 4 Kartu Statistik --}}
    <div class="row">
      <div class="col-xl-3 col-lg-6 col-sm-6">
        <div class="dashboard-stat-card mb-30">
          <div class="dashboard-stat-icon purple"><i class="lni lni-cart-full"></i></div>
          <div class="dashboard-stat-content">
            <h6>Pesanan Baru</h6>
            <h3>{{ number_format($newOrdersCount) }}</h3>
            <a href="{{ route('admin.orders.index') }}" class="dashboard-stat-meta up">
              <i class="lni lni-arrow-up"></i> <span>Lihat pesanan</span>
            </a>
          </div>
        </div>
      </div>

      <div class="col-xl-3 col-lg-6 col-sm-6">
        <div class="dashboard-stat-card mb-30">
          <div class="dashboard-stat-icon green"><i class="lni lni-dollar"></i></div>
          <div class="dashboard-stat-content">
            <h6>Nilai Terbaru</h6>
            <h3>Rp {{ number_format($recentTotalAmount, 0, ',', '.') }}</h3>
            <a href="{{ route('admin.orders.index') }}" class="dashboard-stat-meta up">
              <i class="lni lni-arrow-up"></i> <span>Pesanan terbaru</span>
            </a>
          </div>
        </div>
      </div>

      <div class="col-xl-3 col-lg-6 col-sm-6">
        <div class="dashboard-stat-card mb-30">
          <div class="dashboard-stat-icon blue"><i class="lni lni-credit-cards"></i></div>
          <div class="dashboard-stat-content">
            <h6>Menunggu Bayar</h6>
            <h3>{{ number_format($pendingPaymentsCount) }}</h3>
            <a href="{{ route('admin.payments.index') }}" class="dashboard-stat-meta down">
              <i class="lni lni-arrow-down"></i> <span>Lihat pembayaran</span>
            </a>
          </div>
        </div>
      </div>

      <div class="col-xl-3 col-lg-6 col-sm-6">
        <div class="dashboard-stat-card mb-30">
          <div class="dashboard-stat-icon orange"><i class="lni lni-warning"></i></div>
          <div class="dashboard-stat-content">
            <h6>Stok Rendah</h6>
            <h3>{{ number_format($lowStockCount) }}</h3>
            <a href="{{ route('admin.products.index') }}" class="dashboard-stat-meta down">
              <i class="lni lni-arrow-down"></i> <span>Periksa stok</span>
            </a>
          </div>
        </div>
      </div>
    </div>

    {{-- Baris Grafik (Kiri Line Chart, Kanan Bar Chart) --}}
    <div class="row">
      <div class="col-lg-7">
        <div class="dashboard-panel mb-30">
          <div class="dashboard-panel-heading">
            <div class="dashboard-panel-title">
              <h6>Nilai Pesanan</h6>
              <h3>Rp {{ number_format($ordersChartTotal, 0, ',', '.') }}</h3>
              <small>{{ $selectedMonth ? $monthNames[$selectedMonth] : 'Ringkasan tahunan' }} {{ $selectedYear }}</small>
            </div>
            <form method="GET" action="{{ route('admin.dashboard') }}" class="dashboard-chart-filters">
              <label>
                Tahun
                <select name="year">
                  @foreach($availableYears as $year)
                    <option value="{{ $year }}" @selected($year === $selectedYear)>{{ $year }}</option>
                  @endforeach
                </select>
              </label>
              <label>
                Bulan
                <select name="month">
                  <option value="">Semua</option>
                  @foreach($monthNames as $monthNumber => $monthName)
                    <option value="{{ $monthNumber }}" @selected($monthNumber === $selectedMonth)>{{ $monthName }}</option>
                  @endforeach
                </select>
              </label>
              <button type="submit">Terapkan</button>
            </form>
          </div>
          <div class="dashboard-chart">
            <canvas id="dashboard-orders-chart" aria-label="Grafik nilai pesanan per periode"></canvas>
          </div>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="dashboard-panel mb-30">
          <div class="dashboard-panel-heading">
            <div class="dashboard-panel-title">
              <h6>Stok Produk Rendah</h6>
            </div>
            <a href="{{ route('admin.products.index') }}" class="panel-filter-link">
              Semua produk <i class="lni lni-chevron-down"></i>
            </a>
          </div>
          <div class="dashboard-chart">
            <canvas id="dashboard-stock-chart" aria-label="Grafik stok produk rendah"></canvas>
          </div>
        </div>
      </div>
    </div>

    {{-- Baris Tabel --}}
    <div class="row">
      <div class="col-lg-7">
        <div class="dashboard-panel mb-30">
          <div class="dashboard-panel-heading">
            <div class="dashboard-panel-title">
              <h6>Pesanan Terbaru</h6>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="panel-filter-link">Semua pesanan</a>
          </div>
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>Nomor</th>
                  <th>Pelanggan</th>
                  <th>Total</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                @forelse($recentOrders as $order)
                  <tr>
                    <td><strong>{{ $order->order_number }}</strong></td>
                    <td>{{ $order->customer_name ?: 'Pelanggan' }}</td>
                    <td>Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</td>
                    <td>
                      <span class="status-btn {{ $order->status === 'pending' ? 'warning-btn' : 'primary-btn' }}">
                        {{ ucfirst($order->status) }}
                      </span>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="4" class="text-center text-muted py-4">Belum ada pesanan.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="dashboard-panel mb-30">
          <div class="dashboard-panel-heading">
            <div class="dashboard-panel-title">
              <h6>Perlu Restok</h6>
            </div>
            <a href="{{ route('admin.products.index') }}" class="panel-filter-link">Semua produk</a>
          </div>
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>Produk</th>
                  <th>Stok</th>
                  <th>Batas rendah</th>
                </tr>
              </thead>
              <tbody>
                @forelse($lowStockProducts as $product)
                  <tr>
                    <td>{{ $product->name }}</td>
                    <td><strong>{{ $product->stock }}</strong></td>
                    <td>{{ $product->low_stock_threshold }}</td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="3" class="text-center text-muted py-4">Tidak ada stok rendah.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('assets/js/Chart.min.js') }}"></script>
  <script>
    (() => {
      const ordersCanvas = document.getElementById('dashboard-orders-chart');
      const stockCanvas = document.getElementById('dashboard-stock-chart');
      const orders = @json($ordersChartData);
      const lowStockProducts = @json($stockChartData);

      // Line Chart bergaya PlainAdmin (garis biru halus tanpa titik/area fill)
      if (ordersCanvas) {
        new Chart(ordersCanvas, {
          type: 'line',
          data: {
            labels: orders.map((order) => order.label),
            datasets: [{
              data: orders.map((order) => order.total),
              borderColor: '#365cf5',
              backgroundColor: 'transparent',
              borderWidth: 3.5,
              pointRadius: 0,
              pointHoverRadius: 5,
              pointHoverBackgroundColor: '#365cf5',
              fill: false,
              tension: 0.42,
            }],
          },
          options: {
            maintainAspectRatio: false,
            plugins: {
              legend: { display: false },
            },
            scales: {
              x: {
                grid: { display: false },
                border: { display: false },
                ticks: { color: '#8a93a8', font: { size: 11 } },
              },
              y: {
                beginAtZero: true,
                grid: { color: '#f3f5f9' },
                border: { display: false },
                ticks: { color: '#8a93a8', font: { size: 11 } },
              },
            },
          },
        });
      }

      // Bar Chart bergaya PlainAdmin (batang biru ramping membulat)
      if (stockCanvas) {
        new Chart(stockCanvas, {
          type: 'bar',
          data: {
            labels: lowStockProducts.map((product) => product.name),
            datasets: [
              {
                label: 'Stok saat ini',
                data: lowStockProducts.map((product) => product.stock),
                backgroundColor: '#365cf5',
                borderRadius: 6,
                barThickness: 8,
              },
              {
                label: 'Batas stok rendah',
                data: lowStockProducts.map((product) => product.threshold),
                backgroundColor: 'rgba(54, 92, 245, 0.2)',
                borderRadius: 6,
                barThickness: 8,
              },
            ],
          },
          options: {
            maintainAspectRatio: false,
            plugins: {
              legend: {
                position: 'bottom',
                labels: { boxWidth: 10, usePointStyle: true, color: '#5d657b', font: { size: 12 } },
              },
            },
            scales: {
              x: {
                grid: { display: false },
                border: { display: false },
                ticks: { color: '#8a93a8', font: { size: 11 } },
              },
              y: {
                beginAtZero: true,
                grid: { color: '#f3f5f9' },
                border: { display: false },
                ticks: { precision: 0, color: '#8a93a8', font: { size: 11 } },
              },
            },
          },
        });
      }
    })();
  </script>
@endsection