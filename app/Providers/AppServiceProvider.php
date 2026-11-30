<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        RateLimiter::for('ownership-claims', fn (Request $request) => Limit::perHour(6)
            ->by((string) $request->user()->id));
        RateLimiter::for('notification-feed', fn (Request $request) => Limit::perMinute(30)
            ->by((string) $request->user()->id));
    }
}
