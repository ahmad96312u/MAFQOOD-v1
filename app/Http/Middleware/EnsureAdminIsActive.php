<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureAdminIsActive
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user('admin')?->status !== 'active') {
            Auth::guard('admin')->logout();

            return $request->expectsJson()
                ? response()->json(['message' => __('interface.inactive_admin')], 403)
                : redirect()->route('admin.login');
        }

        return $next($request);
    }
}
