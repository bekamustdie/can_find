<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;
use App\Models\User;

class MeTest extends TestCase
{
    use RefreshDatabase; 

    public function test_user_gets_401_if_request_is_without_token(): void
    {
        $response = $this->getJson("/api/v1/me");
        $response->assertUnauthorized()
            ->assertJsonStructure(["message"]);
    }
    public function test_user_gets_info(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        $response= $this->getJson("/api/v1/me");
        $response->assertOk()
            ->assertJsonPath('data.id', $user->id)
            ->assertJsonPath('data.email', $user->email)
            ->assertJsonMissingPath('data.password'); 
    }
    
}
