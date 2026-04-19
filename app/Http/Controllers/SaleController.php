<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Stock;
use App\Models\Account;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // ضروري جداً للعمليات الآمنة
use Illuminate\Support\Facades\Session;

class SaleController extends Controller
{
    public function index()
    {
        $id = Auth::id();
        $sales = Sale::where('station_id', $id)->with('customer')->orderBy('created_at', 'desc')->get();

        $totalSales = $sales->sum('amount'); 
        $totalCash = $sales->where('payment_method', 'cash')->sum('amount'); 
        $totalDebt = $sales->where('transaction_type', 'debt')->sum('amount'); 
        
        $totalBank = $sales->where('payment_method', '!=', 'cash')
                           ->where('transaction_type', '!=', 'debt')
                           ->sum('amount');

        return view('sales.index', compact('sales', 'totalSales', 'totalCash', 'totalDebt', 'totalBank'));
    }

   public function create() {
    // 1. تحديد المستخدم الحالي (صاحب محطة أم عامل؟)
    $user = auth()->user();
    
    // 2. جلب الـ ID الصحيح للمحطة
    // إذا كان المستخدم عاملاً (يحمل guard: worker) نأخذ station_id من بياناته
    // إذا كان صاحب محطة نأخذ الـ id الخاص به
    $station_id = auth('worker')->check() ? $user->station_id : $user->id;

    if (!$station_id) {
        return redirect()->route('login')->with('error', 'حدث خطأ في تحديد المحطة');
    }

    // 3. جلب البيانات بناءً على الـ ID الصحيح للمحطة
    $accounts  = Account::where('station_id', $station_id)->get();
    $customers = Customer::where('station_id', $station_id)->get();
    $stocks    = Stock::where('station_id', $station_id)->get();

    return view('sales.create', compact('accounts', 'customers', 'stocks'));
}

public function store(Request $request)
{
    // ... (كود الـ validation يبقى كما هو)

    return DB::transaction(function () use ($request) {
        // تحديد المحطة بشكل صحيح في الـ store أيضاً لضمان الخصم من المخزون الصح
        $user = auth()->user();
        $station_id = auth('worker')->check() ? $user->station_id : $user->id;

        // البحث عن المخزون (تأكدي أن الحقل في جدول stocks اسمه fuel_type أو type)
        $stock = Stock::where('station_id', $station_id)
                      ->where('type', $request->fuel_type) 
                      ->first();

        if (!$stock) {
            return redirect()->back()->withErrors(['fuel_type' => 'هذا النوع غير موجود في مخزن هذه المحطة!'])->withInput();
        }

        if ($stock->quantity < $request->sold_quantity) {
            return redirect()->back()->withErrors(['sold_quantity' => "المخزون غير كافٍ! المتوفر: {$stock->quantity} لتر"])->withInput();
        }

        $data = $request->all();
        $data['station_id'] = $station_id;
        $data['liters'] = $request->sold_quantity; 

        if ($request->transaction_type == 'debt') {
            $data['payment_method'] = 'debt';
        }

        Sale::create($data);

        // الخصم من المخزون
        $stock->decrement('quantity', $request->sold_quantity);

        return redirect()->back()->with('success', 'تم تسجيل العملية بنجاح وخصم الكمية من المخزون');
    });
}

   
}