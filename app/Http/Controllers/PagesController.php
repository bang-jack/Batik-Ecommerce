<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class PagesController extends Controller
{
    public function index()
    {
        $storeView = app(StoreController::class)->index();

        $customer = Auth::guard('customer')->user();
        $currentCustomer = $customer ? [
            'id' => $customer->id,
            'first_name' => $customer->first_name,
            'last_name' => $customer->last_name,
            'name' => trim($customer->first_name.' '.$customer->last_name),
            'email' => $customer->email,
            'phone_number' => $customer->phone_number,
            'address' => $customer->address,
        ] : null;

        $data = $storeView->getData();
        $data['currentCustomer'] = $currentCustomer;

        return view('store.index', $data);
    }
}
