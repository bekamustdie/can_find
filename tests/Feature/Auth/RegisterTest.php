<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Notifications\EmailVerificationCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    private function validData(array $overrides = []): array
    {
        return [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'test1234',
            'password_confirmation' => 'test1234',
            'device_name' => 'iPhone 17',
            ...$overrides,
        ];
    }
    
    public function test_user_can_register(): void
    {
        Notification::fake(); 
        $response = $this->postJson("/api/v1/register",["name"=>"Bekmukhammad",
        "email"=> "test@example.com",
        "password"=> "test1234",
        "password_confirmation"=> "test1234",
        "device_name"=>"Iphone 17" ]);
        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['data' => ['user' => ['id', 'name', 'email', 'email_verified'], 'token']])
            ->assertJsonPath('data.user.email', 'test@example.com')
            ->assertJsonPath('data.user.role', 'user')
            ->assertJsonPath('data.user.email_verified', false)
            ->assertJsonPath('data.token', fn ($token) => is_string($token) && $token !== '');

        $this->assertDatabaseHas('users', ['email' => 'test@example.com', 'email_verified_at' => null]);

        $user = User::where('email', 'test@example.com')->first();

        // The token is named after the device, and the password is stored hashed.
        $this->assertSame(['Iphone 17'], $user->tokens()->pluck('name')->all());
        $this->assertNotSame('test1234', $user->password);

        // A verification code was sent to the new user.
        Notification::assertSentTo($user, EmailVerificationCode::class);
    }

    public function test_user_can_not_register_with_taken_email(): void
    {
        Notification::fake();
        User::factory()->create(['email' => 'test@example.com']);

        $response = $this->postJson('/api/v1/register', $this->validData());

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);

        $this->assertDatabaseCount('users', 1);
        Notification::assertNothingSent();
    }

    public function test_password_must_be_confirmed(): void
    {
        $response = $this->postJson('/api/v1/register', $this->validData([
            'password_confirmation' => 'different123',
        ]));

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['password']);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_all_fields_are_required(): void
    {
        $response = $this->postJson('/api/v1/register', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'password', 'device_name']);
    }
}
