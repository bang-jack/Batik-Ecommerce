<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerFeedbackController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        $customer = Auth::guard('customer')->user();
        abort_unless($customer instanceof Customer, 401);

        Testimonial::create([
            'customer_id' => $customer->id,
            'customer_name' => trim($customer->first_name.' '.$customer->last_name),
            'rating' => $data['rating'],
            'message' => $data['message'],
        ]);

        return redirect()->route('customer.profile')->with('status', 'Terima kasih! Feedback menunggu persetujuan admin sebelum ditampilkan.');
    }
}
