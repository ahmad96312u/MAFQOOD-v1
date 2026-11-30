@extends('layouts.guest')

@section('title', __('interface.forgot_password'))

@section('content')
    <h1 class="text-2xl font-bold text-gray-900 mb-2"> {{ __('interface.forgot_your_password') }} </h1>
    <p class="text-gray-500 text-sm mb-6"> {{ __('interface.enter_your_email_and_we_will_send_a') }} </p>

    @if(session('status'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg text-sm">
            {{ session('status') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <div>
            <label for="recovery-email" class="block text-sm font-medium text-gray-700 mb-1"> {{ __('interface.email_address') }} </label>
            <input id="recovery-email" autocomplete="email" dir="ltr" type="email" name="email" value="{{ old('email') }}" required
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none transition"
                   placeholder="you@example.com">
        </div>

        <button type="submit"
                class="w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-3 rounded-lg transition"> {{ __('interface.send_recovery_link') }} </button>
    </form>

    <p class="text-center text-sm text-gray-500 mt-6">
        <a href="{{ route('login') }}" class="text-primary-600 font-medium hover:underline"> {{ __('interface.back_to_login') }} </a>
    </p>
@endsection