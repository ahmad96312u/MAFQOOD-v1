<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Melbedran\Multira\Facades\Multira;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class LocaleController extends Controller
{
    public function switch(Request $request, string $locale)
    {
        abort_unless(Multira::checkLocaleInSupportedLocales($locale), 404);
        $request->session()->put(Multira::sessionKey(), $locale);
        $request->session()->put('preferred_locale', $locale);
        $previous = url()->previous();
        $parts = parse_url($previous);
        $sameOrigin = ($parts['host'] ?? '') === $request->getHost()
            && ($parts['port'] ?? null) === ($request->getPort() === 80 || $request->getPort() === 443 ? null : $request->getPort());
        if ($sameOrigin) {
            try {
                $route = Route::getRoutes()->match(Request::create($previous));
                if (in_array('site_locale', $route->parameterNames(), true)) {
                    return redirect()->to(Multira::getLocalizedURL($locale, $previous));
                }
                if (! in_array($route->getName(), ['lang.switch', 'multira.locale.switch'], true)) {
                    return redirect()->to($previous);
                }
            } catch (HttpExceptionInterface) {
                // A missing previous page falls back to the localized home page.
            }
        }

        return redirect()->route('home', ['site_locale' => $locale]);
    }

    public function redirectLegacy(Request $request)
    {
        return redirect()->to(Multira::getLocalizedURL(app()->getLocale(), $request->fullUrl()));
    }
}
