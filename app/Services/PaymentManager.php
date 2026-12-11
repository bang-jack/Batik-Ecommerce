<?php

namespace App\Services;

use App\Integrations\RajaOngkir\PaymentService;
use App\Mail\PaymentInstructionMail;
use App\Mail\PaymentReceivedMail;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class PaymentManager
{
    /** Status gateway -> status lokal. PENDING tidak mengubah apa pun. */
    private const STATUS_MAP = [
        'PAID' => 'paid', 'EXPIRED' => 'expired', 'FAILED' => 'failed',
        'CANCELED' => 'cancelled', 'CANCELLED' => 'cancelled',
    ];

    public function __construct(private PaymentService $gateway) {}

    /* ------------------------------------------------------------ Metode bayar */

    public function methods(): array
    {
        if ($cached = Cache::get('ro.payment.methods')) return $cached;

        $data = $this->gateway->getMethods()['data'] ?? [];
        if ($data) Cache::put('ro.payment.methods', $data, 3600);

        return $data;
    }

    private function findMethod(string $type, ?string $channel): array
    {
        $method = collect($this->methods())->first(fn ($m) =>
            $m['payment_type'] === $type
            && ($type === 'qris' || strtoupper($m['bank_code'] ?? '') === strtoupper((string) $channel))
        );

        return $method ?? throw $this->fail('Metode pembayaran tidak tersedia.');
    }

    /* ----------------------------------------------------------- Buat payment */

    /** Membuat percobaan bayar baru atau mengembalikan yang masih aktif (idempoten). */
    public function initiate(Order $order, string $type, ?string $channel = null): Payment
    {
        return Cache::lock("order-pay:{$order->id}", 20)->block(5, function () use ($order, $type, $channel) {
            $order = Order::with(['items', 'customer'])->findOrFail($order->id);

            if ($order->status !== 'pending') throw $this->fail('Pesanan ini tidak dapat dibayar.');
            if ($order->payments()->where('status', 'paid')->exists()) throw $this->fail('Pesanan ini sudah dibayar.');

            $active = $order->payments()->where('status', 'pending')
                ->where(fn ($q) => $q->whereNull('expired_at')->orWhere('expired_at', '>', now()))
                ->latest('id')->first();

            if ($active) {
                if ($active->method === $type && strtoupper((string) $active->channel_code) === strtoupper((string) $channel)) {
                    return $active;
                }

                throw $this->fail('Masih ada pembayaran yang aktif. Selesaikan atau tunggu hingga kedaluwarsa untuk memilih metode lain.');
            }

            $method = $this->findMethod($type, $channel);
            $amount = (int) round($order->total_amount);

            if ($amount < $method['min_amount'] || $amount > $method['max_amount']) {
                throw $this->fail(sprintf('Total pesanan di luar batas metode ini (Rp%s – Rp%s).',
                    number_format($method['min_amount'], 0, ',', '.'), number_format($method['max_amount'], 0, ',', '.')));
            }

            // QRIS tetap 5 menit; VA minimal 1 jam dan tidak boleh melewati batas bayar order.
            $remaining = $order->paymentDeadline()->getTimestamp() - now()->getTimestamp();
            $expiry = $type === 'va' ? min((int) config('shop.va_expiry_seconds', 86400), $remaining) : 300;

            if (($type === 'va' && $expiry < 3600) || ($type === 'qris' && $remaining < 300)) {
                throw $this->fail('Batas waktu pembayaran pesanan ini sudah berakhir.');
            }

            $payment = Payment::create([
                'order_id'     => $order->id,
                'reference'    => $order->order_number . '-P' . ($order->payments()->count() + 1),
                'method'       => $type,
                'channel_code' => $type === 'va' ? strtoupper((string) $channel) : null,
                'amount'       => $amount,
                'status'       => 'pending',
            ]);

            try {
                $response = $this->gateway->createTransaction($this->buildPayload($order, $payment, $expiry));
            } catch (RequestException $e) {
                $payment->update(['status' => 'failed', 'gateway_response' => $e->response?->json()]);
                Log::warning('Create payment gagal', ['payment' => $payment->id, 'body' => $e->response?->json()]);
                throw $this->fail('Pembayaran belum dapat dibuat. Silakan coba beberapa saat lagi.');
            } catch (ConnectionException $e) {
                $payment->update(['status' => 'failed']);
                report($e);
                throw $this->fail('Layanan pembayaran sedang tidak dapat dihubungi. Silakan coba lagi.');
            }

            $data = $response['data'] ?? [];

            if (empty($data['payment_id'])) {
                $payment->update(['status' => 'failed', 'gateway_response' => $response]);
                Log::error('Respons create payment tanpa payment_id', ['response' => $response]);
                throw $this->fail('Pembayaran belum dapat dibuat. Silakan coba beberapa saat lagi.');
            }

            $payment->update([
                'transaction_id'   => (string) $data['payment_id'],
                'payment_url'      => $data['payment_url'] ?? null,
                'va_number'        => $data['va_number'] ?? null,
                'qr_string'        => $data['qr_string'] ?? null,
                'expired_at'       => $this->parseTime($data['expired_at'] ?? null) ?? now()->addSeconds($expiry),
                'gateway_response' => $response,
            ]);

            $this->mailTo($payment->load('order.customer'), PaymentInstructionMail::class);

            return $payment;
        });
    }

    private function buildPayload(Order $order, Payment $payment, int $expiry): array
    {
        $items = $order->items->map(fn ($i) => [
            'name'     => Str::limit($i->product_name, 100, ''),
            'quantity' => (int) $i->quantity,
            'price'    => (int) round($i->unit_price),
        ])->values()->all();

        if ($order->shipping_cost > 0) {   // total item = amount
            $items[] = ['name' => 'Ongkos kirim', 'quantity' => 1, 'price' => (int) round($order->shipping_cost)];
        }

        $payload = [
            'order_id'         => $payment->reference,
            'payment_type'     => $payment->method === 'va' ? 'bank_transfer' : 'qris',
            'amount'           => (int) $payment->amount,
            'customer'         => [
                'name'  => $order->customer_name,
                'email' => $order->notificationEmail(),
                'phone' => $order->customer_phone,
            ],
            'items'            => $items,
            'callback_url'     => route('payment.callback'),
            'callback_API_KEY' => config('rajaongkir.callback_api_key'),
        ];

        if ($payment->method === 'va') {
            $payload['channel_code']    = $payment->channel_code;
            $payload['expiry_duration'] = $expiry;
        }

        return $payload;
    }

    /* ------------------------------------------------------- Sinkron status */

    /**
     * Sumber kebenaran = API Get Status, bukan isi callback.
     * $hint (status dari callback ber-signature valid) hanya dipakai bila API status tidak dapat dihubungi.
     */
    public function sync(Payment $payment, ?string $hint = null): Payment
    {
        if ($payment->status !== 'pending') return $payment;

        $remote = null;

        // Batas gateway: 1 request / 3 detik / payment_id.
        if ($payment->transaction_id && Cache::add("pay-sync:{$payment->id}", 1, 3)) {
            try {
                $remote = $this->gateway->getStatus($payment->transaction_id)['data'] ?? null;
            } catch (Throwable $e) {
                if ($hint === null) throw $e;
                report($e);
            }
        }

        if ($remote) {
            if (! $this->matches($payment, $remote)) return $payment;

            return $this->apply($payment, strtoupper((string) ($remote['status'] ?? '')), $remote);
        }

        return $hint ? $this->apply($payment, strtoupper($hint), null) : $payment;
    }

    /** Pastikan data gateway benar-benar milik payment ini dan nominalnya sama. */
    private function matches(Payment $payment, array $remote): bool
    {
        if (($remote['payment_id'] ?? null) !== $payment->transaction_id
            || (int) ($remote['amount'] ?? -1) !== (int) $payment->amount) {
            Log::critical('Data status pembayaran tidak cocok dengan catatan lokal', [
                'payment' => $payment->id, 'local_amount' => $payment->amount, 'remote' => $remote,
            ]);

            return false;
        }

        if (($remote['order_id'] ?? $payment->reference) !== $payment->reference) {
            Log::warning('order_id dari gateway berbeda dengan reference', ['payment' => $payment->id, 'remote' => $remote['order_id'] ?? null]);
        }

        return true;
    }

    private function apply(Payment $payment, string $status, ?array $remote): Payment
    {
        $newStatus = self::STATUS_MAP[$status] ?? null;

        if (! $newStatus) {
            if ($status !== 'PENDING') Log::warning('Status pembayaran tidak dikenal', ['payment' => $payment->id, 'status' => $status]);

            return $payment;
        }

        $becamePaid = false;

        DB::transaction(function () use (&$payment, $newStatus, $remote, &$becamePaid) {
            $payment = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();
            if ($payment->status !== 'pending') return;                    // sudah diproses: idempoten

            $order = Order::whereKey($payment->order_id)->lockForUpdate()->firstOrFail();

            $changes = ['status' => $newStatus];
            if ($remote) {
                $changes['gateway_response'] = array_merge($payment->gateway_response ?? [], ['last_status' => $remote]);
            }

            if ($newStatus === 'paid') {
                $changes['paid_at'] = now();   // waktu dari gateway tidak berzona; versi aslinya ada di gateway_response
                $changes['merchant_receives'] = $remote['merchant_receives'] ?? null;

                if ($order->status === 'pending') {
                    $order->update(['status' => 'processing']);
                } else {
                    Log::critical('Pembayaran diterima untuk order yang bukan pending', [
                        'order' => $order->order_number, 'order_status' => $order->status, 'payment' => $payment->id,
                    ]);
                }
                $becamePaid = true;
            }

            $payment->update($changes);
        });

        if ($becamePaid) {
            $this->mailTo($payment->load('order.customer'), PaymentReceivedMail::class);
        }

        return $payment;
    }

    /* --------------------------------------------------------------- Callback */

    /** HMAC-SHA256 dari body mentah. Kunci callback kita sendiri; API key dicoba juga sesuai teks dokumentasi. */
    public function isValidSignature(string $rawBody, string $header): bool
    {
        foreach (array_filter([config('rajaongkir.callback_api_key'), config('rajaongkir.payment.api_key')]) as $secret) {
            if (hash_equals(hash_hmac('sha256', $rawBody, $secret), strtolower(trim($header)))) return true;
        }

        return false;
    }

    public function findFromCallback(array $payload): ?Payment
    {
        $reference = $this->cb($payload, 'order_id');
        $paymentId = $this->cb($payload, 'payment_id');

        return match (true) {
            (bool) $reference => Payment::where('reference', $reference)->first(),
            (bool) $paymentId => Payment::where('transaction_id', (string) $paymentId)->first(),
            default           => null,
        };
    }

    public function statusFromPayload(array $payload): ?string
    {
        $status = $this->cb($payload, 'status');

        return is_string($status) ? $status : null;
    }

    /** Payload callback belum terdokumentasi: terima field di akar maupun di dalam "data". */
    private function cb(array $payload, string $key): mixed
    {
        return data_get($payload, $key) ?? data_get($payload, "data.{$key}");
    }

    /* ---------------------------------------------------------------- Helpers */

    private function parseTime(?string $value): ?Carbon
    {
        try {
            return $value ? Carbon::parse($value)->setTimezone(config('app.timezone')) : null;   // "...Z" = UTC
        } catch (Throwable) {
            return null;
        }
    }

    private function fail(string $message): ValidationException
    {
        return ValidationException::withMessages(['payment' => $message]);
    }

    /** Email tidak boleh menggagalkan pembayaran. */
    private function mailTo(Payment $payment, string $mailable): void
    {
        $email = $payment->order->notificationEmail();

        if (! $email) {
            Log::warning('Email pembayaran tidak terkirim: tidak ada alamat', ['order' => $payment->order_id]);
            return;
        }

        try {
            Mail::to($email)->queue(new $mailable($payment));
        } catch (Throwable $e) {
            Log::warning('Email pembayaran gagal diantrikan', ['payment' => $payment->id, 'message' => $e->getMessage()]);
        }
    }
}
