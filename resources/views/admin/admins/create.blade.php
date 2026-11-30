
@extends('layouts.admin')

@section('title', __('interface.add_employee'))

@section('description', __('interface.add_an_employee_and_choose_their_details_roles'))

@section('content')

<div class="max-w-2xl">

    <a href="{{ route('admin.admins.index') }}"
       class="text-sm text-gray-500 hover:text-primary-600 mb-4 inline-block">
        <i class="fa-solid fa-arrow-right ml-1" aria-hidden="true"></i> {{ __('interface.back_to_employees') }} </a>

    @if ($errors->any())
        <div role="alert"
             tabindex="-1"
             data-admin-errors
             class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg text-sm">

            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    <form action="{{ route('admin.admins.store') }}"
          method="POST"
          class="bg-white rounded-xl shadow-sm p-6 space-y-4">

        @csrf

        <div class="admin-form-title">
            <h2> {{ __('interface.add_employee') }} </h2>
            <p> {{ __('interface.enter_the_employees_details_and_choose_their_admin') }} </p>
        </div>

        @include('admin.admins._form')

        <div class="flex gap-3 pt-4 border-t border-gray-100">

            <button type="submit"
                    class="bg-primary-600 hover:bg-primary-700 text-white font-semibold px-6 py-2.5 rounded-lg transition">
                <i class="fa-solid fa-check ml-2" aria-hidden="true"></i> {{ __('interface.save_employee') }} </button>

            <a href="{{ route('admin.admins.index') }}"
               class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-6 py-2.5 rounded-lg transition"> {{ __('interface.cancel') }} </a>
        </div>
    </form>
</div>
@endsection
