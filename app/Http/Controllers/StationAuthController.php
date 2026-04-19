<?php
namespace App\Http\Controllers;

use App\Models\Station;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth; // أضيفي هذا السطر ضروري جداً

class StationAuthController extends Controller
{
    public function showRegisterForm() { return view('register'); }
    public function showLoginForm() { return view('login'); }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'phone_number' => 'required|string|unique:stations|max:20',
            'password' => 'required|string|min:8',
        ]);

        $station = Station::create([
            'name' => $request->name,
            'owner_name' => $request->owner_name,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
            'trial_ends_at' => now()->addDays(7), // فترة تجريبية أسبوع
            'is_activated' => false,
        ]);

        auth('station')->login($station);
        return redirect()->route('station.dashboard');
    }

    public function login(Request $request)
    {
        $request->validate([
            'phone_number' => 'required|string',
            'password' => 'required|string',
        ]);

        // دخول صاحب المحطة
        if (Auth::guard('station')->attempt(['phone_number' => $request->phone_number, 'password' => $request->password])) {
            $request->session()->regenerate();
            return redirect()->route('station.dashboard');
        }

        // دخول العامل
        if (Auth::guard('worker')->attempt(['phone' => $request->phone_number, 'password' => $request->password])) {
            $request->session()->regenerate();
            session(['station_id' => auth('worker')->user()->station_id]);
            return redirect()->route('sales.create');
        }

        return back()->withErrors(['phone_number' => 'بيانات الدخول غير صحيحة'])->onlyInput('phone_number');
    }

    public function showActivationPage()
    {
        $station = auth('station')->user();
        if (!$station || $station->is_activated) return redirect()->route('station.dashboard');
        return view('activation.index', compact('station'));
    }

    public function activate(Request $request)
    {
        $request->validate(['code' => 'required|string']);
        $station = auth('station')->user();

        // حساب مجموع أرقام الهاتف
        $phoneDigits = str_split(preg_replace('/[^0-9]/', '', $station->phone_number));
        $sumPhone = array_sum($phoneDigits);

        // المعادلة: (Sum)^2 * 3 + "mahatati" + ID
        $calculatedValue = ($sumPhone ** 2) * 3;
        $expectedCode = $calculatedValue . "mahatati" . $station->id;

        if ($request->code === $expectedCode) {
            $station->update([
                'is_activated' => true,
                'activation_code' => $request->code,
                'trial_ends_at' => now()->addYears(10) // تمديد الأمان
            ]);
            return redirect()->route('station.dashboard')->with('success', 'تم التفعيل بنجاح!');
        }

        return back()->with('error', 'كود التفعيل الذي أدخلته غير صحيح.');
    }

    public function logout(Request $request)
    {
        Auth::guard('station')->logout();
        Auth::guard('worker')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}