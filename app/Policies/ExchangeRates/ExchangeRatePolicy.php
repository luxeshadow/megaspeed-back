<?php

namespace App\Policies\ExchangeRates;

use App\Enums\Users\UserRolesEnum;
use App\Models\ExchangeRate;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ExchangeRatePolicy
{
    public function before(User $user, string $ability): ?Response
    {
        return $user->status === 'active' ? null : Response::deny('Votre compte n’est pas actif.');
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, ExchangeRate $exchangeRate): bool
    {
        return true;
    }

    public function create(User $user): Response
    {
        return $user->hasRole(UserRolesEnum::ADMIN->value, 'web')
            ? Response::allow()
            : Response::deny('Seul un administrateur peut gérer les taux de change.');
    }

    public function update(User $user, ExchangeRate $exchangeRate): Response
    {
        return $this->create($user);
    }

    public function delete(User $user, ExchangeRate $exchangeRate): Response
    {
        return $this->create($user);
    }
}
