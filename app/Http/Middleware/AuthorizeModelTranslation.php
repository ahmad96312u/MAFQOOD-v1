<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AuthorizeModelTranslation
{
    public function handle(Request $request, Closure $next)
    {
        $ability = match ($request->route('group')) {
            'categories' => 'categories.update', 'items' => 'items.update', default => null,
        };
        abort_if($ability === null, 404);
        Gate::authorize($ability);

        return $next($request);
    }
}
