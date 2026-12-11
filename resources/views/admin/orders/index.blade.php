@extends('layouts.admin')

@section('page-title', 'Pesanan')

@section('content')
  <div class="title-wrapper pt-30 mb-20"><h2>Pesanan</h2><p class="text-muted mb-0">Perbarui status pesanan dan nomor resi pengiriman.</p></div>
  @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
  @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
  <div class="card-style mb-30">
    <div class="table-responsive"><table class="table align-middle">

      <thead><tr><th>Nomor</th><th>Pelanggan</th><th>Jumlah</th><th>Total</th><th>Pembayaran</th><th>Status / Pengiriman</th><th>Perbarui</th></tr></thead>
      <tbody>
        @forelse($orders as $order)
          <tr>
            <td><strong>{{ $order->order_number }}</strong><div class="text-muted small">{{ $order->created_at->format('d M Y H:i') }}</div></td>
            <td>{{ $order->customer_name ?? '-' }}<div class="text-muted small">{{ $order->customer_email }}</div></td>
            <td>{{ $order->items_count }} item</td>
            <td>Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</td>
            <td><span class="status-btn {{ $order->is_paid ? 'success-btn' : 'warning-btn' }}">{{ $order->is_paid ? 'Lunas' : 'Belum bayar' }}</span></td>
            <td><span class="status-btn {{ in_array($order->status, ['completed', 'shipped'], true) ? 'success-btn' : 'warning-btn' }}">{{ ucfirst($order->status) }}</span>
              <div class="small mt-1">Resi: {{ $order->tracking_number ?: 'Belum ada' }}</div>
            </td>
            <td style="min-width:260px">
              <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="d-flex flex-column gap-2">
                @csrf @method('PUT')
                <select name="status" class="form-select form-select-sm" required>
                  <option value="" disabled>Pilih status pesanan</option>
                  @foreach(['pending', 'processing', 'shipped', 'completed', 'cancelled'] as $status)
                    <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                  @endforeach
                  <option value="{{ $status }}" @selected($order->status === $status)
                        @disabled(! $order->is_paid && in_array($status, ['processing', 'shipped', 'completed'], true))>
                {{ ucfirst($status) }}
                </option>
                </select>
                <input name="tracking_number" class="form-control form-control-sm" value="{{ $order->tracking_number }}" placeholder="Nomor resi (wajib saat dikirim)">
                <button class="main-btn primary-btn btn-hover btn-sm" type="submit">Simpan</button>
              </form>
            </td>
          </tr>
        @empty<tr><td colspan="7" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>@endforelse
      </tbody>
    </table></div>
    {{ $orders->links('pagination::bootstrap-5') }}
  </div>
@endsection
