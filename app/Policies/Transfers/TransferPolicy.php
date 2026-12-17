<?php

namespace App\Policies\Transfers;

use App\Enums\Users\UserRolesEnum;
use App\Models\Transfer;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TransferPolicy
{
    public function before(User $user, string $ability): ?Response
    {
        return $user->status === 'active' ? null : Response::deny('Votre compte n’est pas actif.');
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function viewCustomer(User $user): Response
    {
        return $user->hasRole(UserRolesEnum::ADMIN->value, 'web')
            ? Response::allow()
            : Response::deny('Seul un administrateur peut consulter les transferts d’un client.');
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function view(User $user, Transfer $transfer): Response
    {
        return $transfer->sender_id === $user->id || $user->hasRole(UserRolesEnum::ADMIN->value, 'web')
            ? Response::allow() : Response::denyAsNotFound('Transfert introuvable.');
    }

    public function complete(User $user, Transfer $transfer): Response
    {
        return $user->status === 'active' && $user->hasRole(UserRolesEnum::ADMIN->value, 'web')
            ? Response::allow()
            : Response::deny('Seul un administrateur actif peut lancer le versement.');
    }
}
