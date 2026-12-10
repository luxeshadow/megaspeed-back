<?php

namespace App\Actions\Referrals;

use App\Models\Referral;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CreateReferralAction
{
    public function execute(User $user, string $code): Referral
    {
        return DB::transaction(function () use ($user, $code): Referral {
            User::whereKey($user->id)->lockForUpdate()->firstOrFail();

            $referrer = User::where('referral_code', Str::upper(trim($code)))
                ->where('status', 'active')
                ->first();

            if (! $referrer || $referrer->is($user)) {
                throw ValidationException::withMessages([
                    'referral_code' => ['Ce code de parrainage est invalide.'],
                ]);
            }

            $existingReferral = Referral::withTrashed()->where('referred_user_id', $user->id)->first();

            if ($existingReferral) {
                if ($existingReferral->trashed() || $existingReferral->referrer_id !== $referrer->id) {
                    throw ValidationException::withMessages([
                        'referral_code' => ['Cet utilisateur possède déjà un parrain.'],
                    ]);
                }

                return $existingReferral;
            }

            return Referral::create([
                'referrer_id' => $referrer->id,
                'referred_user_id' => $user->id,
                'status' => 'pending',
                'reward_amount' => '5.00',
                'reward_currency' => 'CAD',
            ]);
        });
    }
}
