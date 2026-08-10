<?php

namespace Tests\Unit\Models;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_name_email_and_password_are_fillable(): void
    {
        $this->assertSame(['name', 'email', 'password'], (new User)->getFillable());
    }

    public function test_password_and_remember_token_are_hidden_from_serialization(): void
    {
        $user = User::factory()->create();

        $this->assertSame(['password', 'remember_token'], $user->getHidden());
        $this->assertArrayNotHasKey('password', $user->toArray());
        $this->assertArrayNotHasKey('remember_token', $user->toArray());
    }

    public function test_mass_assignment_ignores_guarded_attributes(): void
    {
        $user = new User([
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.com',
            'password' => 'secret-password',
            'remember_token' => 'should-be-ignored',
        ]);

        $this->assertSame('Ada Lovelace', $user->name);
        $this->assertSame('ada@example.com', $user->email);
        $this->assertNull($user->remember_token);
    }

    public function test_email_verified_at_is_cast_to_a_datetime(): void
    {
        $user = User::factory()->create(['email_verified_at' => '2024-01-02 03:04:05']);

        $this->assertInstanceOf(Carbon::class, $user->email_verified_at);
        $this->assertSame('2024-01-02 03:04:05', $user->email_verified_at->toDateTimeString());
    }

    public function test_password_is_hashed_when_set(): void
    {
        $user = new User(['password' => 'plain-text-password']);

        $this->assertNotSame('plain-text-password', $user->password);
        $this->assertTrue(Hash::check('plain-text-password', $user->password));
    }

    public function test_already_hashed_password_is_not_rehashed(): void
    {
        $hash = Hash::make('plain-text-password');

        $user = new User(['password' => $hash]);

        $this->assertSame($hash, $user->password);
    }

    public function test_user_is_persisted_and_retrievable(): void
    {
        $user = User::factory()->create(['email' => 'grace@example.com']);

        $this->assertDatabaseHas('users', ['email' => 'grace@example.com']);
        $this->assertTrue($user->is(User::query()->firstWhere('email', 'grace@example.com')));
    }
}
