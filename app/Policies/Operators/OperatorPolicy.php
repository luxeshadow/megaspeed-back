<?php

namespace App\Policies\Operators;

use App\Enums\Users\UserRolesEnum;
use App\Models\Operator;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class OperatorPolicy
{
    public function before(User $user, string $ability): ?Response
    {
        return $user->status === 'active' ? null : Response::deny('Votre compte n’est pas actif.');
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Operator $operator): bool
    {
        return true;
    }

    public function create(User $user): Response
    {
        return $user->hasRole(UserRolesEnum::ADMIN->value, 'web')
            ? Response::allow()
            : Response::deny('Seul un administrateur peut gérer les opérateurs.');
    }

    public function update(User $user, Operator $operator): Response
    {
        return $this->create($user);
    }

    public function delete(User $user, Operator $operator): Response
    {
        return $this->create($user);
    }
}
