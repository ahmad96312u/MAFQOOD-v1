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
        $preferredLocale = $request->session()->get('preferred_locale');
        if (! in_array($preferredLocale, config('multira.supported'), true)) {
            $preferredLocale = null;
        }
        $locale = $isAdmin
            ? session('admin_locale', config('app.locale'))
            : ($preferredLocale ?? $routeLocale ?? session('locale', config('app.locale')));
        if ($routeLocale !== null) {
            Auth::shouldUse('web');
        }

        if (! in_array($locale, ['ar', 'en'])) {
            $locale = config('app.locale');
        }

        Multira::setLocale($locale);
        URL::defaults(['site_locale' => $isAdmin ? session('locale', config('app.locale')) : $locale]);
        if (! $isAdmin && $routeLocale !== null && $routeLocale !== $locale && $request->isMethod('GET')) {
            return redirect()->to(Multira::getLocalizedURL($locale, $request->fullUrl()));
        }
        $request->route()?->forgetParameter('site_locale');

        return $next($request);
    }
}
