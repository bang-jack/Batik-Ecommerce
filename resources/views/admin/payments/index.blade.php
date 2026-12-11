@extends('layouts.admin')

@section('page-title', 'Pembayaran')

@section('content')
  @php
    // [label, kelas badge]: sesuaikan kelas jika template Anda memakai nama lain
    $statusMap = [
      'pending'   => ['Menunggu', 'warning-btn'],
      'paid'      => ['Lunas', 'success-btn'],
      'expired'   => ['Kedaluwarsa', 'close-btn'],
      'failed'    => ['Gagal', 'close-btn'],
      'cancelled' => ['Dibatalkan', 'close-btn'],
    ];
    $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
  @endphp

  <div class="title-wrapper pt-30 mb-20">
    <h2>Pembayaran</h2>
    <p class="text-muted mb-0">Pantau transaksi pembayaran pelanggan (Virtual Account dan QRIS).</p>
  </div>

  @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
  @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

  @if($summary['needsReview'] > 0)
    <div class="alert alert-warning">
      <strong>{{ $summary['needsReview'] }} pembayaran perlu ditinjau.</strong>
      Pembayaran diterima untuk pesanan yang sudah dibatalkan. Lakukan refund lewat dashboard Komerce atau hubungi pelanggan.
      <a href="{{ route('admin.payments.index', ['review' => 1]) }}" class="alert-link">Lihat daftar</a>
    </div>
  @endif

  <div class="row">
    <div class="col-md-3"><div class="card-style mb-30"><p class="text-muted mb-1">Diterima bulan ini</p><h4>{{ $rp($summary['gross']) }}</h4></div></div>
    <div class="col-md-3"><div class="card-style mb-30"><p class="text-muted mb-1">Biaya gateway bulan ini</p><h4>{{ $rp($summary['fee']) }}</h4></div></div>
    <div class="col-md-3"><div class="card-style mb-30"><p class="text-muted mb-1">Menunggu pembayaran</p><h4>{{ $summary['pending'] }}</h4></div></div>
    <div class="col-md-3"><div class="card-style mb-30"><p class="text-muted mb-1">Perlu ditinjau</p><h4>{{ $summary['needsReview'] }}</h4></div></div>
  </div>

  <div class="card-style mb-30">
    <form method="GET" action="{{ route('admin.payments.index') }}" class="row g-2 mb-3">
      <div class="col-md-5">
        <input name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nomor pesanan, referensi, ID transaksi, atau nama pelanggan">
      </div>
      <div class="col-md-3">
        <select name="status" class="form-select form-select-sm">
          <option value="">Semua status</option>
          @foreach($statusMap as $value => [$label])
            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4 d-flex gap-2">
        <button class="main-btn primary-btn btn-hover btn-sm" type="submit">Filter</button>
        @if(request()->hasAny(['q', 'status', 'review']))
          <a href="{{ route('admin.payments.index') }}" class="main-btn light-btn btn-hover btn-sm">Reset</a>
        @endif
      </div>
    </form>

    <div class="table-responsive"><table class="table align-middle">
      <thead><tr><th>Pesanan / Referensi</th><th>Pelanggan</th><th>Metode</th><th>Jumlah</th><th>Status</th><th>Waktu</th><th>Aksi</th></tr></thead>
      <tbody>
        @forelse($payments as $payment)
          @php
            [$label, $class] = $statusMap[$payment->status] ?? [ucfirst($payment->status), 'warning-btn'];
            $needsReview = $payment->status === 'paid' && $payment->order?->status === 'cancelled';
          @endphp
          <tr>
            <td>
              <strong>{{ $payment->order?->order_number ?? '-' }}</strong>
              <div class="text-muted small">{{ $payment->reference ?: '-' }}</div>
              <div class="text-muted small">{{ $payment->transaction_id }}</div>
            </td>
            <td>{{ $payment->order?->customer_name ?? '-' }}<div class="text-muted small">{{ $payment->order?->customer_email }}</div></td>
            <td>
              {{ $payment->method === 'va' ? 'VA ' . $payment->channel_code : 'QRIS' }}
              @if($payment->va_number)<div class="text-muted small">{{ $payment->va_number }}</div>@endif
            </td>
            <td>
              {{ $rp($payment->amount) }}
              @if($payment->status === 'paid' && $payment->merchant_receives !== null)
                <div class="text-muted small">Diterima {{ $rp($payment->merchant_receives) }} · biaya {{ $rp($payment->fee_amount) }}</div>
              @endif
            </td>
            <td>
              <span class="status-btn {{ $class }}">{{ $label }}</span>
              @if($needsReview)<div class="small text-danger mt-1">Perlu ditinjau: pesanan sudah dibatalkan</div>@endif
            </td>
            <td class="small">
              <div>Dibuat {{ $payment->created_at->format('d M Y H:i') }}</div>
              @if($payment->status === 'pending' && $payment->expired_at)<div class="text-muted">Batas {{ $payment->expired_at->format('d M Y H:i') }}</div>@endif
              @if($payment->paid_at)<div class="text-success">Dibayar {{ $payment->paid_at->format('d M Y H:i') }}</div>@endif
            </td>
            <td>
              @if($payment->status === 'pending' && $payment->transaction_id)
                <form method="POST" action="{{ route('admin.payments.sync', $payment) }}">
                  @csrf
                  <button class="main-btn light-btn btn-hover btn-sm" type="submit">Cek status</button>
                </form>
              @else
                <span class="text-muted">-</span>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pembayaran.</td></tr>
        @endforelse
      </tbody>
    </table></div>
    {{ $payments->links('pagination::bootstrap-5') }}
  </div>
@endsection
