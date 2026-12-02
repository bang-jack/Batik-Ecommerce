@extends('layouts.admin')

@section('page-title', 'Pelanggan')

@section('content')
  <div class="title-wrapper pt-30 mb-20"><h2>Pelanggan</h2><p class="text-muted mb-0">Daftar akun pelanggan dan ringkasan belanjanya.</p></div>
  <div class="card-style mb-30">
    <div class="table-responsive"><table class="table align-middle">
      <thead><tr><th>Nama</th><th>Email</th><th>Telepon</th><th>Pesanan</th><th>Total Belanja</th><th></th></tr></thead>
      <tbody>
        @forelse($customers as $customer)
          <tr>
            <td>{{ trim($customer->first_name.' '.$customer->last_name) }}</td><td>{{ $customer->email }}</td><td>{{ $customer->phone_number ?: '-' }}</td>
            <td>{{ $customer->orders_count }}</td><td>Rp {{ number_format((float) ($customer->orders_sum_total_amount ?? 0), 0, ',', '.') }}</td>
            <td><a href="{{ route('admin.customers.show', $customer) }}" class="main-btn light-btn btn-hover btn-sm">Riwayat</a></td>
          </tr>
        @empty<tr><td colspan="6" class="text-center text-muted py-4">Belum ada pelanggan.</td></tr>@endforelse
      </tbody>
    </table></div>
    {{ $customers->links('pagination::bootstrap-5') }}
  </div>
@endsection
