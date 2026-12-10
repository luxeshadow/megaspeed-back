<?php

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ResetUserPasswordAction
{
    public function execute(array $data): void
    {
        $email = $data['email'];

        Cache::lock("password-reset:lock:{$email}", 30)->block(3, function () use ($data, $email): void {
            $key = "password-reset:token:{$email}";
            $storedToken = Cache::get($key);

            if (! is_string($storedToken) || ! hash_equals($storedToken, hash('sha256', $data['token']))) {
                throw ValidationException::withMessages([
                    'token' => ['La demande de réinitialisation est invalide ou expirée.'],
                ]);
            }

            $user = User::where('email', $email)->firstOrFail();

            if (Hash::check($data['password'], $user->password)) {
                throw ValidationException::withMessages([
                    'password' => ['Le nouveau mot de passe doit être différent de l’ancien.'],
                ]);
            }

            DB::transaction(function () use ($user, $data): void {
                $user->forceFill([
                    'password' => $data['password'],
                    'remember_token' => Str::random(60),
                ])->save();

                $user->tokens()->delete();
            });

            Cache::forget($key);
            event(new PasswordReset($user));
        });
    }
}
