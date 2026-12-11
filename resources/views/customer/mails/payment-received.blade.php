{{-- resources/views/emails/payment-received.blade.php --}}
<x-mail::message>
# Pembayaran diterima

Terima kasih {{ $order->customer_name }}! Pembayaran untuk pesanan **{{ $order->order_number }}** sebesar **Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}** sudah kami terima{{ $payment->paid_at ? ' pada '.$payment->paid_at->timezone(config('app.timezone'))->format('d/m/Y H:i') : '' }}.

Pesanan Anda sedang kami siapkan. Nomor resi akan muncul di halaman pesanan setelah dikirim.

<x-mail::button :url="$orderUrl">Lihat Pesanan</x-mail::button>

Terima kasih,<br>
{{ config('app.name') }}
</x-mail::message>
