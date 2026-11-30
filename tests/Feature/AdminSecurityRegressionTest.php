<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Item;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Melbedran\RolePermession\Models\Role;
use Tests\TestCase;

class AdminSecurityRegressionTest extends TestCase
{
    use RefreshDatabase;

    private function admin(array $attributes = []): Admin
    {
        return Admin::create(array_replace(['name' => 'Admin', 'email' => uniqid().'@example.test', 'password' => bcrypt('password'), 'super_admin' => false], $attributes));
    }

    public function test_deny_wins_when_another_role_allows_the_same_permission(): void
    {
        $admin = $this->admin();
        foreach (['allow', 'deny'] as $type) {
            $role = Role::createWithAbilities(['name' => $type, 'abilities' => ['items.delete' => $type]]);
            $admin->roles()->attach($role);
        }
        $this->assertFalse($admin->hasAbility('items.delete'));
    }

    public function test_admin_login_uses_admin_guard_and_rejects_inactive_accounts(): void
    {
        $admin = $this->admin(['status' => 'inactive']);
        $this->post('/admin/login', ['email' => $admin->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest('admin');
        $admin->update(['status' => 'active']);
        $this->post('/admin/login', ['email' => $admin->email, 'password' => 'password'])->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($admin, 'admin');
        $this->assertGuest('web');
        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest('admin');
    }

    public function test_revoked_admin_session_is_blocked(): void
    {
        $admin = $this->admin(['status' => 'inactive']);
        $this->actingAs($admin, 'admin')->get('/admin/dashboard')->assertRedirect('/admin/login');
        $this->assertGuest('admin');
    }

    public function test_admin_details_and_unique_email_validation(): void
    {
        $root = $this->admin(['super_admin' => true]);
        $target = $this->admin();
        $this->actingAs($root, 'admin')->withoutVite();
        $this->get(route('admin.admins.show', $target))->assertOk();
        $this->put(route('admin.admins.update', $target), ['name' => 'Changed', 'email' => $root->email])->assertSessionHasErrors('email');
        $this->assertNotSame($root->email, $target->fresh()->email);
    }

    public function test_admin_and_public_user_with_same_id_are_different_accounts(): void
    {
        $user = User::factory()->create();
        $root = $this->admin(['id' => $user->id, 'super_admin' => true]);
        $this->actingAs($root, 'admin')->patch(route('admin.users.toggle', $user))->assertRedirect();
        $this->assertFalse($user->fresh()->is_active);
    }

    public function test_limited_admin_cannot_delete_super_admin_or_grant_extra_abilities(): void
    {
        $root = $this->admin(['super_admin' => true]);
        $staff = $this->admin();
        $role = Role::createWithAbilities(['name' => 'Staff', 'abilities' => ['admins.delete' => 'allow', 'admins.update' => 'allow']]);
        $staff->roles()->attach($role);
        $strong = Role::createWithAbilities(['name' => 'Stronger', 'abilities' => ['items.delete' => 'allow']]);
        $this->actingAs($staff, 'admin')->delete(route('admin.admins.destroy', $root))->assertForbidden();
        $this->put(route('admin.admins.update', $staff), ['name' => $staff->name, 'email' => $staff->email, 'roles' => [$strong->id]])->assertForbidden();
        $this->assertDatabaseHas('admins', ['id' => $root->id]);
        $this->assertFalse($staff->fresh()->hasAbility('items.delete'));
    }

    public function test_review_records_admin_without_requiring_matching_public_user(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name_ar' => 'تصنيف', 'name_en' => 'Category', 'slug' => 'test']);
        $item = Item::create(['user_id' => $user->id, 'category_id' => $category->id, 'title' => 'Item', 'description' => 'Description', 'type' => 'lost', 'status' => 'active']);
        $report = Report::create(['user_id' => $user->id, 'reportable_type' => Item::class, 'reportable_id' => $item->id, 'reason' => 'spam']);
        $root = $this->admin(['id' => 987, 'super_admin' => true]);
        $this->actingAs($root, 'admin')->put(route('admin.reports.update', $report), ['status' => 'reviewed'])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame($root->id, $report->fresh()->adminReviewer->id);
        $this->assertNull($report->fresh()->reviewed_by);
    }

    public function test_role_form_handles_legacy_required_columns_and_saves_literal_permission_keys(): void
    {
        Schema::table('roles', function ($table) {
            $table->string('display_name_ar');
            $table->string('display_name_en');
        });
        $this->actingAs($this->admin(['super_admin' => true]), 'admin')->post(route('role-permession.roles.store'), [
            'name' => 'New reviewer', 'abilities' => ['reports.view' => 'allow', 'items.delete' => 'deny'],
        ])->assertSessionHasNoErrors()->assertRedirect();
        $role = \App\Models\Role::where('name', 'New reviewer')->sole();
        $this->assertSame('New reviewer', $role->display_name_ar);
        $this->assertSame('allow', $role->abilities()->where('ability', 'reports.view')->value('type'));
        $this->assertSame('deny', $role->abilities()->where('ability', 'items.delete')->value('type'));
    }

    public function test_edit_preserves_omitted_roles_and_clears_roles_when_explicitly_unchecked(): void
    {
        $root = $this->admin(['super_admin' => true]);
        $staff = $this->admin();
        $role = Role::create(['name' => 'Existing']);
        $staff->roles()->attach($role);
        $this->actingAs($root, 'admin');
        $data = ['name' => 'Updated', 'email' => $staff->email];
        $this->put(route('admin.admins.update', $staff), $data)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertCount(1, $staff->fresh()->roles);
        $this->put(route('admin.admins.update', $staff), $data + ['roles_present' => 1])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertCount(0, $staff->fresh()->roles);
    }

    public function test_last_active_super_admin_cannot_be_disabled_or_demoted(): void
    {
        $root = $this->admin(['super_admin' => true]);
        $this->actingAs($root, 'admin');
        foreach ([['super_admin' => 0], ['status' => 'inactive']] as $change) {
            $this->put(route('admin.admins.update', $root), ['name' => $root->name, 'email' => $root->email] + $change)->assertSessionHasErrors('super_admin');
            $this->assertTrue($root->fresh()->super_admin);
            $this->assertSame('active', $root->fresh()->status);
        }
    }

    public function test_editing_an_assigned_role_cannot_remove_a_deny_to_escalate_privileges(): void
    {
        $staff = $this->admin();
        $allowed = \App\Models\Role::createWithAbilities(['name' => 'Allow', 'abilities' => ['items.delete' => 'allow', 'roles.update' => 'allow', 'roles.delete' => 'allow']]);
        $denied = \App\Models\Role::createWithAbilities(['name' => 'Deny', 'abilities' => ['items.delete' => 'deny']]);
        $staff->roles()->attach([$allowed->id, $denied->id]);
        $this->actingAs($staff, 'admin')->put(route('role-permession.roles.update', $denied), ['name' => $denied->name, 'abilities' => []])->assertForbidden();
        $this->delete(route('role-permession.roles.destroy', $denied))->assertForbidden();
        $this->assertFalse($staff->fresh()->hasAbility('items.delete'));
    }

    public function test_admin_logout_does_not_log_out_the_public_user(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'web')->actingAs($this->admin(), 'admin');
        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest('admin');
        $this->assertAuthenticatedAs($user, 'web');
    }

    public function test_overview_does_not_disclose_sections_without_view_permission(): void
    {
        User::factory()->create();
        $this->actingAs($this->admin(), 'admin')->withoutVite();
        $this->get('/admin/dashboard')->assertOk()
            ->assertViewHas('stats', fn ($stats) => $stats['users'] === 0)
            ->assertDontSee('data-admin-charts>{"months":["', false)
            ->assertDontSee('حركة الإعلانات')->assertDontSee('بلاغات تنتظر اهتمامك');
    }

    public function test_overview_containers_remain_siblings_for_different_permission_sets(): void
    {
        $admin = $this->admin();
        $role = \App\Models\Role::create(['name' => 'Dashboard']);
        $admin->roles()->attach($role);
        $this->actingAs($admin, 'admin')->withoutVite();
        foreach ([[], ['items.view'], ['items.view', 'categories.view']] as $abilities) {
            $role->updateWithAbilities(['name' => $role->name, 'abilities' => array_fill_keys($abilities, 'allow')]);
            $response = $this->get('/admin/dashboard')->assertOk();
            $previous = libxml_use_internal_errors(true);
            $document = new \DOMDocument;
            $document->loadHTML($response->getContent());
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
            $xpath = new \DOMXPath($document);
            $analysis = $xpath->query('//*[@class="admin-analysis-grid"]')->item(0);
            $lower = $xpath->query('//*[@class="admin-lower-grid"]')->item(0);
            $this->assertNotNull($analysis);
            $this->assertNotNull($lower);
            $this->assertTrue($analysis->parentNode->isSameNode($lower->parentNode));
        }
    }
}
