<?php

namespace App\Domain\Identity\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Laravel\Fortify\Fortify;
use Laravel\Sanctum\NewAccessToken;

final readonly class MobileTokenIssuer
{
    public function __construct(private TwoFactorAuthenticationProvider $twoFactorProvider) {}

    /** @param array<string, mixed> $credentials */
    public function issue(array $credentials, Request $request): NewAccessToken
    {
        $user = User::query()->where('email', Str::lower($credentials['email']))->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Las credenciales proporcionadas no son correctas.'],
            ]);
        }

        if (! $user->hasVerifiedEmail()) {
            throw ValidationException::withMessages([
                'email' => ['Debes verificar tu correo antes de usar la aplicación móvil.'],
            ]);
        }

        $this->validateSecondFactor($user, $credentials);

        return DB::transaction(function () use ($user, $credentials, $request): NewAccessToken {
            $user->tokens()->where('device_id', $credentials['device_id'])->delete();

            return $user->createMobileToken([
                'name' => $credentials['device_name'],
                'device_id' => $credentials['device_id'],
                'ip_address' => $request->ip(),
                'user_agent' => Str::limit((string) $request->userAgent(), 1000, ''),
            ],
                now()->addDays((int) config('sanctum.mobile_expiration_days', 30)),
            );
        });
    }

    /** @param array<string, mixed> $credentials */
    private function validateSecondFactor(User $user, array $credentials): void
    {
        if (! $user->hasEnabledTwoFactorAuthentication()) {
            return;
        }

        $validTotp = filled($credentials['two_factor_code'] ?? null)
            && $this->twoFactorProvider->verify(
                Fortify::currentEncrypter()->decrypt($user->two_factor_secret),
                $credentials['two_factor_code'],
            );

        $recoveryCode = $credentials['recovery_code'] ?? null;
        $validRecovery = filled($recoveryCode)
            && collect($user->recoveryCodes())->contains(
                fn (string $known): bool => hash_equals($known, $recoveryCode),
            );

        if (! $validTotp && ! $validRecovery) {
            throw ValidationException::withMessages([
                'two_factor_code' => ['Se requiere un código de segundo factor válido.'],
            ]);
        }

        if ($validRecovery) {
            $user->replaceRecoveryCode($recoveryCode);
        }
    }
}
