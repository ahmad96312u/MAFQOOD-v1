<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Item;
use App\Models\Report;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdminPermissionMatrixTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_registered_admin_actions_have_implementations(): void
    {
        foreach (Route::getRoutes() as $route) {
            if (str_starts_with($route->uri(), 'admin') && $route->getControllerClass()) {
                $this->assertTrue(method_exists($route->getControllerClass(), $route->getActionMethod()), $route->uri());
            }
        }
    }

    public function test_account_with_no_permissions_is_denied_every_protected_section_and_mutation(): void
    {
        $admin = Admin::create(['name' => 'Staff', 'email' => 'matrix@example.test', 'password' => bcrypt('password')]);
        $user = User::factory()->create();
        $category = Category::create(['name_ar' => 'تصنيف', 'name_en' => 'Category', 'slug' => 'test']);
        $item = Item::create(['user_id' => $user->id, 'category_id' => $category->id, 'title' => 'Item', 'description' => 'Description', 'type' => 'lost', 'status' => 'active']);
        $report = Report::create(['user_id' => $user->id, 'reportable_type' => Item::class, 'reportable_id' => $item->id, 'reason' => 'spam']);
        $role = Role::create(['name' => 'Empty']);
        $this->actingAs($admin, 'admin')->withoutVite();
        foreach (['/admin/users', "/admin/users/{$user->id}/edit", '/admin/items', "/admin/items/{$item->id}", "/admin/items/{$item->id}/edit", '/admin/categories', '/admin/categories/create', "/admin/categories/{$category->id}/edit", '/admin/admins', '/admin/admins/create', "/admin/admins/{$admin->id}", "/admin/admins/{$admin->id}/edit", '/admin/roles', '/admin/roles/create', "/admin/roles/{$role->id}/edit", '/admin/roles/users', '/admin/reports', "/admin/reports/{$report->id}", '/admin/site-reports', '/admin/site-reports/export'] as $url) {
            $this->get($url)->assertForbidden();
        }
        foreach ([['PUT', "/admin/users/{$user->id}"], ['DELETE', "/admin/users/{$user->id}"], ['PATCH', "/admin/users/{$user->id}/toggle"], ['PUT', "/admin/items/{$item->id}"], ['DELETE', "/admin/items/{$item->id}"], ['PATCH', "/admin/items/{$item->id}/status"], ['POST', '/admin/categories'], ['PUT', "/admin/categories/{$category->id}"], ['DELETE', "/admin/categories/{$category->id}"], ['POST', '/admin/admins'], ['PUT', "/admin/admins/{$admin->id}"], ['DELETE', "/admin/admins/{$admin->id}"], ['POST', '/admin/roles'], ['PUT', "/admin/roles/{$role->id}"], ['DELETE', "/admin/roles/{$role->id}"], ['PUT', "/admin/roles/users/{$admin->id}"], ['PUT', "/admin/reports/{$report->id}"], ['POST', "/admin/reports/{$report->id}/action"]] as [$method, $url]) {
            $this->call($method, $url)->assertForbidden();
        }
    }

    public function test_super_admin_can_open_all_registered_admin_pages(): void
    {
        $admin = Admin::create(['name' => 'Root', 'email' => 'root@example.test', 'password' => bcrypt('password'), 'super_admin' => true]);
        $user = User::factory()->create();
        $role = Role::create(['name' => 'Role']);
        $this->actingAs($admin, 'admin')->withoutVite();
        foreach (['/admin/dashboard', '/admin/admins', '/admin/admins/create', "/admin/admins/{$admin->id}", "/admin/admins/{$admin->id}/edit", '/admin/categories', '/admin/categories/create', '/admin/items', '/admin/users', "/admin/users/{$user->id}/edit", '/admin/roles', '/admin/roles/create', "/admin/roles/{$role->id}/edit", '/admin/roles/users', '/admin/reports', '/admin/site-reports'] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
