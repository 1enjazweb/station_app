<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthStation
{
    public function handle(Request $request, Closure $next)
    {
      if (!Auth::guard('station')->check()) {
    if (!in_array($request->route()->getName(), ['login', 'register', 'welcome'])) {
        return redirect()->route('login');
    }
}

        return $next($request);
    }
}