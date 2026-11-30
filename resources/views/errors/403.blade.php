<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> {{ __('interface.403_access_denied') }} </title>
    @vite(['resources/css/app.css'])
</head>
<body class="site-public-error bg-gray-50 min-h-screen flex items-center justify-center p-4">
    <div class="text-center">
        <div class="text-9xl font-bold text-red-500 mb-4">403</div>
        <h1 class="text-3xl font-bold text-gray-900 mb-3"> {{ __('interface.access_denied') }} </h1>
        <p class="text-gray-500 mb-8"> {{ __('interface.you_do_not_have_permission_to_access_this') }} </p>
        <a href="{{ route('home') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg font-semibold"> {{ __('interface.back_to_home') }} </a>
    </div>
</body>
</html>