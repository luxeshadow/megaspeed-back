<?php

namespace App\Actions\Auth;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class VerifyUserOtpAction
{
    public function execute(string $email, string $otp): string
    {
        return Cache::lock("password-reset:lock:{$email}", 10)->block(3, function () use ($email, $otp): string {
            $attemptsKey = "password-reset:attempts:{$email}";

            if (RateLimiter::tooManyAttempts($attemptsKey, 5)) {
                abort(429, 'Trop de tentatives. Demandez un nouveau code.');
            }

            $key = "password-reset:otp:{$email}";
            $storedOtp = Cache::get($key);

            if (! is_string($storedOtp) || ! hash_equals($storedOtp, hash('sha256', Str::upper(trim($otp))))) {
                RateLimiter::hit($attemptsKey, 600);

                throw ValidationException::withMessages([
                    'otp' => ['Le code est invalide ou expiré.'],
                ]);
            }

            $token = Str::random(64);
            Cache::put("password-reset:token:{$email}", hash('sha256', $token), now()->addMinutes(10));
            Cache::forget($key);
            RateLimiter::clear($attemptsKey);

            return $token;
        });
    }
}
