<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Conversation;
use App\Models\Item;
use App\Models\OwnershipClaim;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OwnershipVerificationTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    private User $claimant;

    private User $stranger;

    private Item $item;

    protected function setUp(): void
    {
        parent::setUp();
        [$this->owner, $this->claimant, $this->stranger] = User::factory()->count(3)->create()->all();
        $category = Category::create(['slug' => 'phone', 'name_ar' => 'هاتف', 'name_en' => 'Phone']);
        $this->item = Item::create([
            'user_id' => $this->owner->id, 'category_id' => $category->id,
            'type' => 'found', 'status' => 'active', 'title' => 'هاتف مفقود تجريبي',
            'description' => 'وصف عام للهاتف الموجود دون كشف العلامة الخاصة.',
            'verification_question' => 'ما العلامة داخل الغطاء؟', 'whatsapp_phone' => '+963900000001',
        ]);
    }

    private function submit(): OwnershipClaim
    {
        $this->actingAs($this->claimant)->post(route('ownership-claims.store', $this->item), ['answer' => 'علامة خاصة لا يراها الآخرون'])->assertRedirect();

        return OwnershipClaim::firstOrFail();
    }

    private function approve(OwnershipClaim $claim): void
    {
        $this->actingAs($this->owner)->patch(route('ownership-claims.decide', $claim), ['decision' => 'approve'])->assertRedirect();
    }

    public function test_pending_claim_blocks_all_contact_and_keeps_answers_private(): void
    {
        $claim = $this->submit();
        $this->assertSame('pending', $claim->status);
        $this->post(route('conversations.store'), ['item_id' => $this->item->id, 'body' => 'رسالة قبل الموافقة'])->assertForbidden();
        $this->get(route('items.whatsapp', $this->item))->assertForbidden();
        $this->get(route('ownership-claims.index', $this->item))->assertForbidden();
        $this->patch(route('ownership-claims.decide', $claim), ['decision' => 'approve'])->assertForbidden();
        $this->actingAs($this->stranger)->get(route('items.show', $this->item))
            ->assertOk()->assertDontSee($claim->answer)->assertDontSee('+963900000001');
        $this->assertDatabaseCount('conversations', 0);
    }

    public function test_only_an_approved_claimant_can_chat_and_open_prefilled_whatsapp(): void
    {
        $claim = $this->submit();
        $this->actingAs($this->owner)->get(route('ownership-claims.index', $this->item))->assertOk()->assertSee($claim->answer);
        $this->get(route('notifications.index'))->assertOk()->assertSee('عرض الطلب');
        $this->approve($claim);
        $this->actingAs($this->claimant)->post(route('conversations.store'), ['item_id' => $this->item->id, 'body' => 'مرحباً لاستلام الغرض'])->assertRedirect();
        $conversation = Conversation::firstOrFail();
        $this->get(route('conversations.show', $conversation))->assertOk();
        $this->post(route('messages.store', $conversation), ['body' => 'شكراً لك'])->assertRedirect();
        $redirect = $this->get(route('items.whatsapp', $this->item));
        $redirect->assertRedirect();
        $url = $redirect->headers->get('Location');
        $this->assertStringStartsWith('https://wa.me/963900000001?text=', $url);
        $this->assertStringContainsString($this->item->title, rawurldecode($url));
        $this->actingAs($this->stranger)->get(route('items.whatsapp', $this->item))->assertForbidden();
        $this->post(route('messages.store', $conversation), ['body' => 'رسالة غير مصرح بها'])->assertForbidden();
    }

    public function test_rejection_blocks_existing_conversation_routes_and_lists_for_both_participants(): void
    {
        $claim = $this->submit();
        $this->actingAs($this->owner)->patch(route('ownership-claims.decide', $claim), ['decision' => 'reject'])->assertRedirect();
        $conversation = Conversation::create(['item_id' => $this->item->id, 'sender_id' => $this->claimant->id, 'receiver_id' => $this->owner->id]);
        foreach ([$this->owner, $this->claimant] as $user) {
            $this->actingAs($user)->get(route('conversations.show', $conversation))->assertForbidden();
            $this->post(route('messages.store', $conversation), ['body' => 'تجاوز التحقق'])->assertForbidden();
            $this->get(route('conversations.index'))->assertOk()->assertDontSee(route('conversations.show', $conversation));
        }
        $this->assertDatabaseCount('messages', 0);
    }

    public function test_changing_question_invalidates_old_approval_and_allows_new_submission(): void
    {
        $claim = $this->submit();
        $this->approve($claim);
        $this->item->update(['verification_question' => 'ما لون العلامة الداخلية؟']);
        $this->actingAs($this->claimant)->get(route('items.whatsapp', $this->item))->assertForbidden();
        $this->post(route('ownership-claims.store', $this->item), ['answer' => 'العلامة الداخلية لونها أزرق'])->assertRedirect();
        $this->assertSame('pending', $claim->fresh()->status);
        $this->assertSame($this->item->verification_question, $claim->fresh()->question);
        $this->assertDatabaseCount('ownership_claims', 1);
    }

    public function test_duplicate_pending_claim_cannot_replace_answer_or_choose_status(): void
    {
        $claim = $this->submit();
        $this->post(route('ownership-claims.store', $this->item), ['answer' => 'إجابة بديلة', 'status' => 'approved'])->assertSessionHasErrors('answer');
        $this->assertSame('pending', $claim->fresh()->status);
        $this->assertSame($claim->answer, $claim->fresh()->answer);
    }

    public function test_guests_and_the_item_owner_cannot_submit_claims(): void
    {
        $this->post(route('ownership-claims.store', $this->item), ['answer' => 'جواب تجريبي'])->assertRedirect(route('login'));
        $this->actingAs($this->owner)->post(route('ownership-claims.store', $this->item), ['answer' => 'جواب تجريبي'])->assertForbidden();
    }

    public function test_lost_items_remain_contactable_without_claims(): void
    {
        $this->item->update(['type' => 'lost', 'verification_question' => null]);
        $this->actingAs($this->claimant)->post(route('conversations.store'), ['item_id' => $this->item->id, 'body' => 'وجدت غرضك'])->assertRedirect();
        $this->get(route('items.whatsapp', $this->item))->assertRedirect();
    }

    public function test_found_items_require_question_and_validate_whatsapp_number(): void
    {
        $this->actingAs($this->owner)->post(route('items.store'), [
            'type' => 'found', 'category_id' => $this->item->category_id,
            'title' => 'غرض موجود يحتاج إلى تحقق', 'description' => $this->item->description,
            'verification_question' => '', 'whatsapp_phone' => 'javascript:alert(1)',
        ])->assertSessionHasErrors(['verification_question', 'whatsapp_phone']);
        $this->assertDatabaseCount('items', 1);
    }

    public function test_old_found_item_without_question_does_not_bypass_verification(): void
    {
        $this->item->update(['verification_question' => null]);
        $this->actingAs($this->claimant)->post(route('ownership-claims.store', $this->item), ['answer' => 'جواب تجريبي'])->assertSessionHasErrors('answer');
        $this->get(route('items.whatsapp', $this->item))->assertForbidden();
        $this->assertDatabaseCount('ownership_claims', 0);
    }

    public function test_admin_cannot_approve_someone_elses_claim_or_see_private_answers(): void
    {
        $claim = $this->submit();
        $admin = \App\Models\Admin::create(['name' => 'Admin', 'email' => 'admin@example.test', 'password' => bcrypt('password'), 'super_admin' => true]);
        $this->actingAs($admin, 'admin');
        $this->actingAs($this->stranger)->get(route('ownership-claims.index', $this->item))->assertForbidden();
        $this->patch(route('ownership-claims.decide', $claim), ['decision' => 'approve'])->assertForbidden();
        $this->assertSame('pending', $claim->fresh()->status);
    }
}
