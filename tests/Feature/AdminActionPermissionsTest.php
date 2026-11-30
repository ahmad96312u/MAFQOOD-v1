<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Item;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Melbedran\RolePermession\Models\Role;
use Tests\TestCase;

class AdminActionPermissionsTest extends TestCase
{
    use RefreshDatabase;

    private function signIn(array $abilities): Role
    {
        $admin = Admin::create(['name' => 'Staff', 'email' => 'staff@example.test', 'password' => bcrypt('password'), 'super_admin' => false]);
        $role = Role::createWithAbilities(['name' => 'Staff role', 'abilities' => array_fill_keys($abilities, 'allow')]);
        $admin->roles()->attach($role);
        $this->actingAs($admin, 'admin')->withoutVite();

        return $role;
    }

    public function test_view_only_admin_sees_no_mutation_controls_and_cannot_delete_directly(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name_ar' => 'تصنيف', 'name_en' => 'Category', 'slug' => 'category']);
        $item = Item::create(['title' => 'Test item', 'description' => 'Test description', 'type' => 'lost', 'status' => 'active', 'user_id' => $user->id, 'category_id' => $category->id]);
        $report = Report::create(['user_id' => $user->id, 'reportable_type' => Item::class, 'reportable_id' => $item->id, 'reason' => 'spam', 'status' => 'pending']);
        $this->signIn(['items.view', 'users.view', 'categories.view', 'reports.view', 'admins.view', 'roles.view']);

        foreach (['admin.reports.index' => [], 'admin.reports.show' => [$report]] as $route => $params) {
            $this->get(route($route, $params))->assertOk()
                ->assertDontSee('value="delete_item"', false)
                ->assertDontSee('value="hide_item"', false)
                ->assertDontSee('value="dismiss"', false)
                ->assertDontSee('action="'.route('admin.reports.update', $report).'"', false);
        }
        $this->get(route('admin.items.index'))->assertOk()->assertDontSee('action="'.route('admin.items.destroy', $item).'"', false);
        $this->get(route('admin.items.show', $item))->assertOk()->assertDontSee('href="'.route('admin.items.edit', $item).'"', false);
        $this->get(route('admin.users.index'))->assertOk()
            ->assertDontSee('action="'.route('admin.users.destroy', $user).'"', false)
            ->assertDontSee('action="'.route('admin.users.toggle', $user).'"', false);
        $this->get(route('admin.categories.index'))->assertOk()->assertDontSee('action="'.route('admin.categories.destroy', $category).'"', false);
        $this->get(route('admin.admins.index'))->assertOk()
            ->assertDontSee('action="'.route('admin.admins.destroy', auth('admin')->id()).'"', false);
        foreach ([['admin.items.destroy', $item], ['admin.users.destroy', $user], ['admin.categories.destroy', $category], ['admin.admins.destroy', auth('admin')->id()]] as [$route, $model]) {
            $this->delete(route($route, $model))->assertForbidden();
        }
        $this->patch(route('admin.items.status', $item), ['status' => 'hidden'])->assertForbidden();
        foreach (['delete_item', 'hide_item', 'dismiss'] as $action) {
            $this->post(route('admin.reports.action', $report), ['action' => $action])->assertForbidden();
        }
        $this->assertDatabaseHas('items', ['id' => $item->id, 'status' => 'active']);
    }

    public function test_report_reviewer_needs_item_delete_permission_for_delete_action(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name_ar' => 'تصنيف', 'name_en' => 'Category', 'slug' => 'category']);
        $item = Item::create(['title' => 'Test item', 'description' => 'Description', 'type' => 'lost', 'status' => 'active', 'user_id' => $user->id, 'category_id' => $category->id]);
        $report = Report::create(['user_id' => $user->id, 'reportable_type' => Item::class, 'reportable_id' => $item->id, 'reason' => 'spam', 'status' => 'pending']);
        $role = $this->signIn(['reports.view', 'reports.update', 'items.update']);
        $this->get(route('admin.reports.show', $report))->assertOk()
            ->assertSee('value="hide_item"', false)->assertSee('value="dismiss"', false)
            ->assertDontSee('value="delete_item"', false);
        $this->post(route('admin.reports.action', $report), ['action' => 'delete_item'])->assertForbidden();
        $role->abilities()->create(['ability' => 'items.delete', 'type' => 'allow']);
        $this->get(route('admin.reports.show', $report))->assertOk()->assertSee('value="delete_item"', false);
    }

    public function test_overview_links_follow_section_permissions(): void
    {
        $this->signIn(['items.view']);
        $html = view('admin.dashboard', [
            'stats' => array_fill_keys(['users', 'items', 'resolved', 'reports', 'pending_reports', 'lost', 'found'], 0),
            'monthlyItems' => collect(), 'categoryStats' => collect(),
        ])->render();
        $this->assertStringContainsString('href="'.route('admin.items.index').'"', $html);
        foreach (['admin.users.index', 'admin.reports.index', 'admin.categories.create', 'admin.site-reports.index'] as $route) {
            $this->assertStringNotContainsString('href="'.route($route), $html);
        }
    }
}
