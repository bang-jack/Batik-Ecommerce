{{-- resources/views/customer/orders/_payment.blade.php --}}
@php
  $paid   = $order->payments->firstWhere('status', 'paid');
  $active = $order->payments->first(fn ($p) => $p->isActive());
  $last   = $order->payments->sortByDesc('id')->first();
@endphp

<section class="mt-6 border-t border-ruang-border pt-6" x-data>
  <h2 class="text-lg font-black mb-3">Pembayaran</h2>

  @if(session('success'))<p class="mb-3 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('success') }}</p>@endif
  @if($errors->has('payment'))<p class="mb-3 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first('payment') }}</p>@endif

  @if($paid)
    <p class="rounded-xl bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-800">
      ✓ Lunas{{ $paid->paid_at ? ' · '.$paid->paid_at->format('d M Y H:i') : '' }}
    </p>

  @elseif($active)
    <div class="rounded-xl border border-ruang-border bg-ruang-bg p-4 text-sm">
      <p class="font-bold">Selesaikan pembayaran {{ $active->method === 'va' ? 'Virtual Account '.$active->channel_code : 'QRIS' }}</p>
      @if($active->expired_at)
        <p class="mt-1 text-xs text-ruang-muted">Bayar sebelum {{ $active->expired_at->format('d M Y H:i') }}</p>
      @endif

      @if($active->method === 'va' && $active->va_number)
        <div class="mt-3 flex items-center justify-between gap-3 rounded-lg bg-white px-4 py-3">
          <span class="text-lg font-black tracking-wider">{{ $active->va_number }}</span>
          <button type="button" class="text-xs font-bold text-ruang-accent"
                  @click="navigator.clipboard.writeText('{{ $active->va_number }}'); $el.textContent = 'Tersalin'">Salin</button>
        </div>
      @elseif($active->method === 'qris' && $active->qr_string)
        <div class="mt-3 flex justify-center rounded-lg bg-white p-4">{!! $active->qrSvg() !!}</div>
      @endif

      @if($active->payment_url)
        <a href="{{ $active->payment_url }}" target="_blank" rel="noopener"
           class="mt-3 inline-block text-xs font-bold text-ruang-accent underline">Buka halaman pembayaran</a>
      @endif
    </div>

    <form method="POST" action="{{ route('customer.orders.payments.refresh', [$order, $active]) }}" class="mt-3">
      @csrf
      <button class="rounded-xl border border-ruang-border px-4 py-2.5 text-xs font-bold hover:border-ruang-accent">Saya sudah bayar, cek status</button>
    </form>

  @elseif($order->status === 'pending')
    @if($last && in_array($last->status, ['expired', 'failed'], true))
      <p class="mb-3 text-sm text-amber-800">Pembayaran sebelumnya {{ $last->status === 'expired' ? 'telah kedaluwarsa' : 'gagal dibuat' }}. Silakan buat pembayaran baru.</p>
    @endif
    <p class="mb-3 text-xs text-ruang-muted">Batas pembayaran pesanan: {{ $order->paymentDeadline()->format('d M Y H:i') }}</p>

    <form method="POST" action="{{ route('customer.orders.payments.store', $order) }}" class="space-y-3">
      @csrf
      <select name="method" required class="w-full rounded-lg border border-ruang-border px-3 py-3 text-sm">
        <option value="">Pilih metode pembayaran</option>
        @foreach($methods as $m)
          <option value="{{ $m['payment_type'] }}:{{ $m['bank_code'] }}">{{ $m['display_name'] }} ({{ strtoupper($m['payment_type']) }})</option>
        @endforeach
      </select>
      <button class="rounded-xl bg-ruang-dark px-5 py-3 text-sm font-bold text-white">Bayar sekarang</button>
    </form>

  @else
    <p class="text-sm text-ruang-muted">Tidak ada pembayaran untuk pesanan ini.</p>
  @endif
</section>
