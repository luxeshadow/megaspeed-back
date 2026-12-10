<?php

namespace App\Policies\RecipientAccounts;

use App\Models\RecipientAccount;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class RecipientAccountPolicy
{
    public function transfer(User $user, RecipientAccount $account): Response
    {
        return $account->recipient?->owner_id === $user->id
            ? Response::allow()
            : Response::denyAsNotFound('Compte destinataire introuvable.');
    }
}
