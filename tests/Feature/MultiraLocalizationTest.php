<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Item;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MultiraLocalizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $source = lang_path();
        Storage::fake('multira-tests');
        $this->app->useLangPath(Storage::disk('multira-tests')->path(''));
        File::copyDirectory($source, lang_path());
        $this->withoutVite();
    }

    public function test_both_locale_routes_work_in_one_application_and_keep_private_urls_stable(): void
    {
        $this->get('/ar')->assertOk()->assertSee('lang="ar" dir="rtl"', false);
        $this->get('/en')->assertOk()->assertSee('lang="en" dir="ltr"', false)->assertSee('Find an item')->assertSee('closer than you think');
        $this->get('/ar/items')->assertOk()->assertSee('تصفّح البلاغات');
        $this->get('/en/items')->assertOk()->assertSee('Browse reports');
        $this->get('/en/faq')->assertOk()->assertSee('Is the platform free?');
        $this->get('/en/how-it-works')->assertOk()->assertSee('Four simple steps');
        $this->get('/en/privacy')->assertOk()->assertSee('Information we collect');
        $this->assertSame('/admin/login', parse_url(route('admin.login'), PHP_URL_PATH));
        $this->assertSame('/login', parse_url(route('login'), PHP_URL_PATH));
        $this->assertSame('/profile', parse_url(route('profile.edit'), PHP_URL_PATH));
        $this->get('/fr')->assertNotFound();
    }

    public function test_old_links_redirect_and_switcher_preserves_public_path_and_query(): void
    {
        $this->get('/')->assertRedirect('/ar');
        $this->get('/items?q=phone')->assertRedirect('/ar/items?q=phone');
        $this->from('http://localhost:8000/ar/items?q=phone')->get('/multira/switch/en')->assertRedirect('/en/items?q=phone');
        $this->from('http://localhost:8000/profile')->get('/multira/switch/ar')->assertRedirect('/profile');
        $this->from('https://external.example/private')->get('/multira/switch/en')->assertRedirect('/en');
    }

    public function test_dynamic_translation_uses_multira_json_and_is_permission_protected(): void
    {
        $category = Category::create(['slug' => 'keys', 'name_ar' => 'مفاتيح', 'name_en' => 'Keys']);
        $url = route('multira.translations.update', ['group' => 'categories', 'field' => 'name_ar']);
        $data = ['locale' => 'en', 'name_ar' => $category->name_ar, 'name_ar_translations' => ['en' => 'Translated keys']];
        $this->post($url, $data)->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create(), 'web')->post($url, $data)->assertRedirect('/admin/login');
        $admin = Admin::create(['name' => 'Staff', 'email' => 'translation@example.test', 'password' => 'password']);
        $this->actingAs($admin, 'admin')->post($url, $data)->assertForbidden();
        $role = Role::createWithAbilities(['name' => 'Translator', 'abilities' => ['categories.update' => 'allow']]);
        $admin->roles()->attach($role);
        $this->post($url, $data)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame('Translated keys', json_decode(File::get(lang_path('en.json')), true)['مفاتيح']);
        $this->assertSame('Translated keys', $category->getTranslation('name_ar', 'en'));
        $this->get('/en/categories')->assertOk()->assertSee('Translated keys');
        $this->get('/en/categories/keys')->assertOk()->assertSee('Translated keys');
        $this->post(route('multira.translations.destroy', ['group' => 'categories', 'field' => 'name_ar']), $data)->assertRedirect();
        $this->assertSame('مفاتيح', $category->getTranslation('name_ar', 'en'));
    }

    public function test_category_translator_cannot_translate_items_or_private_fields(): void
    {
        $admin = Admin::create(['name' => 'Staff', 'email' => 'limited@example.test', 'password' => 'password']);
        $role = Role::createWithAbilities(['name' => 'Categories', 'abilities' => ['categories.update' => 'allow']]);
        $admin->roles()->attach($role);
        $this->actingAs($admin, 'admin')->post(route('multira.translations.update', ['group' => 'items', 'field' => 'title']), [])->assertForbidden();
        $this->post(route('multira.translations.update', ['group' => 'users', 'field' => 'name']), [])->assertNotFound();
        $this->post('/multira/translations/categories/name_ar', [])->assertNotFound();
    }

    public function test_translated_item_title_does_not_change_ownership_question(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['slug' => 'phone', 'name_ar' => 'هاتف', 'name_en' => 'Phone']);
        $item = Item::create(['user_id' => $user->id, 'category_id' => $category->id, 'title' => 'هاتف موجود', 'description' => 'وصف الغرض', 'type' => 'found', 'status' => 'active', 'verification_question' => 'ما العلامة الخاصة؟']);
        $item->addTranslationToJson($item->title, 'en', 'Found phone');
        $this->get('/en/items/'.$item->id)->assertOk()->assertSee('Found phone');
        $this->assertSame('ما العلامة الخاصة؟', $item->fresh()->verification_question);
    }
}
