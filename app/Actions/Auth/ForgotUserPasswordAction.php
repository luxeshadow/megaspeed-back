<?php

namespace App\Actions\Auth;

use App\Mail\OtpMail;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class ForgotUserPasswordAction
{
    public function execute(User $user): void
    {
        $email = $user->email;
        $otp = Str::upper(Str::random(6));

        Cache::lock("password-reset:lock:{$email}", 10)->block(3, function () use ($email, $otp): void {
            $sendKey = "password-reset:send:{$email}";

            if (RateLimiter::tooManyAttempts($sendKey, 1)) {
                abort(429, 'Patientez une minute avant de demander un nouveau code.');
            }

            Cache::put("password-reset:otp:{$email}", hash('sha256', $otp), now()->addMinutes(10));
            Cache::forget("password-reset:token:{$email}");
            RateLimiter::clear("password-reset:attempts:{$email}");
            RateLimiter::hit($sendKey, 60);
        });

        Mail::to($email)->send(new OtpMail($user, $otp));
    }
}
