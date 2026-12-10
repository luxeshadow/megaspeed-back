<?php

namespace App\Policies\Countries;

use App\Enums\Users\UserRolesEnum;
use App\Models\Country;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CountryPolicy
{
    public function before(User $user, string $ability): ?Response
    {
        return $user->status === 'active' ? null : Response::deny('Votre compte n’est pas actif.');
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Country $country): bool
    {
        return true;
    }

    public function create(User $user): Response
    {
        return $user->hasRole(UserRolesEnum::ADMIN->value, 'web')
            ? Response::allow()
            : Response::deny('Seul un administrateur peut gérer les pays.');
    }

    public function update(User $user, Country $country): Response
    {
        return $this->create($user);
    }

    public function delete(User $user, Country $country): Response
    {
        return $this->create($user);
    }
}
