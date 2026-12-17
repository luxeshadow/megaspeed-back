<?php

namespace App\Actions\Wallets;

use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\Gate;

class GetMyWalletAction
{
    public function execute(User $user): Wallet
    {
        Gate::forUser($user)->authorize('viewMy', Wallet::class);

        return Wallet::where('user_id', $user->id)->firstOrFail();
    }
}
