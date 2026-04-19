<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StockController extends Controller
{
    // 1. Index: عرض كل المخزون
    public function index() {
        $stocks = Stock::where('station_id', Auth::id())->get();
        return view('stocks.index', compact('stocks'));
    }

    // 2. Create: فتح صفحة الإضافة
    public function create() {
        return view('stocks.create');
    }

    // 3. Store: حفظ البيانات الجديدة
    public function store(Request $request) {
        $data = $request->validate([
            'type' => 'required',
            'quantity' => 'required|numeric',
            'price' => 'required|numeric',
        ]);
        $data['station_id'] = Auth::id();
        Stock::create($data);
        return redirect()->route('stocks.index');
    }

    // 4. Edit: فتح صفحة التعديل
    public function edit($id) {
        $stock = Stock::where('station_id', Auth::id())->findOrFail($id);
        return view('stocks.edit', compact('stock'));
    }

    // 5. Update: تحديث البيانات
    public function update(Request $request, $id) {
        $stock = Stock::where('station_id', Auth::id())->findOrFail($id);
        $data = $request->validate([
            'type' => 'required',
            'quantity' => 'required|numeric',
            'price' => 'required|numeric',
        ]);
        $stock->update($data);
        return redirect()->route('stocks.index');
    }

    // 6. Destroy: الحذف
    public function destroy($id) {
        Stock::where('station_id', Auth::id())->findOrFail($id)->delete();
        return back();
    }
}