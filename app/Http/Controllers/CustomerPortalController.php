<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CustomerPortalController extends Controller
{
    public function profile(): View
    {
        return view('customer.profile', [
            'customer' => Auth::guard('customer')->user(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $customer = $this->customer();
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'phone_number' => ['nullable', 'string', 'max:13'],
            'address' => ['nullable', 'string', 'max:2000'],
            'gender' => ['nullable', Rule::in(['male', 'female'])],
        ]);

        $customer->update($data);

        return back()->with('status', 'Profil berhasil diperbarui.');
    }

    public function orders(): View
    {
        $customer = $this->customer();

        return view('customer.orders.index', [
            'orders' => $this->customerOrders($customer)->withCount('items')->latest()->paginate(10),
        ]);
    }

    public function showOrder(Order $order): View
    {
        $customer = $this->customer();
        abort_unless($this->customerOrders($customer)->whereKey($order->id)->exists(), 404);

        return view('customer.orders.show', [
            'order' => $order->load(['items', 'payments']),
        ]);
    }

    private function customer(): Customer
    {
        $customer = Auth::guard('customer')->user();
        abort_unless($customer instanceof Customer, 401);

        return $customer;
    }

    private function customerOrders(Customer $customer)
    {
        return Order::query()
            ->where(function ($query) use ($customer) {
                $query->where('customer_id', $customer->id)
                    ->orWhere(function ($legacyOrders) use ($customer) {
                        $legacyOrders->whereNull('customer_id')
                            ->where('customer_email', $customer->email);
                    });
            });
    }
}
