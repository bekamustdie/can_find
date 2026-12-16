<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;

class LoginTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;
    
    public function test_user_can_login_with_right_credentials(): void
    {
        $user = User::factory()->create(["password"=>"secret123"]);
        $response  = $this->postJson("/api/v1/login",[
            'email' => $user->email,
            'password' => 'secret123',
            'device_name' => 'test',
        ]);
        $response->assertOk()
            ->assertJsonPath("data.user.id", $user->id)
            ->assertJsonStructure(["data"=>["user","token"]]);
    }

     public function test_user_can_not_login_with_wrong_credentials(): void
    {
        $user = User::factory()->create(["password"=>"secret123"]);
        $response  = $this->postJson("/api/v1/login",[
            'email' => $user->email,
            'password' => 'secret',
            'device_name' => 'test',
        ]);
        $response->assertNotFound()
            ->assertJsonPath("success", false)
            ->assertJsonStructure(["success","message"]);
    }
     public function test_user_can_not_login_with_unknown_email(): void
    {
        $user = User::factory()->create(["password"=>"secret123"]);
        $response  = $this->postJson("/api/v1/login",[
            'email' => "asdfasdfffd@gmail.com",
            'password' => $user->password,
            'device_name' => 'test',
        ]);
        $response->assertNotFound()
            ->assertJsonPath("success", false)
            ->assertJsonStructure(["success","message"]);
    }

}
