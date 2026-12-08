<?php

namespace App\Http\Responses;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Responses\LoginResponse;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class UserLoginResponse extends LoginResponse
{
    public function toResponse($request)
    {
        if ($request->wantsJson()) {
            return parent::toResponse($request);
        }

        $fallback = route('dashboard');
        $intended = $request->session()->pull('url.intended');
        if (! is_string($intended) || $intended === '') {
            return redirect()->to($fallback);
        }

        if (str_starts_with($intended, '/') && ! str_starts_with($intended, '//')) {
            $intended = $request->getSchemeAndHttpHost().$intended;
        }

        try {
            $destination = Request::create($intended);
            $route = Route::getRoutes()->match($destination);
        } catch (NotFoundHttpException|MethodNotAllowedHttpException|\InvalidArgumentException) {
            return redirect()->to($fallback);
        }

        $adminPath = preg_match('#^/(?:ar/|en/)?admin(?:/|$)#', $destination->getPathInfo());
        $adminRoute = in_array('auth:admin', $route->gatherMiddleware(), true);
        if ($destination->getSchemeAndHttpHost() !== $request->getSchemeAndHttpHost() || $adminPath || $adminRoute) {
            return redirect()->to($fallback);
        }

        return redirect()->to($intended);
    }
}
