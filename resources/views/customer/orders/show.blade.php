@extends('layouts.app')

@section('title', 'Detail Pesanan — RUANG.')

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
    $badge = $statusMap[$order->status] ?? ['label' => ucfirst($order->status), 'class' => 'bg-ruang-surface text-ruang-dark border-ruang-border'];
  @endphp

  <div class="min-h-screen bg-ruang-bg">
    @include('store.partials.subpage-header')

    <main class="px-4 py-8 sm:px-6 sm:py-10">
      <div class="max-w-3xl mx-auto">
        <a href="{{ route('customer.orders.index') }}" class="text-sm font-bold text-ruang-accent hover:underline">&larr; Riwayat Pesanan</a>
        <div class="bg-white border border-ruang-border rounded-2xl p-6 sm:p-8 mt-4 shadow-xs">
          <div class="flex flex-wrap justify-between gap-3 border-b border-ruang-border pb-5">
            <div><p class="text-xs text-ruang-muted">Nomor pesanan</p><h1 class="text-2xl font-black">{{ $order->order_number }}</h1></div>
            <span class="h-fit rounded-full border px-3 py-1 text-xs font-bold {{ $badge['class'] }}">{{ $badge['label'] }}</span>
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

        @if(session('success'))<p class="mt-4 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('success') }}</p>@endif
        @if($errors->any())<p class="mt-4 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</p>@endif

        <div class="mt-2 flex justify-between text-sm text-ruang-muted">
        <span>Ongkir ({{ $order->shipping_courier }} {{ $order->shipping_service }})</span>
        <span>Rp {{ number_format((float) $order->shipping_cost, 0, ',', '.') }}</span>
        </div>

        @if($order->status === 'pending')
        <form method="POST" action="{{ route('customer.orders.cancel', $order) }}" onsubmit="return confirm('Batalkan pesanan ini?')" class="mt-6">
            @csrf
            <button class="rounded-xl border border-red-200 px-5 py-3 text-sm font-bold text-red-700 transition hover:bg-red-50">Batalkan Pesanan</button>
        </form>
        @endif
        @foreach($order->payments as $payment)<p class="text-xs text-ruang-muted mt-2">Pembayaran: {{ $payment->method }} &middot; {{ ucfirst($payment->status) }}</p>@endforeach
        @include('customer.orders._payment')

        @if(in_array($order->status, ['shipped', 'delivered', 'completed', 'done'], true))
          <section class="mt-6 border-t border-ruang-border pt-6">
            <h2 class="text-lg font-black mb-1">Beri feedback pesanan ini</h2>
            <p class="text-sm text-ruang-muted mb-4">Pilih jenis feedback dan produk yang ingin dinilai.</p>
            <form method="POST" action="{{ route('customer.testimonials.store') }}">
              @csrf
              <input type="hidden" name="order_id" value="{{ $order->id }}" />
              <div class="grid sm:grid-cols-2 gap-4 mb-4">
                <label class="text-xs font-bold">Jenis feedback
                  <select name="category" class="mt-1 w-full rounded-lg border border-ruang-border px-3 py-3 font-normal">
                    <option value="" disabled>Pilih jenis feedback</option>
                    <option value="produk">Produk</option>
                    <option value="pengiriman">Pengiriman</option>
                    <option value="umum">Umum</option>
                  </select>
                </label>
                <label class="text-xs font-bold">Produk
                  <select name="product_id" class="mt-1 w-full rounded-lg border border-ruang-border px-3 py-3 font-normal">
                    <option value="">Feedback pesanan secara umum</option>
                    @foreach($order->items as $item)
                      @if($item->product_id)<option value="{{ $item->product_id }}">{{ $item->product_name }}</option>@endif
                    @endforeach
                  </select>
                </label>
              </div>
              <fieldset class="mb-4">
                <legend class="text-xs font-bold mb-2">Rating</legend>
                <div class="flex flex-row-reverse justify-end gap-1 text-3xl order-star-rating">
                  @for($rating = 5; $rating >= 1; $rating--)
                    <input class="sr-only" type="radio" id="order-rating-{{ $rating }}" name="rating" value="{{ $rating }}" @checked($rating === 5) required />
                    <label for="order-rating-{{ $rating }}" title="{{ $rating }} bintang">★</label>
                  @endfor
                </div>
              </fieldset>
              <label class="block text-xs font-bold mb-1" for="order-feedback-message">Pesan feedback</label>
              <textarea id="order-feedback-message" name="message" rows="4" minlength="10" maxlength="2000" required class="w-full rounded-lg border border-ruang-border px-3 py-3 text-sm" placeholder="Bagaimana kualitas produk, kemasan, atau pengalaman pengirimannya?"></textarea>
              <button class="mt-4 rounded-xl bg-ruang-dark px-5 py-3 text-sm font-bold text-white">Kirim Feedback Pesanan</button>
              </form>
            </section>
          @endif
        </div>
      </div>
    </main>
  </div>
@endsection
