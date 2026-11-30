<?php

namespace Tests\Feature;

use App\Actions\Fortify\CreateNewUser;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class RegistrationDetailsTest extends TestCase
{
    use RefreshDatabase;

    private function details(array $overrides = []): array
    {
        return array_replace([
            'name' => 'مستخدم تجريبي', 'father_name' => 'أحمد', 'birth_date' => '1995-04-12',
            'email' => 'registration@example.test', 'password' => 'Safe-password-123!',
            'password_confirmation' => 'Safe-password-123!',
        ], $overrides);
    }

    public function test_registration_saves_required_details_and_optional_avatar(): void
    {
        Storage::fake('public');

        $user = app(CreateNewUser::class)->create($this->details([
            'district' => 'المزة', 'avatar' => UploadedFile::fake()->image('avatar.jpg'),
        ]));

        $this->assertSame('أحمد', $user->father_name);
        $this->assertSame('1995-04-12', $user->birth_date->toDateString());
        $this->assertSame('المزة', $user->district);
        $this->assertNull($user->region_id);
        $this->assertFalse($user->isAdmin());
        Storage::disk('public')->assertExists($user->avatar);
    }

    public function test_optional_details_can_be_omitted(): void
    {
        $user = app(CreateNewUser::class)->create($this->details());
        $this->assertNull($user->avatar);
        $this->assertNull($user->district);
        $this->assertNull($user->region_id);
    }

    public function test_invalid_registration_details_are_rejected_before_storing_files(): void
    {
        Storage::fake('public');
        try {
            app(CreateNewUser::class)->create($this->details([
                'father_name' => '', 'birth_date' => now()->addDay()->toDateString(),
                'region_id' => 9999, 'avatar' => UploadedFile::fake()->create('document.pdf', 10, 'application/pdf'),
            ]));
            $this->fail('Expected validation errors.');
        } catch (ValidationException $exception) {
            foreach (['father_name', 'birth_date', 'region_id', 'avatar'] as $field) {
                $this->assertArrayHasKey($field, $exception->errors());
            }
        }
        $this->assertDatabaseCount('users', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }
}
