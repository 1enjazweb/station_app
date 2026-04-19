<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Station;

class CheckSubscription
{
    public function handle(Request $request, Closure $next)
    {
        // استثناء صفحات التفعيل وتسجيل الخروج لتجنب الدوران اللانهائي
        if ($request->routeIs('activation.page') || $request->routeIs('activation.store') || $request->routeIs('logout')) {
            return $next($request);
        }

        $station = auth('station')->user();

        // إذا كان الداخل عاملاً، نجلب بيانات محطته الأصلية
        if (!$station && auth('worker')->check()) {
            $station = Station::find(auth('worker')->user()->station_id);
        }

        if ($station) {
            // التحقق: إذا لم يتم التفعيل وانتهت الفترة التجريبية
            if (!$station->is_activated && now()->greaterThan($station->trial_ends_at)) {
                return redirect()->route('activation.page')
                    ->with('error', 'انتهت الفترة التجريبية (7 أيام). يرجى إدخال كود التفعيل للاستمرار.');
            }
        }

        return $next($request);
    }
}