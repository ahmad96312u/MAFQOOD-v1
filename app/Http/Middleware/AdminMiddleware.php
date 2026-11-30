<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::guard('admin')->check()) {
            return redirect()->guest(route('admin.login'));
        }

        if ($request->user('admin')->status !== 'active') {
            abort(403, 'غير مصرح لك بالوصول إلى هذه الصفحة');
        }

        Auth::shouldUse('admin');

        return $next($request);
    }
}
