{{-- resources/views/emails/payment-instruction.blade.php --}}
<x-mail::message>
# Selesaikan pembayaran Anda

Halo {{ $order->customer_name }}, pesanan **{{ $order->order_number }}** sudah kami terima dan menunggu pembayaran.

<x-mail::panel>
Total: **Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}**

@if($payment->method === 'va')
Bank: **{{ $payment->channel_code }}** (Virtual Account)<br>
Nomor VA: **{{ $payment->va_number ?: 'lihat di halaman pesanan' }}**
@else
Metode: **QRIS**<br>
Kode QR tersedia di halaman pesanan.
@endif

@if($payment->expired_at)
Bayar sebelum: **{{ $payment->expired_at->timezone(config('app.timezone'))->format('d/m/Y H:i') }}**
@endif
</x-mail::panel>

<x-mail::button :url="$payment->payment_url ?: $orderUrl">
{{ $payment->payment_url ? 'Buka Halaman Pembayaran' : 'Lihat Pesanan' }}
</x-mail::button>

@if($payment->method === 'qris')
Kode QRIS hanya berlaku 5 menit. Jika kedaluwarsa, buat kode baru dari halaman pesanan:
[{{ $orderUrl }}]({{ $orderUrl }})
@endif

Pesanan yang belum dibayar sampai batas waktu akan dibatalkan otomatis.

Terima kasih,<br>
{{ config('app.name') }}
</x-mail::message>
