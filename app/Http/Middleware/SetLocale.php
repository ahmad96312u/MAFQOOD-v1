<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Melbedran\Multira\Facades\Multira;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $routeLocale = $request->route('site_locale');
        $isAdmin = $request->is('admin', 'admin/*');
        $locale = $isAdmin
            ? session('admin_locale', config('app.locale'))
            : ($routeLocale ?? session('locale', config('app.locale')));
        if ($routeLocale !== null) {
            Auth::shouldUse('web');
        }

        if (! in_array($locale, ['ar', 'en'])) {
            $locale = config('app.locale');
        }

        Multira::setLocale($locale);
        URL::defaults(['site_locale' => $routeLocale ?? session('locale', config('app.locale'))]);
        $request->route()?->forgetParameter('site_locale');

        return $next($request);
    }
}
