<?php
namespace App\Http\Controllers;

use App\Mail\PaymentReceivedMail;
use App\Services\PaymentManager;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class PaymentCallbackController extends Controller
{
    public function __invoke(Request $request, PaymentManager $payments): Response
    {
        $raw = $request->getContent();   // body mentah: jangan di-parse sebelum dihash

        if (! $payments->isValidSignature($raw, (string) $request->header('X-Callback-Api-Key'))) {
            Log::warning('Payment callback: signature tidak cocok', ['ip' => $request->ip()]);

            return response('Unauthorized', 401);
        }

        $payload = json_decode($raw, true) ?: [];
        Log::info('Payment callback diterima', ['payload' => $payload]);   // lihat bentuk payload asli di sandbox

        $payment = $payments->findFromCallback($payload);

        if (! $payment) {
            Log::warning('Payment callback: payment tidak ditemukan', ['payload' => $payload]);

            return response('OK', 200);   // jangan memicu retry untuk data yang tidak dikenal
        }

        try {
            $payments->sync($payment, $payments->statusFromPayload($payload));
        } catch (Throwable $e) {
            report($e);

            return response('Error', 500);   // gateway boleh mencoba lagi
        }

        $order = $payment->order;

        if ($payment) {
            try {
                Mail::to($order->customer_email)->queue(new PaymentReceivedMail($payment));
            } catch (Throwable $e) {
                Log::warning('Order confirmation email could not be queued', [
                    'order_id' => $order->id,
                    'message'  => $e->getMessage(),
                ]);
            }
        }

        return response('OK', 200);
    }
}
