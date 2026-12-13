<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\PaymentManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class AdminPaymentController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'status' => ['nullable', 'in:pending,paid,expired,failed,cancelled'],
            'q'      => ['nullable', 'string', 'max:100'],
            'review' => ['nullable', 'boolean'],
        ]);

        $payments = Payment::with('order:id,order_number,customer_name,customer_email,status')
            ->when($data['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->when($request->boolean('review'), fn ($q) => $q->needsReview())
            ->when($data['q'] ?? null, function ($q, $term) {
                $like = "%{$term}%";
                $q->where(fn ($w) => $w->where('reference', 'like', $like)
                    ->orWhere('transaction_id', 'like', $like)
                    ->orWhereHas('order', fn ($o) => $o->where('order_number', 'like', $like)
                        ->orWhere('customer_name', 'like', $like)));
            })
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $paidThisMonth = Payment::where('status', 'paid')->where('paid_at', '>=', now()->startOfMonth());

        $summary = [
            'gross'       => (clone $paidThisMonth)->sum('amount'),
            'fee'         => (clone $paidThisMonth)->whereNotNull('merchant_receives')->sum(DB::raw('amount - merchant_receives')),
            'pending'     => Payment::where('status', 'pending')->count(),
            'needsReview' => Payment::needsReview()->count(),
        ];

        return view('admin.payments.index', compact('payments', 'summary'));
    }

    /** Cek manual ke gateway (berguna jika callback terlambat). */
    public function sync(Payment $payment, PaymentManager $payments): RedirectResponse
    {
        try {
            $before  = $payment->status;
            $payment = $payments->sync($payment);
        } catch (Throwable $e) {
            report($e);

            return back()->withErrors(['payment' => 'Status belum dapat dicek. Coba lagi sebentar.']);
        }

        return back()->with('status', $payment->status === $before
            ? "{$payment->reference}: belum ada perubahan status."
            : "{$payment->reference}: status diperbarui menjadi {$payment->status}.");
    }
}
