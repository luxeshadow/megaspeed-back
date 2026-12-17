<?php

namespace App\Policies\Wallets;

use App\Models\User;
use App\Models\Wallet;
use Illuminate\Auth\Access\Response;

class WalletPolicy
{
    public function viewMy(User $user): Response
    {
        return $user->status === 'active'
            ? Response::allow()
            : Response::deny('Votre compte n’est pas actif.');
    }

    public function view(User $user, Wallet $wallet): Response
    {
        return $user->id === $wallet->user_id
            ? $this->viewMy($user)
            : Response::denyAsNotFound('Portefeuille introuvable.');
    }
}
