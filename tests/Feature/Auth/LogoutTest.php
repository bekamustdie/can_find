<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;
use App\Models\User;

class LogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_logout(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('iPhone')->plainTextToken;
        $response = $this->withToken($token)->postJson('/api/v1/logout');
        $response->assertOk()
            ->assertJsonPath("message","Logged out");
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }
    public function test_user_cant_logout(): void
    {
        $response = $this->postJson("/api/v1/logout");
        $response->assertUnauthorized()
            ->assertJsonPath("message","Unauthenticated.");
    }



}
