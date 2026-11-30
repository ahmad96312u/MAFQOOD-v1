<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Tests\TestCase;

class ProjectStructureTest extends TestCase
{
    use RefreshDatabase;

    public function test_registered_controller_actions_remain_resolvable(): void
    {
        foreach (Route::getRoutes() as $route) {
            if ($route->getAction('uses') instanceof \Closure) {
                continue;
            }
            if ($controller = $route->getControllerClass()) {
                [, $method] = Str::parseCallback($route->getAction('uses'), '__invoke');
                $this->assertTrue(class_exists($controller), $route->uri());
                $this->assertTrue(method_exists($controller, $method), $route->uri());
            }
        }
    }

    public function test_category_create_and_update_preserve_defaults_and_reject_invalid_data(): void
    {
        $admin = Admin::create(['name' => 'Root', 'email' => 'structure@example.test', 'password' => 'password', 'super_admin' => true]);
        $this->actingAs($admin, 'admin');
        $this->post(route('admin.categories.store'), ['name_ar' => 'تصنيف جديد'])->assertRedirect(route('admin.categories.index'));
        $category = Category::firstOrFail();
        $this->assertSame('تصنيف جديد', $category->name_en);
        $this->assertFalse((bool) $category->is_active);
        $this->assertSame(0, (int) $category->sort_order);
        $this->put(route('admin.categories.update', $category), ['name_ar' => 'تعديل', 'is_active' => '1'])->assertRedirect(route('admin.categories.index'));
        $this->assertSame('تصنيف جديد', $category->fresh()->name_en);
        $this->assertTrue((bool) $category->fresh()->is_active);
        $this->postJson(route('admin.categories.store'), ['name_ar' => '', 'sort_order' => -1])->assertUnprocessable()->assertJsonValidationErrors(['name_ar', 'sort_order']);
    }

    public function test_profile_and_password_updates_keep_existing_validation_and_protected_fields(): void
    {
        $user = User::factory()->create(['password' => 'old-password']);
        $this->actingAs($user);
        $this->putJson(route('profile.update'), ['name' => 'Updated', 'email' => 'changed@example.test', 'is_active' => false])->assertRedirect();
        $this->assertSame('Updated', $user->fresh()->name);
        $this->assertSame($user->email, $user->fresh()->email);
        $this->assertTrue($user->fresh()->is_active);
        $this->putJson(route('profile.update'), ['name' => ''])->assertUnprocessable()->assertJsonValidationErrors('name');
        $this->putJson(route('profile.password'), ['current_password' => 'wrong', 'password' => 'new-password', 'password_confirmation' => 'new-password'])->assertUnprocessable()->assertJsonValidationErrors('current_password');
        $this->put(route('profile.password'), ['current_password' => 'old-password', 'password' => 'new-password', 'password_confirmation' => 'new-password'])->assertRedirect();
        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
    }
}
