<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\EnsureAdminIsActive;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\PreventCachedLoginPages;
use App\Http\Middleware\SetLocale;
use App\Http\Middleware\ThrottleRegistration;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->redirectGuestsTo(fn (Request $request) => $request->is('admin', 'admin/*') ? route('admin.login') : route('login'));
        $middleware->redirectUsersTo(fn () => route('home'));
        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'admin.active' => EnsureAdminIsActive::class,
        ]);

        $middleware->web(append: [
            SetLocale::class,
            EnsureUserIsActive::class,
            ThrottleRegistration::class,
            PreventCachedLoginPages::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (NotFoundHttpException $exception, Request $request) {
            if ($request->expectsJson()) {
                return null;
            }
            $locale = $request->segment(1);
            if (! in_array($locale, config('multira.supported'), true)) {
                $key = $request->is('admin', 'admin/*') ? 'admin_locale' : 'locale';
                $locale = $request->hasSession() ? $request->session()->get($key, config('app.locale')) : config('app.locale');
            }
            app()->setLocale($locale);
            URL::defaults(['site_locale' => $locale]);

            return response()->view('errors.404', compact('exception'), 404);
        });
    })->create();
