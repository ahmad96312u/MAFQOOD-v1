<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('interface.please_wait_a_moment') }} · {{ __('messages.app_name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="site-public-error min-h-screen flex items-center justify-center p-4">
    <main class="max-w-md text-center">
        <p class="text-6xl font-extrabold text-brand mb-5">429</p>
        <h1 class="text-2xl font-bold mb-3"> {{ __('interface.please_wait_a_moment') }} </h1>
        <p class="text-brand-muted leading-8 mb-6">{{ __('interface.retry_after', ['seconds' => max(1, (int) ($exception->getHeaders()['Retry-After'] ?? 60))]) }}</p>
        <a href="{{ route('home') }}" class="bg-brand text-white px-6 py-3 font-bold"> {{ __('interface.back_to_website') }} </a>
    </main>
</body>
</html>
