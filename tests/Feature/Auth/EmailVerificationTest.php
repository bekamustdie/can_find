<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Notifications\EmailVerificationCode;
use App\Services\EmailVerificationCodeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Emails are not sent, but we can check them and read the code.
        Notification::fake();
    }

    /**
     * An unverified user who is signed in and already got a code.
     */
    private function signedInUserWithCode(): User
    {
        $user = User::factory()->unverified()->create();
        $user->sendEmailVerificationNotification();
        Sanctum::actingAs($user);

        return $user;
    }

    /**
     * All codes sent to the user, oldest first.
     *
     * @return list<string>
     */
    private function sentCodes(User $user): array
    {
        $codes = [];

        Notification::assertSentTo($user, EmailVerificationCode::class, function (EmailVerificationCode $notification) use (&$codes) {
            // $code is private in the notification, so we read it from inside the object.
            $codes[] = (fn () => $this->code)->call($notification);

            return true;
        });

        return $codes;
    }

    /**
     * A 6-digit code that is surely not the real one.
     */
    private function wrongCode(string $realCode): string
    {
        return $realCode === '111111' ? '222222' : '111111';
    }

    // ---------- verify ----------

    public function test_verify_requires_authentication(): void
    {
        $this->postJson('/api/v1/email/verify', ['code' => '123456'])
            ->assertUnauthorized();
    }

    public function test_verify_requires_a_six_digit_code(): void
    {
        $this->signedInUserWithCode();

        $this->postJson('/api/v1/email/verify', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['code']);

        $this->postJson('/api/v1/email/verify', ['code' => 'abc'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['code']);
    }

    public function test_user_can_verify_email_with_correct_code(): void
    {
        $user = $this->signedInUserWithCode();
        [$code] = $this->sentCodes($user);

        $this->postJson('/api/v1/email/verify', ['code' => $code])
            ->assertOk()
            ->assertJsonPath('data.email_verified', true);

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_user_can_not_verify_email_with_wrong_code(): void
    {
        $user = $this->signedInUserWithCode();
        [$code] = $this->sentCodes($user);

        $this->postJson('/api/v1/email/verify', ['code' => $this->wrongCode($code)])
            ->assertUnprocessable()
            ->assertJsonPath('success', false);

        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    public function test_code_works_only_once(): void
    {
        $user = User::factory()->unverified()->create();
        $user->sendEmailVerificationNotification();
        [$code] = $this->sentCodes($user);

        // Checked through the service: the first check uses the code up, the second one fails.
        $service = app(EmailVerificationCodeService::class);

        $this->assertTrue($service->verify($user, $code));
        $this->assertFalse($service->verify($user, $code));
    }

    public function test_code_is_blocked_after_five_wrong_attempts(): void
    {
        $user = $this->signedInUserWithCode();
        [$code] = $this->sentCodes($user);

        foreach (range(1, 5) as $attempt) {
            $this->postJson('/api/v1/email/verify', ['code' => $this->wrongCode($code)])
                ->assertUnprocessable();
        }

        // Even the right code no longer works.
        $this->postJson('/api/v1/email/verify', ['code' => $code])
            ->assertUnprocessable();

        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    public function test_verify_says_already_verified_for_verified_user(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/v1/email/verify', ['code' => '123456'])
            ->assertOk()
            ->assertJsonPath('message', 'Email already verified');
    }

    // ---------- resend ----------

    public function test_resend_requires_authentication(): void
    {
        $this->postJson('/api/v1/email/resend')
            ->assertUnauthorized();
    }

    public function test_resend_sends_a_new_code_and_old_code_stops_working(): void
    {
        $user = $this->signedInUserWithCode();

        $this->postJson('/api/v1/email/resend')->assertOk();

        [$oldCode, $newCode] = $this->sentCodes($user);

        $this->postJson('/api/v1/email/verify', ['code' => $oldCode])
            ->assertUnprocessable();

        $this->postJson('/api/v1/email/verify', ['code' => $newCode])
            ->assertOk();

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_resend_does_not_send_code_to_verified_user(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->postJson('/api/v1/email/resend')
            ->assertOk()
            ->assertJsonPath('message', 'This email is already verified');

        Notification::assertNothingSent();
    }

    public function test_resend_is_limited_to_three_requests(): void
    {
        $this->signedInUserWithCode();

        foreach (range(1, 3) as $attempt) {
            $this->postJson('/api/v1/email/resend')->assertOk();
        }

        $this->postJson('/api/v1/email/resend')->assertTooManyRequests();
    }

    // ---------- verified middleware ----------

    public function test_unverified_user_can_not_add_a_machine(): void
    {
        Sanctum::actingAs(User::factory()->unverified()->create());

        $this->postJson('/api/v1/machines', [])
            ->assertForbidden();
    }

    public function test_verified_user_passes_the_verified_check(): void
    {
        Sanctum::actingAs(User::factory()->create());

        // Empty data fails validation (422), which means the request got past `verified`.
        $this->postJson('/api/v1/machines', [])
            ->assertUnprocessable();
    }
}
