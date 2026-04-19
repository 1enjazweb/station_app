<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function index() {
    $customers = Customer::where('station_id', Auth::id())->get();
    return view('customers.index', compact('customers'));
}

public function show($id) 
{
    // تأكدي من جلب الزبون أولاً
    $customer = Customer::find($id);

    if (!$customer) {
        return redirect()->back()->with('error', 'الزبون غير موجود');
    }

    $debts = \App\Models\Sale::where('customer_id', $id)->where('transaction_type', 'debt')->get();
    $payments = \App\Models\DebtPayment::where('customer_id', $id)->get();

    return view('customers.show', compact('customer', 'debts', 'payments'));
}

    public function create() {
        return view('customers.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'car_number' => 'required',
        ]);

        Customer::create([
            'station_id' => Auth::id(),
            'name' => $request->name,
            'phone' => $request->phone,
            'car_number' => $request->car_number,
        ]);

        return redirect()->route('customers.index');
    }

    public function edit($id) {
        $customer = Customer::where('station_id', Auth::id())->findOrFail($id);
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, $id) {
        $customer = Customer::where('station_id', Auth::id())->findOrFail($id);
        $customer->update($request->only(['name', 'phone', 'car_number']));
        return redirect()->route('customers.index');
    }

    public function destroy($id) {
        Customer::where('station_id', Auth::id())->findOrFail($id)->delete();
        return back();
    }
}