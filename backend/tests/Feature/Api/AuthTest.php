<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_receives_token_with_athlete_profile(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Test Runner',
            'email' => 'runner@example.com',
            'password' => 'password-secret',
            'password_confirmation' => 'password-secret',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('user.email', 'runner@example.com')
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonStructure(['token']);

        $this->assertDatabaseHas('users', ['email' => 'runner@example.com']);
        $this->assertDatabaseHas('athletes', ['display_name' => 'Test Runner']);
    }

    public function test_user_can_login_and_read_profile(): void
    {
        User::factory()->create([
            'email' => 'runner@example.com',
            'password' => 'password-secret',
        ]);

        $token = $this->postJson('/api/auth/login', [
            'email' => 'runner@example.com',
            'password' => 'password-secret',
        ])
            ->assertOk()
            ->json('token');

        $this->withToken($token)
            ->getJson('/api/auth/user')
            ->assertOk()
            ->assertJsonPath('email', 'runner@example.com');
    }
}
