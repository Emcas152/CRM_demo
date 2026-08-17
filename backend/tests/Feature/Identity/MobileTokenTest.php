<?php

namespace Tests\Feature\Identity;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Fortify\Fortify;
use Tests\TestCase;

class MobileTokenTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'Correct-Horse-99!';

    private const DEVICE_ID = 'device-installation-0001';

    protected function setUp(): void
    {
        parent::setUp();
        config()->set('sanctum.token_prefix', 'xpert_');
    }

    public function test_verified_user_can_issue_expiring_device_bound_token(): void
    {
        $user = User::factory()->create(['password' => self::PASSWORD]);

        $response = $this->issueToken($user)->assertCreated();

        $token = $user->tokens()->sole();
        $this->assertMatchesRegularExpression('/^[0-9A-HJKMNP-TV-Z]{26}$/i', $token->public_id);
        $this->assertSame(self::DEVICE_ID, $token->device_id);
        $this->assertSame(['mobile'], $token->abilities);
        $this->assertNotNull($token->expires_at);
        $this->assertStringStartsWith('1|xpert_', $response->json('data.token'));
        $response->assertJsonPath('data.device.id', $token->public_id);
    }

    public function test_unverified_user_cannot_issue_mobile_token(): void
    {
        $user = User::factory()->unverified()->create(['password' => self::PASSWORD]);

        $this->issueToken($user)
            ->assertUnprocessable()
            ->assertJsonPath('error.code', 'validation_failed');

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_reissuing_same_device_revokes_previous_token(): void
    {
        $user = User::factory()->create(['password' => self::PASSWORD]);
        $first = $this->issueToken($user)->json('data.token');
        $second = $this->issueToken($user)->assertCreated()->json('data.token');

        $this->assertNotSame($first, $second);
        $this->assertDatabaseCount('personal_access_tokens', 1);
        $this->app['auth']->forgetGuards();
        $this->withToken($first)->getJson('/api/v1/auth/devices')->assertUnauthorized();
        $this->withToken($second)->getJson('/api/v1/auth/devices')->assertOk();
    }

    public function test_device_can_be_listed_rotated_and_revoked_by_public_id(): void
    {
        $user = User::factory()->create(['password' => self::PASSWORD]);
        $plainToken = $this->issueToken($user)->json('data.token');
        $publicId = $user->tokens()->sole()->public_id;

        $this->withToken($plainToken)->getJson('/api/v1/auth/devices')
            ->assertOk()
            ->assertJsonPath('data.0.id', $publicId)
            ->assertJsonPath('data.0.current', true);

        $rotated = $this->withToken($plainToken)
            ->postJson('/api/v1/auth/mobile/token/rotate')
            ->assertOk()
            ->json('data.token');

        $this->app['auth']->forgetGuards();
        $this->withToken($plainToken)->getJson('/api/v1/auth/devices')->assertUnauthorized();
        $newPublicId = $user->tokens()->sole()->public_id;
        $this->withToken($rotated)->deleteJson("/api/v1/auth/devices/{$newPublicId}")
            ->assertNoContent();
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_two_factor_user_must_supply_totp_or_single_use_recovery_code(): void
    {
        $user = User::factory()->create(['password' => self::PASSWORD]);
        $user->forceFill([
            'two_factor_secret' => Fortify::currentEncrypter()->encrypt('TESTSECRET'),
            'two_factor_recovery_codes' => Fortify::currentEncrypter()->encrypt(json_encode(['recovery-one'])),
            'two_factor_confirmed_at' => now(),
        ])->save();

        $this->issueToken($user)
            ->assertUnprocessable()
            ->assertJsonPath('error.details.two_factor_code.0', 'Se requiere un código de segundo factor válido.');

        $this->postJson('/api/v1/auth/mobile/token', [
            ...$this->credentials($user),
            'recovery_code' => 'recovery-one',
        ])->assertCreated();

        $this->assertNotContains('recovery-one', $user->fresh()->recoveryCodes());
    }

    private function issueToken(User $user)
    {
        return $this->postJson('/api/v1/auth/mobile/token', $this->credentials($user));
    }

    /** @return array<string, string> */
    private function credentials(User $user): array
    {
        return [
            'email' => $user->email,
            'password' => self::PASSWORD,
            'device_id' => self::DEVICE_ID,
            'device_name' => 'Test Phone',
        ];
    }
}
