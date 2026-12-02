<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Contracts\View\View;

class AdminCustomerController extends Controller
{
    public function index(): View
    {
        return view('admin.customers.index', [
            'customers' => Customer::withCount('orders')
                ->withSum('orders', 'total_amount')
                ->latest()
                ->paginate(15),
        ]);
    }

    public function show(Customer $customer): View
    {
        return view('admin.customers.show', [
            'customer' => $customer,
            'orders' => Order::where(function ($query) use ($customer) {
                $query->where('customer_id', $customer->id)
                    ->orWhere(function ($legacyOrders) use ($customer) {
                        $legacyOrders->whereNull('customer_id')
                            ->where('customer_email', $customer->email);
                    });
            })->withCount('items')->latest()->paginate(10),
        ]);
    }
}
