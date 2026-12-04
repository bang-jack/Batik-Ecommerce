<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pesanan Jejak</title>
</head>
<body>
    <h1>Pesanan Berhasil Dibuat!</h1>

    <p>Halo, {{ $customerName }}!</p>

    <p>
        Terima kasih telah berbelanja di Jejak.
        Pesanan Anda telah berhasil kami terima.
    </p>

    <hr>

    <h2>Informasi Pesanan</h2>

    <p>Nomor Pesanan: {{ $order->order_number }}</p>
    <p>Tanggal: {{ $order->placed_at->format('d F Y, H:i') }}</p>
    <p>Status: {{ $order->status }}</p>

    <hr>

    <h2>Ringkasan Produk</h2>

    @foreach ($items as $item)
        <div>
            <h3>{{ $item->product_name }}</h3>

            <p>SKU: {{ $item->sku }}</p>
            <p>Ukuran: {{ $item->size }}</p>
            <p>Warna: {{ $item->color }}</p>
            <p>Jumlah: {{ $item->quantity }}</p>

            <p>
                Harga:
                Rp{{ number_format((float) $item->unit_price, 0, ',', '.') }}
            </p>

            <p>
                Subtotal:
                Rp{{ number_format((float) $item->subtotal, 0, ',', '.') }}
            </p>
        </div>
        <hr>
    @endforeach

    <h2>Rincian Pembayaran</h2>

    <p>
        Subtotal:
        Rp{{ number_format((float) $order->subtotal, 0, ',', '.') }}
    </p>

    <p>
        Ongkos Kirim:
        Rp{{ number_format((float) $order->shipping_cost, 0, ',', '.') }}
    </p>

    <h3>
        Total:
        Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}
    </h3>

    <p>Metode Pembayaran: {{ $payment?->method ?? '-' }}</p>
    <p>Status Pembayaran: {{ $payment?->status ?? '-' }}</p>

    <hr>

    <h2>Alamat Pengiriman</h2>

    <p>{{ $order->customer_name }}</p>
    <p>{{ $order->customer_phone }}</p>
    <p>{{ $order->shipping_address }}</p>

    <hr>

    <h2>Langkah Selanjutnya</h2>

    @if ($payment && $payment->method === 'COD')
        <p>
            Anda memilih metode Cash on Delivery (COD).
            Silakan siapkan pembayaran ketika pesanan diterima.
        </p>
    @else
        <p>
            Silakan selesaikan pembayaran menggunakan metode
            yang telah Anda pilih. Pesanan akan diproses setelah
            pembayaran berhasil diverifikasi.
        </p>
    @endif

    <p>
        <a href="{{ url('/akun/pesanan/' . $order->id) }}">
            Lihat Detail Pesanan
        </a>
    </p>

    <p>
        Terima kasih telah mendukung produk batik lokal Indonesia.
    </p>

    <p>Salam hangat,<br>Tim Jejak</p>
</body>
</html>
