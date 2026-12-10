<?php

namespace App\Policies\Deposits;

use App\Enums\Users\UserRolesEnum;
use App\Models\Deposit;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DepositPolicy
{
    public function before(User $user, string $ability): ?Response
    {
        return $user->status === 'active' ? null : Response::deny('Votre compte n’est pas actif.');
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function view(User $user, Deposit $deposit): Response
    {
        return $deposit->user_id === $user->id || $user->hasRole(UserRolesEnum::ADMIN->value, 'web')
            ? Response::allow()
            : Response::denyAsNotFound('Dépôt introuvable.');
    }

    public function complete(User $user, Deposit $deposit): Response
    {
        return $user->hasRole(UserRolesEnum::ADMIN->value, 'web')
            ? Response::allow()
            : Response::deny('Seul un administrateur peut confirmer ou refuser un dépôt.');
    }

    public function reject(User $user, Deposit $deposit): Response
    {
        return $this->complete($user, $deposit);
    }
}
