<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RateLimitIsolationTest extends TestCase
{
    public function test_notification_polling_does_not_consume_claim_attempts(): void
    {
        $this->assertContains('throttle:ownership-claims', Route::getRoutes()->getByName('ownership-claims.store')->gatherMiddleware());
        $this->assertContains('throttle:notification-feed', Route::getRoutes()->getByName('notifications.feed')->gatherMiddleware());
        Route::middleware(['web', 'auth', 'throttle:notification-feed'])->get('/_rate-test/feed', fn () => response()->json(['ok' => true]));
        Route::middleware(['web', 'auth', 'throttle:ownership-claims'])->post('/_rate-test/claim', fn () => response()->json(['ok' => true]));
        $this->actingAs((new User)->forceFill(['id' => 98231, 'name' => 'Test']));
        for ($i = 0; $i < 12; $i++) {
            $this->getJson('/_rate-test/feed')->assertOk();
        }
        for ($i = 0; $i < 6; $i++) {
            $this->postJson('/_rate-test/claim')->assertOk();
        }
        $this->postJson('/_rate-test/claim')->assertStatus(429)->assertHeader('Retry-After');
        $this->post('/_rate-test/claim')->assertStatus(429)->assertSee('يرجى الانتظار قليلاً');
        $this->getJson('/_rate-test/feed')->assertOk();
    }
}
