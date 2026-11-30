@extends('layouts.admin')

@section('title', __('interface.manage_employees'))

@section('description', __('interface.manage_employee_accounts_their_details_and_available_actions'))

@section('content')

    <x-flash-message />
    <div class="admin-resource-intro">
        <i class="fa-solid fa-users" aria-hidden="true"></i>
        <div>
            <strong> {{ __('interface.manage_your_team') }} </strong>
            <p> {{ __('interface.manage_employee_accounts_their_details_and_registration_dates') }} </p>
        </div>
    </div>

    <div class="flex justify-end mb-4">
        @canAbility('admins.create')
        <a href="{{ route('admin.admins.create') }}"
            class="bg-primary-600 hover:bg-primary-700 text-white px-5 py-2.5 rounded-lg font-semibold transition inline-flex items-center">
            <i class="fa-solid fa-plus ml-1" aria-hidden="true"></i> {{ __('interface.add_employee') }} </a>
        @endcanAbility
    </div>

    <div class="admin-table-scroll bg-white rounded-xl shadow-sm overflow-hidden" role="region" aria-label="{{ __('interface.employees_table') }}"
        tabindex="0">

        <table class="w-full text-sm">

            <caption class="admin-table-caption"> {{ __('interface.employees') }} <small>{{ __('interface.results_count', ['count' => number_format($admins->total())]) }}</small>
            </caption>

            <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
                <tr>
                    <th scope="col" class="text-right py-3 px-4">#</th>
                    <th scope="col" class="text-right py-3 px-4"> {{ __('interface.employee_name') }} </th>
                    <th scope="col" class="text-right py-3 px-4"> {{ __('interface.email_address') }} </th>
                    <th scope="col" class="text-right py-3 px-4"> {{ __('interface.registration_date') }} </th>
                    <th scope="col" class="text-right py-3 px-4"> {{ __('interface.actions_732b0b') }} </th>
                </tr>
            </thead>

            <tbody>
                @forelse ($admins as $item)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">

                        <td class="py-3 px-4 text-gray-500">
                            {{ $item->id }}
                        </td>

                        <td class="py-3 px-4">
                            <div class="font-medium text-gray-800">
                                {{ $item->name }}
                            </div>
                        </td>

                        <td class="py-3 px-4 text-gray-600">
                            {{ $item->email }}
                        </td>

                        <td class="py-3 px-4 text-gray-500 text-xs">
                            {{ $item->created_at?->format('Y-m-d') ?? '—' }}
                        </td>

                        <td class="py-3 px-4">
                            <div class="flex items-center gap-3">
                                @canAbility('admins.view')
                                <a href="{{ route('admin.admins.show', $item->id) }}"
                                    class="text-primary-600 hover:text-primary-700 transition" title="{{ __('interface.view') }}"
                                    aria-label="{{ __('interface.view_employee') }}">
                                    <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                </a>
                                @endcanAbility

                                @canAbility('admins.update')
                                @if($item->canBeManagedBy(auth('admin')->user()))
                                <a href="{{ route('admin.admins.edit', $item->id) }}"
                                    class="text-blue-600 hover:text-blue-700 transition" title="{{ __('interface.edit') }}"
                                    aria-label="{{ __('interface.edit_employee') }}">
                                    <i class="fa-solid fa-pen" aria-hidden="true"></i>
                                </a>
                                @endif
                                @endcanAbility

                                @canAbility('admins.delete')
                                @if($item->canBeDeletedBy(auth('admin')->user()))
                                <form action="{{ route('admin.admins.destroy', $item->id) }}" method="POST"
                                    onsubmit="return confirm(@js(__('interface.are_you_sure_you_want_to_delete_this_c90219')))" class="inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="text-red-600 hover:text-red-700 transition" title="{{ __('interface.delete') }}"
                                        aria-label="{{ __('interface.delete_employee') }}">
                                        <i class="fa-solid fa-trash" aria-hidden="true"></i>
                                    </button>

                                </form>
                                @endif
                                @endcanAbility
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-10 text-gray-400">
                            <i class="fa-solid fa-users-slash text-2xl mb-2 block" aria-hidden="true"></i> {{ __('interface.no_employee_accounts_yet') }} </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div class="flex justify-center mt-4">
        {{ $admins->links() }}
    </div>

@endsection
