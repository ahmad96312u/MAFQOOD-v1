<?php

namespace Tests\Feature;

use App\Actions\Profile\SaveUserProfile;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Conversation;
use App\Models\Item;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiteAuditRegressionTest extends TestCase
{
    use RefreshDatabase;

    private function item(User $owner, array $attributes = []): Item
    {
        $category = Category::firstOrCreate(['slug' => 'audit'], ['name_ar' => 'تدقيق', 'name_en' => 'Audit']);

        return Item::create(array_replace(['user_id' => $owner->id, 'category_id' => $category->id, 'title' => 'Audit item title', 'description' => 'A detailed description of an item for this audit.', 'type' => 'lost', 'status' => 'active'], $attributes));
    }

    public function test_disabled_public_session_cannot_write_and_does_not_disable_admin_session(): void
    {
        $user = User::factory()->create(['is_active' => false]);
        $admin = Admin::create(['name' => 'Root', 'email' => 'audit@example.test', 'password' => 'password', 'super_admin' => true]);
        $this->actingAs($admin, 'admin')->actingAs($user, 'web');
        $this->putJson('/profile', ['name' => 'Changed'])->assertForbidden();
        $this->assertGuest('web');
        $this->assertAuthenticatedAs($admin, 'admin');
        $this->assertNotSame('Changed', $user->fresh()->name);
    }

    public function test_owner_cannot_unhide_moderated_item_or_set_moderation_status(): void
    {
        $owner = User::factory()->create();
        $item = $this->item($owner, ['status' => 'hidden']);
        $this->actingAs($owner)->patch(route('items.status', $item), ['status' => 'active'])->assertForbidden();
        $this->assertSame('hidden', $item->fresh()->status);
        $item->update(['status' => 'active']);
        $this->patch(route('items.status', $item), ['status' => 'hidden'])->assertSessionHasErrors('status');
    }

    public function test_report_endpoints_do_not_disclose_hidden_items_to_other_users(): void
    {
        [$owner, $stranger] = User::factory()->count(2)->create()->all();
        $item = $this->item($owner, ['status' => 'hidden']);
        $this->actingAs($stranger)->withoutVite();
        $this->get(route('reports.create', $item))->assertForbidden()->assertDontSee($item->title);
        $this->post(route('reports.store', $item), ['reason' => 'spam'])->assertForbidden();
        $this->assertDatabaseCount('reports', 0);
    }

    public function test_conversation_scope_does_not_escape_other_query_constraints(): void
    {
        [$owner, $sender] = User::factory()->count(2)->create()->all();
        $first = $this->item($owner);
        $second = $this->item($owner);
        Conversation::create(['item_id' => $second->id, 'sender_id' => $sender->id, 'receiver_id' => $owner->id]);
        $this->assertSame(0, Conversation::where('item_id', $first->id)->forUser($owner->id)->count());
    }

    public function test_hidden_item_contact_is_blocked_even_for_existing_conversation(): void
    {
        [$owner, $sender] = User::factory()->count(2)->create()->all();
        $item = $this->item($owner, ['status' => 'hidden']);
        $conversation = Conversation::create(['item_id' => $item->id, 'sender_id' => $sender->id, 'receiver_id' => $owner->id]);
        $this->actingAs($sender)->get(route('conversations.show', $conversation))->assertForbidden();
        $this->post(route('messages.store', $conversation), ['body' => 'Hidden contact'])->assertForbidden();
    }

    public function test_failed_item_upload_database_write_removes_new_files_and_rolls_back_item(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create();
        $category = Category::create(['slug' => 'upload', 'name_ar' => 'رفع', 'name_en' => 'Upload']);
        Event::listen('eloquent.creating: App\\Models\\ItemImage', function () {
            throw new \RuntimeException('Simulated database failure');
        });
        $this->actingAs($owner)->post(route('items.store'), [
            'title' => 'Upload rollback test', 'description' => 'A description long enough to validate the upload.',
            'type' => 'lost', 'category_id' => $category->id, 'images' => [UploadedFile::fake()->image('photo.jpg')],
        ])->assertServerError();
        $this->assertDatabaseCount('items', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_deleting_one_item_does_not_erase_shared_translation(): void
    {
        Storage::fake('audit-lang');
        $this->app->useLangPath(Storage::disk('audit-lang')->path(''));
        $owner = User::factory()->create();
        $first = $this->item($owner, ['title' => 'عنوان مشترك']);
        $second = $this->item($owner, ['title' => 'عنوان مشترك']);
        $first->addTranslationToJson($first->title, 'en', 'Shared title');
        $first->delete();
        $this->assertSame('Shared title', $second->getTranslation('title', 'en'));
    }

    public function test_avatar_fallback_does_not_send_user_name_to_external_service(): void
    {
        $user = User::factory()->make(['name' => 'Private Name']);
        $this->assertStringStartsWith(url('/'), $user->avatarUrl());
        $this->assertStringNotContainsString('Private', $user->avatarUrl());
    }

    public function test_failed_profile_update_keeps_old_photo_and_removes_replacement(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('avatars/old.jpg', 'old photo');
        $user = User::factory()->create(['avatar' => 'avatars/old.jpg']);
        Event::listen('eloquent.updating: App\\Models\\User', function () {
            throw new \RuntimeException('Simulated profile failure');
        });
        try {
            app(SaveUserProfile::class)->save($user, ['name' => 'Changed'], UploadedFile::fake()->image('new.jpg'));
            $this->fail('Expected profile failure');
        } catch (\RuntimeException $exception) {
            $this->assertSame('Simulated profile failure', $exception->getMessage());
        }
        $this->assertSame(['avatars/old.jpg'], Storage::disk('public')->allFiles());
        $this->assertSame('avatars/old.jpg', $user->fresh()->avatar);
    }

    public function test_conversation_history_is_bounded_and_older_pages_do_not_poll_latest_messages(): void
    {
        [$owner, $sender] = User::factory()->count(2)->create()->all();
        $conversation = Conversation::create(['item_id' => $this->item($owner)->id, 'sender_id' => $sender->id, 'receiver_id' => $owner->id]);
        for ($i = 1; $i <= 55; $i++) {
            $conversation->messages()->create(['sender_id' => $sender->id, 'body' => 'Audit message '.$i]);
        }
        $this->actingAs($owner)->withoutVite();
        $this->get(route('conversations.show', $conversation))->assertOk()
            ->assertViewHas('messages', fn ($messages) => $messages->count() === 50 && $messages->first()->body === 'Audit message 6')
            ->assertSee('data-chat-live="true"', false);
        $this->get(route('conversations.show', [$conversation, 'page' => 2]))->assertOk()
            ->assertViewHas('messages', fn ($messages) => $messages->count() === 5 && $messages->first()->body === 'Audit message 1')
            ->assertSee('data-chat-live="false"', false);
    }

    public function test_registration_requests_are_rate_limited_before_validation(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/register', [])->assertUnprocessable();
        }
        $this->postJson('/register', [])->assertTooManyRequests();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_demo_seeders_do_not_create_accounts_in_production(): void
    {
        $this->app->detectEnvironment(fn () => 'production');
        app(AdminSeeder::class)->run();
        app(UserSeeder::class)->run();
        $this->assertDatabaseCount('admins', 0);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_related_items_are_eager_loaded_and_titles_are_escaped(): void
    {
        $owner = User::factory()->create();
        $item = $this->item($owner, ['title' => '<script>alert("audit")</script>']);
        $this->item($owner);
        $this->withoutVite()->get(route('items.show', $item))->assertOk()
            ->assertDontSee($item->title, false)
            ->assertSee($item->title)
            ->assertViewHas('related', fn ($related) => $related->isNotEmpty() && $related->every(fn ($item) => $item->relationLoaded('images') && $item->relationLoaded('region')));
    }
}
