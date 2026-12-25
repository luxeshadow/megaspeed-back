<?php

namespace App\Actions\Auth;

use App\Models\User;
use App\Models\Wallet;
use Google\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use RuntimeException;
use UnexpectedValueException;

class LoginUserByGoogleAction
{
    public function __construct(
        private readonly Client $client,
        private readonly RegisterUserAction $registerUser,
    ) {}

    public function execute(string $googleToken, ?string $referralCode = null): array
    {
        $payload = $this->verifyGoogleToken($googleToken);

        return DB::transaction(function () use ($payload, $referralCode): array {
            $user = $this->findUser($payload);

            if ($user) {
                return $this->login($user, $payload);
            }

            return $this->register($payload, $referralCode);
        });
    }

    private function verifyGoogleToken(string $googleToken): array
    {
        $clientId = config('services.google.client_id');

        if (! is_string($clientId) || $clientId === '') {
            throw new RuntimeException('GOOGLE_CLIENT_ID doit être configuré.');
        }

        $this->client->setClientId($clientId);

        try {
            $payload = $this->client->verifyIdToken($googleToken);
        } catch (UnexpectedValueException|InvalidArgumentException) {
            abort(401, 'Token Google invalide ou expiré.');
        }

        if (! $payload || ($payload['aud'] ?? null) !== $clientId
            || empty($payload['sub']) || empty($payload['email'])
            || ! filter_var($payload['email'], FILTER_VALIDATE_EMAIL)
            || ! filter_var($payload['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
            abort(401, 'Token Google invalide ou adresse e-mail non vérifiée.');
        }

        return $payload;
    }

    private function findUser(array $payload): ?User
    {
        $user = User::withTrashed()->where('google_id', $payload['sub'])->first();

        if ($user) {
            return $user;
        }

        $user = User::withTrashed()->where('email', $payload['email'])->first();

        if (! $user) {
            return null;
        }

        $googleOwnsEmail = Str::endsWith($payload['email'], '@gmail.com') || ! empty($payload['hd']);

        if (! $googleOwnsEmail || ($user->google_id && $user->google_id !== $payload['sub'])) {
            throw ValidationException::withMessages([
                'token' => ['Connectez-vous avec votre mot de passe pour associer ce compte à Google.'],
            ]);
        }

        return $user;
    }

    private function login(User $user, array $payload): array
    {
        if ($user->trashed() || $user->status !== 'active') {
            abort(403, 'Votre compte n’est pas actif.');
        }

        $user->forceFill([
            'google_id' => $payload['sub'],
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();

        return [
            'user' => $user,
            'wallet' => Wallet::where('user_id', $user->id)->first(),
            'token' => $user->createToken('auth_token')->plainTextToken,
        ];
    }

    private function register(array $payload, ?string $referralCode): array
    {
        $result = $this->registerUser->execute([
            'username' => 'user_'.Str::lower(Str::random(16)),
            'email' => $payload['email'],
            'password' => Str::random(64),
            'google_id' => $payload['sub'],
            'referral_code' => $referralCode,
            'has_accepted_policy' => true,
        ]);

        $result['user']->forceFill(['email_verified_at' => now()])->save();

        return $result;
    }
}
