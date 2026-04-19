<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StationAuthController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\WorkerController;
use App\Http\Controllers\DebtPaymentController;

/*
|--------------------------------------------------------------------------
| 1. الروابط العامة وضيوف النظام (Public & Guest)
|--------------------------------------------------------------------------
*/
Route::get('/', function () { return view('welcome'); })->name('welcome');

Route::middleware('guest')->group(function () {
    Route::get('/login', [StationAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [StationAuthController::class, 'login'])->name('login.post');
    Route::get('/register', [StationAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [StationAuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [StationAuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| 2. روابط التفعيل (لصاحب المحطة فقط)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:station'])->group(function () {
    Route::get('/activate', [StationAuthController::class, 'showActivationPage'])->name('activation.page');
    Route::post('/activate', [StationAuthController::class, 'activate'])->name('activation.store');
});

/*
|--------------------------------------------------------------------------
| 3. الروابط المحمية (دخول + اشتراك)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:station,worker', \App\Http\Middleware\CheckSubscription::class])->group(function () {

    // --- منطقة العامل (يبيع ويسجل خروجه فقط) ---
    // جعل صفحة البيع هي الصفحة الرئيسية للعامل
    Route::get('/sales/create', [SaleController::class, 'create'])->name('sales.create');
    Route::post('/sales/store', [SaleController::class, 'store'])->name('sales.store');

    /*
    |----------------------------------------------------------------------
    | 4. روابط صاحب المحطة "فقط" (Admin Only)
    |----------------------------------------------------------------------
    | أي رابط داخل هذه المجموعة سيطرد "العامل" إذا حاول دخوله
    */
    Route::middleware(['auth:station'])->group(function () {
        
        // لوحة التحكم (التقارير والإحصائيات)
        Route::get('/dashboard', function () { return view('dashboard'); })->name('station.dashboard');

        // الإدارة المالية والمخزون والعمال
        Route::resource('accounts', AccountController::class);
        Route::resource('stocks', StockController::class);
        Route::resource('workers', WorkerController::class);
        
        // إدارة الزبائن والديون (صلاحية إدارية)
        Route::resource('customers', CustomerController::class);
        Route::get('/debts/pay/{customer_id}', [DebtPaymentController::class, 'create'])->name('debts.pay');
        Route::post('/debts/store', [DebtPaymentController::class, 'store'])->name('debts.store');
        
        // عرض أرشيف المبيعات (العامل يبيع فقط ولا يرى الأرشيف)
        Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
        Route::get('/sales/{sale}', [SaleController::class, 'show'])->name('sales.show');
    });

});