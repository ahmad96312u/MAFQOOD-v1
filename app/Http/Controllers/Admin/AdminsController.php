<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveAdminRequest;
use App\Models\Admin;
use App\Models\Role;
use App\Services\Admin\AdminRoleAccess;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class AdminsController extends Controller
{
    public function index()
    {
        Gate::authorize('admins.view');

        return view('admin.admins.index', ['admins' => Admin::with('roles')->latest()->paginate(10)]);
    }

    public function show(Admin $admin)
    {
        Gate::authorize('admins.view');

        return view('admin.admins.show', ['admin' => $admin->load('roles')]);
    }

    public function create()
    {
        Gate::authorize('admins.create');

        return view('admin.admins.create', ['admin' => new Admin, 'roles' => Role::orderBy('name')->get()]);
    }

    public function store(SaveAdminRequest $request, AdminRoleAccess $access)
    {
        $data = $request->safe()->except('roles');
        $roleIds = $request->validated('roles', []);
        $access->authorizeAssignment($request->user('admin'), new Admin, $roleIds);
        DB::transaction(function () use ($data, $roleIds) {
            $admin = Admin::create($data);
            $admin->roles()->sync($roleIds);
        });

        return redirect()->route('admin.admins.index')->with('success', __('interface.admin_account_added'));
    }

    public function edit(Admin $admin)
    {
        Gate::authorize('admins.update');
        abort_unless($admin->canBeManagedBy(auth('admin')->user()), 403);

        return view('admin.admins.edit', ['admin' => $admin->load('roles'), 'roles' => Role::orderBy('name')->get()]);
    }

    public function update(SaveAdminRequest $request, Admin $admin, AdminRoleAccess $access)
    {
        $data = $request->safe()->except('roles');
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $roleIds = $request->validated('roles');
        if ($roleIds !== null) {
            $access->authorizeAssignment($request->user('admin'), $admin, $roleIds);
        }
        DB::transaction(function () use ($admin, $data, $roleIds) {
            $activeRoots = Admin::where('super_admin', true)->where('status', 'active')->lockForUpdate()->get();
            $losesRootAccess = ! ($data['super_admin'] ?? $admin->super_admin) || ($data['status'] ?? $admin->status) !== 'active';
            if ($admin->super_admin && $admin->status === 'active' && $losesRootAccess && $activeRoots->count() === 1) {
                throw ValidationException::withMessages(['super_admin' => __('interface.the_last_active_super_admin_cannot_be_disabled')]);
            }
            $admin->update($data);
            if ($roleIds !== null) {
                $admin->roles()->sync($roleIds);
            }
        });

        return redirect()->route('admin.admins.index')->with('success', __('interface.admin_account_updated'));
    }

    public function destroy(Admin $admin)
    {
        Gate::authorize('admins.delete');
        abort_unless($admin->canBeDeletedBy(auth('admin')->user()), 403);
        DB::transaction(function () use ($admin) {
            $admin->roles()->detach();
            $admin->delete();
        });

        return redirect()->route('admin.admins.index')->with('success', __('interface.admin_account_deleted'));
    }
}
