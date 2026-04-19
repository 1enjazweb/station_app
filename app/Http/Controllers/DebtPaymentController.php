<?php
namespace App\Http\Controllers;

use App\Models\DebtPayment;
use App\Models\Customer;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DebtPaymentController extends Controller
{
    // عرض صفحة الدفع لزبون محدد
   public function create($customer_id) {
    // جلب المستخدم الحالي (صاحب محطة أو عامل)
    $user = auth()->user();
    
    // جلب ID المحطة الصحيح
    $station_id = auth('worker')->check() ? $user->station_id : $user->id;

    if (!$station_id) {
        return redirect()->back()->with('error', 'فشل تحديد المحطة');
    }

    // جلب البيانات بناءً على ID المحطة الموحد
    $customer = Customer::where('station_id', $station_id)->findOrFail($customer_id);
    $accounts = Account::where('station_id', $station_id)->get();
    
    return view('debts.pay', compact('customer', 'accounts'));
}

    // حفظ عملية التسديد
    public function store(Request $request) {
    $request->validate([
        'customer_id' => 'required|exists:customers,id',
        'amount_paid' => 'required|numeric|min:1',
        'payment_method' => 'required'
    ]);

    // 1. تحديد المعرف الصحيح للمحطة (السر هنا)
    $user = auth()->user();
    $station_id = auth('worker')->check() ? $user->station_id : $user->id;

    // 2. التحقق من أن المحطة موجودة فعلاً قبل الحفظ لتجنب الخطأ
    if (!$station_id) {
        return redirect()->back()->with('error', 'فشل تحديد المحطة التابع لها');
    }

    // 3. حفظ العملية باستخدام الـ station_id الصحيح للمحطة وليس للعامل
    DebtPayment::create([
        'station_id' => $station_id, 
        'customer_id' => $request->customer_id,
        'amount_paid' => $request->amount_paid,
        'payment_method' => $request->payment_method,
        'note' => $request->note
    ]);

    return redirect()->route('customers.show', $request->customer_id)->with('success', 'تم تسجيل الدفعة بنجاح');
}
}