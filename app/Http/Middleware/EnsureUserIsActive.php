<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->is('admin', 'admin/*') && ($user = $request->user('web')) && ! $user->is_active) {
            Auth::guard('web')->logout();
            $request->session()->regenerateToken();

            return $request->expectsJson()
                ? response()->json(['message' => __('security.account_inactive')], 403)
                : redirect()->route('login')->withErrors(['email' => __('security.account_inactive')]);
        }

        return $next($request);
    }
}
