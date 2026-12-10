<?php

namespace App\Actions\Wallets;

use App\Models\User;
use App\Models\Wallet;

class CreateWalletAction
{
    public function execute(User $user): Wallet
    {
        return Wallet::create([
            'user_id' => $user->id,
            'balance' => '0.00',
            'currency' => 'CAD',
            'status' => true,
        ]);
    }
}
