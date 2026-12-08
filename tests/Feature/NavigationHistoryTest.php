<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavigationHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_explicit_language_selection_survives_old_urls_and_keeps_query_parameters(): void
    {
        $this->withoutVite()->get('/ar')->assertOk();
        $this->from(url('/ar/items?q=keys'))->get('/multira/switch/en')->assertRedirect('/en/items?q=keys')
            ->assertSessionHas('preferred_locale', 'en');
        $this->get('/ar/items?q=keys')->assertRedirect('/en/items?q=keys');
        $this->get('/ar')->assertRedirect('/en');
        $this->get('/en/items?q=keys')->assertOk()->assertSee('lang="en" dir="ltr"', false);
        $this->from(url('/en/items?q=keys'))->get('/multira/switch/ar')->assertRedirect('/ar/items?q=keys');
        $this->get('/en/items?q=keys')->assertRedirect('/ar/items?q=keys');
    }

    public function test_explicit_public_language_does_not_change_admin_language(): void
    {
        $this->withoutVite()->withSession(['preferred_locale' => 'en', 'locale' => 'en', 'admin_locale' => 'ar']);
        $this->get('/admin/login')->assertOk()->assertSee('lang="ar" dir="rtl"', false);
        $this->get('/ar/categories')->assertRedirect('/en/categories');
        $this->get('/en/categories')->assertOk()->assertSee('lang="en" dir="ltr"', false);
    }

    public function test_signed_in_user_returning_to_login_or_registration_goes_home(): void
    {
        $this->actingAs(User::factory()->create(), 'web')->withSession(['locale' => 'en', 'preferred_locale' => 'en']);
        $this->get('/login')->assertRedirect(route('home', ['site_locale' => 'en']));
        $this->get('/register')->assertRedirect(route('home', ['site_locale' => 'en']));
        $this->assertAuthenticated('web');
    }

    public function test_signed_in_admin_returning_to_admin_login_goes_home(): void
    {
        $admin = Admin::create(['name' => 'Root', 'email' => 'history@example.test', 'password' => 'password', 'super_admin' => true]);
        $this->actingAs($admin, 'admin')->get('/admin/login')->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($admin, 'admin');
    }

    public function test_guest_auth_forms_are_not_cached_and_can_revalidate_on_history_restore(): void
    {
        $this->withoutVite();
        foreach (['/login', '/register', '/admin/login'] as $url) {
            $response = $this->get($url)->assertOk()->assertSee('data-auth-entry', false);
            $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        }
    }
}
