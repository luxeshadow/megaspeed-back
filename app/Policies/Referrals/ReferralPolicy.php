<?php

namespace App\Policies\Referrals;

use App\Enums\Users\UserRolesEnum;
use App\Models\Referral;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ReferralPolicy
{
    public function reward(User $user, Referral $referral): Response
    {
        return $user->status === 'active' && $user->hasRole(UserRolesEnum::ADMIN->value, 'web')
            ? Response::allow()
            : Response::deny('Seul un administrateur actif peut accorder une récompense de parrainage.');
    }
}
