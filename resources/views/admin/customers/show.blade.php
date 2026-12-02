@extends('layouts.admin')

@section('page-title', 'Riwayat Pelanggan')

@section('content')
  <div class="title-wrapper pt-30 mb-20">
    <a href="{{ route('admin.customers.index') }}" class="text-muted">&larr; Kembali ke pelanggan</a>
    <h2 class="mt-2">{{ trim($customer->first_name.' '.$customer->last_name) }}</h2>
    <p class="text-muted mb-0">{{ $customer->email }} &middot; {{ $customer->phone_number ?: 'Nomor telepon belum diisi' }}</p>
    <p class="text-muted mb-0">{{ $customer->address ?: 'Alamat belum diisi' }}</p>
  </div>
  <div class="card-style mb-30">
    <h6 class="mb-3">Riwayat Belanja</h6>
    <div class="table-responsive"><table class="table align-middle">
      <thead><tr><th>Pesanan</th><th>Tanggal</th><th>Item</th><th>Status</th><th>Resi</th><th>Total</th></tr></thead>
      <tbody>
        @forelse($orders as $order)
          <tr><td>{{ $order->order_number }}</td><td>{{ $order->created_at->format('d M Y') }}</td><td>{{ $order->items_count }}</td><td>{{ ucfirst($order->status) }}</td><td>{{ $order->tracking_number ?: '-' }}</td><td>Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</td></tr>
        @empty<tr><td colspan="6" class="text-center text-muted py-4">Pelanggan ini belum memiliki pesanan yang terhubung.</td></tr>@endforelse
      </tbody>
    </table></div>
    {{ $orders->links('pagination::bootstrap-5') }}
  </div>
@endsection
