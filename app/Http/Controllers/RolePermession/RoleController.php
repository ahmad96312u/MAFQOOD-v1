<?php

namespace App\Http\Controllers\RolePermession;

use App\Models\Role;
use App\Services\Admin\AdminRoleAccess;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Melbedran\RolePermession\Support\AbilityManager;

class RoleController extends Controller
{
    public function index(AbilityManager $abilities): View
    {
        Gate::authorize('roles.view');

        $roles = Role::query()
            ->withCount('abilities')
            ->orderBy('name')
            ->get();

        return view('admin.roles.index', [
            'roles' => $roles,
            'catalog' => $abilities->catalog(),
        ]);
    }

    public function create(AbilityManager $abilities): View
    {
        Gate::authorize('roles.create');

        return view('admin.roles.create', [
            'catalog' => $abilities->catalog(),
            'grouped' => $this->groupAbilities($abilities->catalog()),
            'selected' => [],
        ]);
    }

    public function store(Request $request, AdminRoleAccess $access): RedirectResponse
    {
        Gate::authorize('roles.create');

        $data = $this->validated($request);
        $access->authorizeAbilities($request->user('admin'), array_keys(array_filter($data['abilities'], fn ($type) => $type === 'allow')));

        DB::transaction(fn () => Role::createWithAbilities($data));

        return redirect()
            ->route(config('role-permession.ui.route_name_prefix', 'role-permession.').'roles.index')
            ->with('role_permession_success', __('interface.role_created'));
    }

    public function edit(Role $role, AbilityManager $abilities): View
    {
        Gate::authorize('roles.update');

        $role->load('abilities');

        $selected = $role->abilities
            ->pluck('type', 'ability')
            ->all();

        return view('admin.roles.edit', [
            'role' => $role,
            'catalog' => $abilities->catalog(),
            'grouped' => $this->groupAbilities($abilities->catalog()),
            'selected' => $selected,
        ]);
    }

    public function update(Request $request, Role $role, AdminRoleAccess $access): RedirectResponse
    {
        Gate::authorize('roles.update');

        $data = $this->validated($request);
        $access->authorizeRoleChange($request->user('admin'), $role, $data['abilities']);

        DB::transaction(fn () => $role->updateWithAbilities($data));

        return redirect()
            ->route(config('role-permession.ui.route_name_prefix', 'role-permession.').'roles.index')
            ->with('role_permession_success', __('interface.role_updated'));
    }

    public function destroy(Request $request, Role $role, AdminRoleAccess $access): RedirectResponse
    {
        Gate::authorize('roles.delete');
        $access->authorizeRoleChange($request->user('admin'), $role, []);

        DB::transaction(function () use ($role) {
            DB::table(config('role-permession.tables.role_user'))->where('role_id', $role->id)->delete();
            $role->abilities()->delete();
            $role->delete();
        });

        return redirect()
            ->route(config('role-permession.ui.route_name_prefix', 'role-permession.').'roles.index')
            ->with('role_permession_success', __('interface.role_deleted'));
    }

    /**
     * @return array{name: string, abilities: array<string, string>}
     */
    protected function validated(Request $request): array
    {
        $catalog = array_keys(config('role-permession.abilities', []));

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique(config('role-permession.tables.roles'), 'name')->ignore($request->route('role'))],
            'abilities' => ['nullable', 'array'],
            'abilities.*' => ['in:allow,deny,inherit'],
        ]);

        $abilities = [];
        foreach ($catalog as $code) {
            $abilities[$code] = $data['abilities'][$code] ?? 'inherit';
        }

        return [
            'name' => $data['name'],
            'abilities' => $abilities,
        ];
    }

    /**
     * @param  array<string, string>  $catalog
     * @return array<string, array<string, string>>
     */
    protected function groupAbilities(array $catalog): array
    {
        $grouped = [];

        foreach ($catalog as $code => $label) {
            $group = str_contains($code, '.')
                ? str($code)->before('.')->headline()->toString()
                : 'General';

            $grouped[__('interface.permission_group_'.strtolower($group))][$code] = $label;
        }

        return $grouped;
    }
}
