<?php

namespace Tests\Unit\Database;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserFactoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_definition_produces_a_complete_verified_user(): void
    {
        $user = User::factory()->create();

        $this->assertNotEmpty($user->name);
        $this->assertNotEmpty($user->email);
        $this->assertNotNull($user->email_verified_at);
        $this->assertSame(10, strlen($user->remember_token));
        $this->assertTrue(Hash::check('password', $user->password));
    }

    public function test_emails_are_unique_across_generated_users(): void
    {
        $emails = User::factory()->count(5)->create()->pluck('email');

        $this->assertCount(5, $emails->unique());
    }

    public function test_unverified_state_clears_the_verification_timestamp(): void
    {
        $user = User::factory()->unverified()->create();

        $this->assertNull($user->email_verified_at);
    }
}
