<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Worker;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class WorkerAuthController extends Controller
{
    // عرض صفحة الدخول
    public function showLogin() {
        return view('workers.login');
    }

    // معالجة الدخول
    public function login(Request $request) {
        $request->validate([
            'phone' => 'required',
            'password' => 'required'
        ]);

        $worker = Worker::where('phone', $request->phone)->first();

        if ($worker && Hash::check($request->password, $worker->password)) {
            // تخزين بيانات العامل في الجلسة (Session)
            Session::put('worker_id', $worker->id);
            Session::put('worker_name', $worker->name);
            Session::put('station_id', $worker->station_id);

            return redirect()->route('sales.create'); // توجيهه مباشرة لصفحة البيع
        }

        return back()->with('error', 'بيانات الدخول غير صحيحة');
    }

    // تسجيل الخروج
    public function logout() {
        Session::forget(['worker_id', 'worker_name', 'station_id']);
        return redirect()->route('worker.login');
    }
}