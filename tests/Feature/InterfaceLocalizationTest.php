<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use App\Support\NotificationText;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class InterfaceLocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_auth_pages_use_the_selected_language(): void
    {
        $this->withoutVite()->withSession(['locale' => 'en']);
        $this->get('/login')->assertOk()->assertSee('Log in')->assertSee('Email address')->assertSee('data-language-switcher', false);
        $this->get('/register')->assertOk()->assertSee("Father's name")->assertSee('Date of birth')->assertSee('Profile photo');
        $this->get('/forgot-password')->assertOk()->assertSee('Send recovery link');
        $this->get('/reset-password/test-token?email=member@example.test')->assertOk()->assertSee('Enter your new password');
        $this->get('/en/missing-page')->assertNotFound()->assertSee('lang="en" dir="ltr"', false)->assertSee('Page not found');
    }

    public function test_admin_language_is_selected_at_login_and_independent_of_public_language(): void
    {
        $this->withoutVite()->withSession(['locale' => 'ar']);
        $this->get('/admin/login/language/en')->assertRedirect('/admin/login')->assertSessionHas('admin_locale', 'en');
        $this->get('/admin/login')->assertOk()->assertSee('Luqya Al-Sham admin login')->assertSee('data-language-switcher', false);
        $admin = Admin::create(['name' => 'Root', 'email' => 'language@example.test', 'password' => 'password', 'super_admin' => true]);
        $this->post('/admin/login', ['email' => $admin->email, 'password' => 'password'])->assertRedirect('/admin/dashboard');
        $this->get('/admin/dashboard')->assertOk()->assertSee('Overview')->assertSee('Site reports')->assertDontSee('data-language-switcher', false);
        $this->get('/admin/login/language/ar')->assertRedirect('/admin/dashboard')->assertSessionHas('admin_locale', 'en');
        $this->get('/ar')->assertOk()->assertSee('lang="ar" dir="rtl"', false);
    }

    public function test_admin_resource_pages_and_permission_labels_are_english(): void
    {
        $admin = Admin::create(['name' => 'Root', 'email' => 'pages@example.test', 'password' => 'password', 'super_admin' => true]);
        $this->actingAs($admin, 'admin')->withoutVite()->withSession(['admin_locale' => 'en']);
        foreach (['/admin/admins/create' => 'Employee name', '/admin/categories/create' => 'Arabic name', '/admin/users' => 'Users', '/admin/items' => 'Items', '/admin/reports' => 'Reports', '/admin/site-reports' => 'Site reports', '/admin/roles/create' => 'View Roles'] as $url => $text) {
            $this->get($url)->assertOk()->assertSee($text)->assertSee('lang="en" dir="ltr"', false)->assertDontSee('data-language-switcher', false);
        }
    }

    public function test_private_user_pages_and_report_form_are_english(): void
    {
        $this->actingAs(User::factory()->create(), 'web')->withoutVite()->withSession(['locale' => 'en']);
        foreach (['/en/dashboard' => 'All your reports in one place.', '/en/profile' => 'Personal information', '/en/conversations' => 'Your messages', '/en/notifications' => 'Notifications', '/en/items/create' => 'Tell us about the item'] as $url => $text) {
            $this->get($url)->assertOk()->assertSee($text);
        }
    }

    public function test_translation_catalogs_have_matching_keys_and_no_missing_references(): void
    {
        $arabic = require lang_path('ar/interface.php');
        $english = require lang_path('en/interface.php');
        $this->assertSame(array_keys($arabic), array_keys($english));
        foreach (File::allFiles(resource_path('views')) as $file) {
            preg_match_all('/interface\.([a-z0-9_]+)/', $file->getContents(), $matches);
            foreach ($matches[1] as $key) {
                $this->assertArrayHasKey($key, $english, $file->getPathname());
            }
        }
    }

    public function test_notification_labels_translate_without_changing_user_messages(): void
    {
        app()->setLocale('en');
        $this->assertSame('Accepted', NotificationText::body(['type' => 'report_status', 'status' => 'accepted']));
        $body = NotificationText::body(['type' => 'ownership_claim', 'body' => 'تم قبول إثبات الملكية. يمكنك الآن التواصل من صفحة البلاغ.']);
        $this->assertStringContainsString('Your ownership claim was approved', $body);
        $this->assertSame('رسالة كتبها المستخدم', NotificationText::body(['type' => 'new_message', 'body' => 'رسالة كتبها المستخدم']));
    }
}
