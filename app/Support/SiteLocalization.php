<?php

namespace App\Support;

use Closure;
use Illuminate\Support\Facades\Route;
use Melbedran\Multira\Multira;

class SiteLocalization extends Multira
{
    public function routes(Closure $routes, array $middleware = []): void
    {
        // Register both locales once, including when Laravel builds its route cache.
        Route::group([
            'prefix' => '{site_locale}',
            'where' => ['site_locale' => implode('|', array_map(fn ($locale) => preg_quote($locale, '/'), $this->getSupportedLanguagesKeys()))],
            'middleware' => $middleware ?: config('multira.route_middleware'),
        ], $routes);
    }
}
