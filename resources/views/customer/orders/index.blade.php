@extends('layouts.app')

@section('title', 'Riwayat Pesanan — RUANG.')

@section('content')
  <main class="min-h-screen bg-ruang-bg px-5 py-10">
    <div class="max-w-5xl mx-auto">
      <a href="{{ route('customer.profile') }}" class="text-sm font-bold text-ruang-accent">&larr; Profil</a>
      <h1 class="text-3xl font-black mt-4 mb-7">Riwayat Pesanan</h1>
      <div class="space-y-4">
        @forelse($orders as $order)
          <a href="{{ route('customer.orders.show', $order) }}" class="block bg-white border border-ruang-border rounded-2xl p-5 sm:p-6 hover:border-ruang-accent">
            <div class="flex flex-wrap justify-between gap-3">
              <div><p class="font-black">{{ $order->order_number }}</p><p class="text-xs text-ruang-muted mt-1">{{ $order->placed_at?->format('d M Y H:i') ?? $order->created_at->format('d M Y H:i') }} &middot; {{ $order->items_count }} item</p></div>
              <div class="text-right"><span class="inline-block rounded-full bg-ruang-surface px-3 py-1 text-xs font-bold">{{ ucfirst($order->status) }}</span><p class="font-black mt-2">Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</p></div>
            </div>
            @if($order->tracking_number)<p class="text-sm mt-4">Nomor resi: <strong>{{ $order->tracking_number }}</strong></p>@endif
          </a>
        @empty<div class="bg-white rounded-2xl border border-ruang-border p-8 text-center text-ruang-muted">Belum ada pesanan yang tercatat.</div>@endforelse
      </div>
      <div class="mt-5">{{ $orders->links() }}</div>
    </div>
  </main>
@endsection
