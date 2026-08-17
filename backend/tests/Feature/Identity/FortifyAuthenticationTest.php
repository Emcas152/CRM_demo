<?php

namespace Tests\Feature\Identity;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Laravel\Fortify\Fortify;
use Laravel\Passkeys\Contracts\PasskeyUser;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

class FortifyAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_verified_user_can_login_and_logout_using_secure_session_routes(): void
    {
        $user = User::factory()->create(['password' => 'Correct-Horse-99!']);

        $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'Correct-Horse-99!',
        ])->assertSuccessful();

        $this->assertAuthenticatedAs($user);
        $this->postJson('/api/v1/auth/logout')->assertSuccessful();
        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_repeated_failures(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 5) as $_) {
            $this->postJson('/api/v1/auth/login', [
                'email' => $user->email,
                'password' => 'invalid-password',
            ])->assertUnprocessable();
        }

        $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'invalid-password',
        ])->assertTooManyRequests();
    }

    public function test_password_reset_link_and_password_reset_work(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->postJson('/api/v1/auth/forgot-password', ['email' => $user->email])
            ->assertSuccessful();
        Notification::assertSentTo($user, ResetPassword::class);

        $token = Password::broker()->createToken($user);
        $this->postJson('/api/v1/auth/reset-password', [
            'email' => $user->email,
            'token' => $token,
            'password' => 'New-Secure-Password-99!',
            'password_confirmation' => 'New-Secure-Password-99!',
        ])->assertSuccessful();

        $this->assertTrue(Hash::check('New-Secure-Password-99!', $user->fresh()->password));
    }

    public function test_unverified_user_can_verify_signed_email_link(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->postJson('/api/v1/auth/email/verification-notification')
            ->assertSuccessful();
        Notification::assertSentTo($user, VerifyEmail::class);

        $url = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(10),
            ['id' => $user->getKey(), 'hash' => sha1($user->getEmailForVerification())],
        );

        $this->actingAs($user)->get($url)->assertRedirect();
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_passkey_routes_are_enabled_for_ulid_users(): void
    {
        $user = User::factory()->create();

        $this->assertInstanceOf(PasskeyUser::class, $user);
        $this->assertTrue(app('router')->has('passkey.login-options'));
        $this->assertTrue(app('router')->has('passkey.registration-options'));
    }

    public function test_user_can_enable_and_confirm_totp_with_recovery_codes(): void
    {
        $user = User::factory()->create(['password' => 'Correct-Horse-99!']);
        $session = ['auth.password_confirmed_at' => time()];

        $this->actingAs($user)->withSession($session)
            ->postJson('/api/v1/auth/user/two-factor-authentication')
            ->assertSuccessful();

        $user->refresh();
        $this->assertNotNull($user->two_factor_secret);
        $this->assertCount(8, $user->recoveryCodes());
        $secret = Fortify::currentEncrypter()->decrypt($user->two_factor_secret);
        $code = (new Google2FA)->getCurrentOtp($secret);

        $this->actingAs($user)->withSession($session)
            ->postJson('/api/v1/auth/user/confirmed-two-factor-authentication', ['code' => $code])
            ->assertSuccessful();

        $this->assertNotNull($user->fresh()->two_factor_confirmed_at);
    }

    public function test_weak_password_is_rejected_by_global_policy(): void
    {
        $user = User::factory()->create(['password' => 'Correct-Horse-99!']);

        $this->actingAs($user)->putJson('/api/v1/auth/user/password', [
            'current_password' => 'Correct-Horse-99!',
            'password' => 'weakpassword',
            'password_confirmation' => 'weakpassword',
        ])->assertUnprocessable();

        $this->assertTrue(Hash::check('Correct-Horse-99!', $user->fresh()->password));
    }
}
