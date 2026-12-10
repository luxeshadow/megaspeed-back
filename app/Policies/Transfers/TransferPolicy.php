<?php

namespace App\Policies\Transfers;

use App\Enums\Users\UserRolesEnum;
use App\Models\Transfer;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TransferPolicy
{
    public function complete(User $user, Transfer $transfer): Response
    {
        return $user->status === 'active' && $user->hasRole(UserRolesEnum::ADMIN->value, 'web')
            ? Response::allow()
            : Response::deny('Seul un administrateur actif peut lancer le versement.');
    }
}
