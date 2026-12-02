@extends('layouts.app')

@section('title', 'Detail Pesanan — RUANG.')

@section('content')
  <main class="min-h-screen bg-ruang-bg px-5 py-10">
    <div class="max-w-3xl mx-auto">
      <a href="{{ route('customer.orders.index') }}" class="text-sm font-bold text-ruang-accent">&larr; Riwayat Pesanan</a>
      <div class="bg-white border border-ruang-border rounded-2xl p-6 sm:p-8 mt-5">
        <div class="flex flex-wrap justify-between gap-3 border-b border-ruang-border pb-5">
          <div><p class="text-xs text-ruang-muted">Nomor pesanan</p><h1 class="text-2xl font-black">{{ $order->order_number }}</h1></div>
          <span class="h-fit rounded-full bg-ruang-surface px-3 py-1 text-xs font-bold">{{ ucfirst($order->status) }}</span>
        </div>
        <section class="py-5 border-b border-ruang-border">
          <h2 class="font-black mb-2">Pengiriman</h2>
          <p class="text-sm text-ruang-muted">{{ $order->shipping_address ?: 'Alamat tidak tersedia' }}</p>
          <p class="text-sm mt-2">No. telepon: {{ $order->customer_phone ?: '-' }}</p>
          <p class="text-sm mt-2">Nomor resi: <strong>{{ $order->tracking_number ?: 'Belum tersedia' }}</strong></p>
          @if($order->shipped_at)<p class="text-xs text-ruang-muted mt-1">Dikirim {{ $order->shipped_at->format('d M Y H:i') }}</p>@endif
        </section>
        <section class="py-5 border-b border-ruang-border">
          <h2 class="font-black mb-3">Item Pesanan</h2>
          @foreach($order->items as $item)
            <div class="flex justify-between gap-3 py-2 text-sm"><span>{{ $item->product_name }} &times; {{ $item->quantity }}</span><span>Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</span></div>
          @endforeach
        </section>
        <div class="pt-4 flex justify-between font-black"><span>Total pembayaran</span><span>Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</span></div>
        @foreach($order->payments as $payment)<p class="text-xs text-ruang-muted mt-2">Pembayaran: {{ $payment->method }} &middot; {{ ucfirst($payment->status) }}</p>@endforeach
      </div>
    </div>
  </main>
@endsection
