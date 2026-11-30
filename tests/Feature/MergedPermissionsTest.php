<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MergedPermissionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_entry_opens_the_admin_login_for_guests(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->withoutVite()->get('/admin/login')->assertOk()
            ->assertSee('action="'.route('admin.login.store').'"', false);
    }

    public function test_admin_entry_redirects_authenticated_admin_to_dashboard(): void
    {
        $admin = Admin::create([
            'name' => 'Admin', 'email' => 'entry@example.test',
            'password' => bcrypt('password'), 'super_admin' => false,
        ]);
        $this->actingAs($admin, 'admin')->get('/admin')->assertRedirect('/admin/dashboard');
        $this->get('/admin/login')->assertRedirect('/admin/dashboard');
    }

    public function test_public_registration_displays_restored_fields(): void
    {
        $this->withoutVite()->get('/register')->assertOk()
            ->assertSee('name="father_name"', false)
            ->assertSee('name="birth_date"', false)
            ->assertSee('name="avatar"', false);
    }

    public function test_public_user_cannot_enter_admin_or_roles_pages(): void
    {
        $this->actingAs(User::factory()->create(), 'web');
        $this->get('/admin/categories')->assertRedirect();
        $this->get('/admin/roles')->assertRedirect();
    }

    public function test_admin_still_needs_category_and_role_permissions(): void
    {
        $admin = Admin::create([
            'name' => 'Restricted admin', 'email' => 'restricted@example.test',
            'password' => bcrypt('password'), 'super_admin' => false,
        ]);
        $this->actingAs($admin, 'admin');
        $this->get('/admin/categories')->assertForbidden();
        $this->get('/admin/roles')->assertForbidden();
    }

    public function test_assigned_ability_allows_only_its_admin_section(): void
    {
        $admin = Admin::create([
            'name' => 'Category admin', 'email' => 'categories@example.test',
            'password' => bcrypt('password'), 'super_admin' => false,
        ]);
        $role = \Melbedran\RolePermession\Models\Role::createWithAbilities([
            'name' => 'Category viewer', 'abilities' => ['categories.view' => 'allow'],
        ]);
        $admin->roles()->attach($role);
        $this->actingAs($admin, 'admin')->withoutVite();
        $this->get('/admin/categories')->assertOk();
        $this->get('/admin/roles')->assertForbidden();
    }

    public function test_super_admin_can_change_roles_without_changing_password(): void
    {
        $root = Admin::create(['name' => 'Root', 'email' => 'root@example.test', 'password' => bcrypt('password'), 'super_admin' => true]);
        $staff = Admin::create(['name' => 'Staff', 'email' => 'staff@example.test', 'password' => bcrypt('password'), 'super_admin' => false]);
        $password = $staff->password;
        $role = \Melbedran\RolePermession\Models\Role::createWithAbilities([
            'name' => 'Items viewer', 'abilities' => ['items.view' => 'allow'],
        ]);
        $this->actingAs($root, 'admin')->put(route('admin.admins.update', $staff), [
            'name' => $staff->name, 'email' => $staff->email, 'roles' => [$role->id], 'super_admin' => 0,
        ])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame($password, $staff->fresh()->password);
        $this->assertTrue($staff->fresh()->hasAbility('items.view'));
        $this->actingAs($staff, 'admin')->withoutVite();
        $this->get('/admin/items')->assertOk()
            ->assertSee('href="'.route('admin.items.index').'"', false)
            ->assertDontSee('href="'.route('admin.users.index').'"', false);
        $user = User::factory()->create();
        $this->patch(route('admin.users.toggle', $user))->assertForbidden();
        $this->put(route('admin.users.update', $user), [])->assertForbidden();
        $this->assertTrue($user->fresh()->is_active);
    }
}
