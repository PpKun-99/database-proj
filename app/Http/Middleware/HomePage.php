<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class HomePage
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('staff')->check())
        return redirect('/login');
        if (Auth::guard('staff')->check()) {
            $staff = Auth::guard('staff')->user();
            if ($staff->status == 0) {
                Auth::guard('staff')->logout();
                return redirect('/login');
            }
    }
        return $next($request);
    }
}
