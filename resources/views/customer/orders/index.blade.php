@extends('layouts.app')

@section('title', 'Riwayat Pesanan — RUANG.')

@section('content')
  @php
    $statusMap = [
      'pending' => ['label' => 'Menunggu Konfirmasi', 'class' => 'bg-amber-50 text-amber-800 border-amber-200'],
      'processing' => ['label' => 'Sedang Diproses', 'class' => 'bg-blue-50 text-blue-800 border-blue-200'],
      'shipped' => ['label' => 'Dalam Pengiriman', 'class' => 'bg-indigo-50 text-indigo-800 border-indigo-200'],
      'delivered' => ['label' => 'Diterima', 'class' => 'bg-emerald-50 text-emerald-800 border-emerald-200'],
      'completed' => ['label' => 'Selesai', 'class' => 'bg-emerald-50 text-emerald-800 border-emerald-200'],
      'done' => ['label' => 'Selesai', 'class' => 'bg-emerald-50 text-emerald-800 border-emerald-200'],
      'cancelled' => ['label' => 'Dibatalkan', 'class' => 'bg-red-50 text-red-700 border-red-200'],
    ];
  @endphp

  <div class="min-h-screen bg-ruang-bg">
    @include('store.partials.subpage-header')

    <main class="px-4 py-8 sm:px-6 sm:py-10">
      <div class="max-w-5xl mx-auto">
        <div class="flex flex-wrap items-end justify-between gap-3 mb-7">
          <div>
            <a href="{{ route('customer.profile') }}" class="text-sm font-bold text-ruang-accent hover:underline">&larr; Profil saya</a>
            <h1 class="text-3xl font-black tracking-tight mt-2">Riwayat Pesanan</h1>
          </div>
          <a href="{{ route('index') }}#katalog-produk" class="rounded-xl bg-ruang-dark px-4 py-2.5 text-xs font-bold text-white transition hover:bg-ruang-accent">
            Belanja lagi &rarr;
          </a>
        </div>

        <div class="space-y-4">
          @forelse($orders as $order)
            @php($badge = $statusMap[$order->status] ?? ['label' => ucfirst($order->status), 'class' => 'bg-ruang-surface text-ruang-dark border-ruang-border'])
            <a href="{{ route('customer.orders.show', $order) }}" class="block bg-white border border-ruang-border rounded-2xl p-5 sm:p-6 transition hover:border-ruang-accent hover:shadow-sm">
              <div class="flex flex-wrap justify-between gap-3">
                <div>
                  <p class="font-black text-base">{{ $order->order_number }}</p>
                  <p class="text-xs text-ruang-muted mt-1">{{ $order->placed_at?->format('d M Y H:i') ?? $order->created_at->format('d M Y H:i') }} &middot; {{ $order->items_count }} item</p>
                </div>
                <div class="text-right">
                  <span class="inline-block rounded-full border px-3 py-1 text-xs font-bold {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                  <p class="font-black mt-2 text-base">Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</p>
                </div>
              </div>
              @if($order->tracking_number)<p class="text-sm mt-4 text-ruang-muted">Nomor resi: <strong class="text-ruang-dark">{{ $order->tracking_number }}</strong></p>@endif
            </a>
          @empty
            <div class="bg-white rounded-2xl border border-ruang-border p-10 text-center space-y-3">
              <p class="text-base font-bold text-ruang-dark">Belum ada pesanan yang tercatat.</p>
              <p class="text-xs text-ruang-muted">Mulai jelajahi koleksi batik RUANG. untuk pesanan pertamamu.</p>
              <a href="{{ route('index') }}#katalog-produk" class="inline-block rounded-xl bg-ruang-accent px-5 py-2.5 text-xs font-bold text-white hover:bg-ruang-accentHover transition">Lihat Produk &rarr;</a>
            </div>
          @endforelse
        </div>
        <div class="mt-5">{{ $orders->links() }}</div>
      </div>
    </main>
  </div>
@endsection
