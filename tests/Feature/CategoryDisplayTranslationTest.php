<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryDisplayTranslationTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_categories_have_english_translations(): void
    {
        $this->seed(CategorySeeder::class);
        $this->assertDatabaseCount('categories', 13);
        foreach (Category::all() as $category) {
            $this->assertTrue($category->hasTranslationFor('name', 'en'), $category->slug);
            $this->assertNotSame($category->name, $category->translatedName('en'));
            $this->assertSame($category->name, $category->translatedName('ar'));
        }
    }

    public function test_public_category_names_follow_the_page_language(): void
    {
        $category = Category::create(['slug' => 'wallets', 'name' => 'المحافظ', 'is_active' => true]);
        $this->withoutVite();
        foreach (['/en', '/en/categories', '/en/categories/wallets'] as $url) {
            $this->get($url)->assertOk()->assertSee('Wallets')->assertDontSee('المحافظ');
        }
        $this->get('/ar/categories/wallets')->assertOk()->assertSee('المحافظ');
    }

    public function test_admin_item_category_names_follow_the_admin_language(): void
    {
        $category = Category::create(['slug' => 'wallets', 'name' => 'المحافظ', 'is_active' => true]);
        $item = Item::create(['user_id' => User::factory()->create()->id, 'category_id' => $category->id,
            'title' => 'An item', 'description' => 'Description of an item', 'type' => 'lost', 'status' => 'active']);
        $admin = Admin::create(['name' => 'Root', 'email' => 'translation@example.test', 'password' => 'password', 'super_admin' => true]);
        $this->actingAs($admin, 'admin')->withSession(['admin_locale' => 'en'])->withoutVite();
        foreach (['admin.items.index', 'admin.items.show', 'admin.items.edit'] as $route) {
            $this->get(route($route, $route === 'admin.items.index' ? [] : [$item]))->assertOk()->assertSee('Wallets')->assertDontSee('المحافظ');
        }
    }
}
