<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Item;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminReportFinalDecisionTest extends TestCase
{
    use RefreshDatabase;

    private function report(): Report
    {
        $user = User::factory()->create();
        $category = Category::create(['slug' => 'phones', 'name' => 'Phones']);
        $item = Item::create(['user_id' => $user->id, 'category_id' => $category->id, 'title' => 'Phone report', 'description' => 'Phone report description', 'type' => 'lost', 'status' => 'active']);

        return Report::create(['user_id' => $user->id, 'reportable_type' => Item::class, 'reportable_id' => $item->id, 'reason' => 'spam', 'status' => 'pending']);
    }

    private function admin(): Admin
    {
        return Admin::create(['name' => 'Root', 'email' => uniqid().'@example.test', 'password' => 'password', 'super_admin' => true]);
    }

    public function test_review_decision_and_note_are_final_even_for_super_admin(): void
    {
        $admin = $this->admin();
        $report = $this->report();
        $this->actingAs($admin, 'admin')->withoutVite();
        $this->put(route('admin.reports.update', $report), ['status' => 'accepted', 'admin_note' => 'Final reply'])->assertRedirect();
        $reviewedAt = $report->fresh()->reviewed_at->toDateTimeString();
        $this->get(route('admin.reports.show', $report))->assertOk()->assertSee('Final reply')
            ->assertDontSee('name="status"', false)->assertDontSee('name="admin_note"', false)
            ->assertDontSee('action="'.route('admin.reports.update', $report).'"', false);
        foreach (['reviewed', 'accepted', 'rejected'] as $status) {
            $this->putJson(route('admin.reports.update', $report), ['status' => $status, 'admin_note' => 'Changed reply'])->assertUnprocessable();
        }
        $this->putJson(route('admin.reports.update', $report), ['status' => 'pending'])->assertUnprocessable();
        $this->postJson(route('admin.reports.action', $report), ['action' => 'hide_item'])->assertUnprocessable();
        $this->actingAs($this->admin(), 'admin')->putJson(route('admin.reports.update', $report), ['status' => 'rejected'])->assertUnprocessable();
        $report->refresh();
        $this->assertSame('accepted', $report->status);
        $this->assertSame('Final reply', $report->admin_note);
        $this->assertSame($admin->id, $report->reviewed_by_admin_id);
        $this->assertSame($reviewedAt, $report->reviewed_at->toDateTimeString());
        $this->assertSame('active', $report->reportable->status);
        $this->assertDatabaseCount('notifications', 1);
    }

    public function test_quick_action_is_final_and_cannot_be_followed_by_a_status_update(): void
    {
        $report = $this->report();
        $this->actingAs($this->admin(), 'admin')->withoutVite();
        $this->post(route('admin.reports.action', $report), ['action' => 'dismiss'])->assertRedirect();
        $this->putJson(route('admin.reports.update', $report), ['status' => 'accepted'])->assertUnprocessable();
        $this->get(route('admin.reports.show', $report))->assertOk()->assertDontSee('name="status"', false);
        $this->assertSame('rejected', $report->fresh()->status);
    }

    public function test_old_pending_report_with_review_timestamp_is_also_locked(): void
    {
        $report = $this->report();
        $report->update(['reviewed_at' => now(), 'admin_note' => 'Earlier reply']);
        $this->actingAs($this->admin(), 'admin')->withoutVite();
        $this->get(route('admin.reports.show', $report))->assertOk()->assertSee('Earlier reply')->assertDontSee('name="status"', false);
        $this->putJson(route('admin.reports.update', $report), ['status' => 'reviewed'])->assertUnprocessable();
        $this->postJson(route('admin.reports.action', $report), ['action' => 'dismiss'])->assertUnprocessable();
        $this->assertSame('pending', $report->fresh()->status);
    }
}
