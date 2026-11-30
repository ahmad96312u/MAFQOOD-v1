<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
    public function language(Request $request, string $locale)
    {
        abort_unless(in_array($locale, config('multira.supported'), true), 404);
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        $request->session()->put('admin_locale', $locale);

        return redirect()->route('admin.login');
    }

    public function create()
    {
        return Auth::guard('admin')->check()
            ? redirect()->route('admin.dashboard')
            : view('admin.auth.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        $credentials['status'] = 'active';

        if (! Auth::guard('admin')->attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => __('auth.failed')]);
        }

        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    public function destroy(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
