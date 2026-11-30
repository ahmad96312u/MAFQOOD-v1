<?php

namespace App\Providers;

use App\Support\SiteLocalization;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton('multira', fn ($app) => new SiteLocalization($app));
    }

    public function boot(): void
    {
        URL::defaults(['site_locale' => config('app.locale')]);
        RateLimiter::for('registration', fn (Request $request) => Limit::perMinute(5)->by('registration:'.$request->ip()));
        foreach (['messaging' => 30, 'report-exports' => 3, 'password-updates' => 6] as $name => $attempts) {
            RateLimiter::for($name, fn (Request $request) => Limit::perMinute($attempts)->by($name.':'.$request->user()->id));
        }
        foreach (['item-publishing' => 20, 'reporting' => 12] as $name => $attempts) {
            RateLimiter::for($name, fn (Request $request) => Limit::perHour($attempts)->by($name.':'.$request->user()->id));
        }
        RateLimiter::for('ownership-claims', fn (Request $request) => Limit::perHour(6)
            ->by((string) $request->user()->id));
        RateLimiter::for('notification-feed', fn (Request $request) => Limit::perMinute(30)
            ->by((string) $request->user()->id));
    }
}
