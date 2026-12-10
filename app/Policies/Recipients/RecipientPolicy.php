<?php

namespace App\Policies\Recipients;

use App\Enums\Users\UserRolesEnum;
use App\Models\Recipient;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class RecipientPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function view(User $user, Recipient $recipient): Response
    {
        return $recipient->owner_id === $user->id || $user->hasRole(UserRolesEnum::ADMIN->value, 'web')
            ? Response::allow()
            : Response::denyAsNotFound('Destinataire introuvable.');
    }

    public function update(User $user, Recipient $recipient): Response
    {
        return $recipient->owner_id === $user->id
            ? Response::allow()
            : Response::deny('Seul le propriétaire peut modifier ce destinataire.');
    }

    public function delete(User $user, Recipient $recipient): Response
    {
        return $this->view($user, $recipient);
    }
}
