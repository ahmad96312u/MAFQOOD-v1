@extends('layouts.guest')

@section('title', __('interface.verify_email_address'))

@section('content')
    <div class="text-center">
        <div class="w-16 h-16 bg-primary-100 text-primary-600 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fa-solid fa-envelope text-2xl"></i>
        </div>

        <h2 class="text-2xl font-bold text-gray-900 mb-2"> {{ __('interface.verify_email_address') }} </h2>
        <p class="text-gray-500 text-sm mb-6"> {{ __('interface.we_sent_a_verification_link_to_your_email') }} </p>

        @if(session('status') === 'verification-link-sent')
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg text-sm"> {{ __('interface.a_new_verification_link_has_been_sent_to') }} </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}" class="space-y-3">
            @csrf
            <button type="submit"
                    class="w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-3 rounded-lg transition"> {{ __('interface.resend_verification_link') }} </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button type="submit" class="text-sm text-gray-500 hover:text-gray-700"> {{ __('interface.log_out') }} </button>
        </form>
    </div>
@endsection