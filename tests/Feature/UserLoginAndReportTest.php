<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserLoginAndReportTest extends TestCase
{
    use RefreshDatabase;

    private function user(): User
    {
        return User::factory()->create(['password' => 'password']);
    }

    private function item(): Item
    {
        return Item::create([
            'user_id' => $this->user()->id,
            'category_id' => Category::create(['slug' => 'audit', 'name' => 'فئة'])->id,
            'title' => 'An item for reporting', 'description' => 'A detailed item description for testing.',
            'type' => 'lost', 'status' => 'active',
        ]);
    }

    public function test_public_login_ignores_a_saved_admin_destination(): void
    {
        $user = $this->user();
        $this->get('/admin/items')->assertRedirect(route('admin.login'));
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user, 'web');
        $this->assertGuest('admin');
        $this->withoutVite()->get(route('dashboard'))->assertOk();
    }

    public function test_public_login_defaults_to_the_localized_dashboard(): void
    {
        $user = $this->user();
        $this->withSession(['locale' => 'en'])->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard', ['site_locale' => 'en']));
    }

    public function test_public_login_preserves_a_valid_user_destination(): void
    {
        $user = $this->user();
        $destination = route('profile.edit', ['site_locale' => 'en']);
        $this->withSession(['locale' => 'en', 'url.intended' => $destination])
            ->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect($destination);
    }

    public function test_public_login_rejects_external_and_missing_destinations(): void
    {
        $user = $this->user();
        foreach (['https://external.example/admin', '/dashboard', '/ar/admin/dashboard'] as $destination) {
            $this->withSession(['url.intended' => $destination])
                ->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect(route('dashboard'));
            $this->post('/logout');
        }
    }

    public function test_json_login_keeps_its_response_contract(): void
    {
        $user = $this->user();
        $this->postJson('/login', ['email' => $user->email, 'password' => 'password'])->assertOk()->assertExactJson(['two_factor' => false]);
    }

    public function test_reviewed_complaint_is_read_only_and_resubmission_cannot_change_it(): void
    {
        $item = $this->item();
        $reporter = $this->user();
        $report = Report::create(['user_id' => $reporter->id, 'reportable_type' => Item::class, 'reportable_id' => $item->id,
            'reason' => 'spam', 'details' => 'Original complaint', 'status' => 'reviewed',
            'admin_note' => 'Private moderator reply', 'reviewed_at' => now()]);
        $this->actingAs($reporter)->withoutVite();
        $this->get(route('reports.create', $item))->assertOk()->assertSee('Original complaint')->assertSee('Private moderator reply')
            ->assertDontSee('action="'.route('reports.store', $item).'"', false);
        $this->post(route('reports.store', $item), ['reason' => 'other', 'details' => 'Changed complaint', 'status' => 'pending', 'admin_note' => 'Forged reply'])
            ->assertSessionHas('error');
        $this->assertSame('Original complaint', $report->fresh()->details);
        $this->assertSame('reviewed', $report->fresh()->status);
        $this->assertSame('Private moderator reply', $report->fresh()->admin_note);
        $this->assertDatabaseCount('reports', 1);
    }

    public function test_other_users_cannot_see_a_reporters_complaint_or_moderator_reply(): void
    {
        $item = $this->item();
        Report::create(['user_id' => $this->user()->id, 'reportable_type' => Item::class, 'reportable_id' => $item->id,
            'reason' => 'spam', 'details' => 'Private complaint text', 'status' => 'accepted', 'admin_note' => 'Private moderator reply']);
        $this->actingAs($this->user())->withoutVite()->get(route('reports.create', $item))->assertOk()
            ->assertDontSee('Private complaint text')->assertDontSee('Private moderator reply')
            ->assertSee('action="'.route('reports.store', $item).'"', false);
    }

    public function test_complaint_cannot_be_replaced_or_changed_through_admin_routes_in_any_review_state(): void
    {
        $item = $this->item();
        $reporter = $this->user();
        $report = Report::create(['user_id' => $reporter->id, 'reportable_type' => Item::class, 'reportable_id' => $item->id,
            'reason' => 'spam', 'details' => 'Original complaint']);
        $this->actingAs($reporter)->withoutVite();
        foreach (['pending', 'reviewed', 'accepted', 'rejected'] as $status) {
            $report->update(['status' => $status]);
            $this->post(route('reports.store', $item), ['reason' => 'other', 'details' => 'Replacement'])->assertSessionHas('error');
            $this->assertSame('Original complaint', $report->fresh()->details);
            $this->assertSame($status, $report->fresh()->status);
            $this->assertDatabaseCount('reports', 1);
        }
        $this->put(route('admin.reports.update', $report), ['status' => 'pending', 'admin_note' => 'Forged reply'])->assertRedirect(route('admin.login'));
        $this->assertNull($report->fresh()->admin_note);
    }

    public function test_moderator_reply_is_escaped_in_the_read_only_page(): void
    {
        $item = $this->item();
        $reporter = $this->user();
        $reply = '<script>alert("reply")</script>';
        Report::create(['user_id' => $reporter->id, 'reportable_type' => Item::class, 'reportable_id' => $item->id,
            'reason' => 'spam', 'status' => 'reviewed', 'admin_note' => $reply]);
        $this->actingAs($reporter)->withoutVite()->get(route('reports.create', $item))->assertOk()
            ->assertSee($reply)->assertDontSee($reply, false)->assertHeader('Cache-Control', 'no-store, private');
    }
}
