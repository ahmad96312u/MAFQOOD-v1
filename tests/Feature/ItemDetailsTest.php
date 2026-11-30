<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItemDetailsTest extends TestCase
{
    use RefreshDatabase;

    private function prepareUser(): User
    {

        return User::factory()->create();
    }

    private function details(array $overrides = []): array
    {
        $category = Category::create(['slug' => 'personal', 'name_ar' => 'مقتنيات', 'name_en' => 'Personal']);

        return array_replace([
            'title' => 'محفظة جلدية بنية مفقودة', 'description' => 'محفظة جلدية بنية صغيرة فقدت أثناء ركوب الحافلة.',
            'type' => 'lost', 'category_id' => $category->id, 'brand' => 'Example', 'model' => 'Model 1',
            'color' => 'بني', 'material' => 'جلد', 'item_condition' => 'good', 'district' => 'المزة',
            'landmark' => 'موقف الحافلة', 'event_time' => '14:30', 'event_date' => now()->toDateString(),
            'circumstances' => 'أثناء النزول من الحافلة', 'reward_amount' => '1000.50',
            'verification_question' => 'ما العلامة داخل الغطاء؟',
        ], $overrides);
    }

    public function test_new_details_are_saved_when_a_lost_item_is_published(): void
    {
        $user = $this->prepareUser();
        $this->actingAs($user)->get(route('items.create'))->assertOk()
            ->assertDontSee('name="brand"', false)->assertDontSee('name="material"', false)->assertDontSee('name="item_condition"', false);
        $this->actingAs($user)->post(route('items.store'), $this->details())->assertRedirect();
        $item = Item::firstOrFail();
        $this->assertSame($user->id, $item->user_id);
        $this->assertSame('بني', $item->color);
        $this->assertSame('المزة', $item->district);
        $this->assertSame('1000.50', $item->reward_amount);
        $this->assertNull($item->handover_details);
        $this->assertSame(1, Item::search('Example')->count());
        $this->get(route('items.edit', $item))->assertOk()->assertSee('Model 1');
        $this->get(route('items.show', $item))->assertOk()->assertSee('موقف الحافلة');
    }

    public function test_found_items_keep_handover_details_and_discard_rewards(): void
    {
        $user = $this->prepareUser();
        $this->actingAs($user)->post(route('items.store'), $this->details([
            'type' => 'found', 'handover_details' => 'مكتب المفقودات في المحطة',
        ]))->assertRedirect();
        $item = Item::firstOrFail();
        $this->assertNull($item->reward_amount);
        $this->assertSame('مكتب المفقودات في المحطة', $item->handover_details);
    }

    public function test_invalid_details_are_rejected(): void
    {
        $user = $this->prepareUser();
        $this->actingAs($user)->post(route('items.store'), $this->details([
            'event_time' => '29:90', 'item_condition' => 'unknown', 'reward_amount' => '-1',
            'event_date' => now()->addDay()->toDateString(),
        ]))->assertSessionHasErrors(['event_time', 'item_condition', 'reward_amount', 'event_date']);
        $this->assertDatabaseCount('items', 0);
    }
}
