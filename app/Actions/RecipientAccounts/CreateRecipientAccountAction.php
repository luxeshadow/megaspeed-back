<?php

namespace App\Actions\RecipientAccounts;

use App\Models\Recipient;
use App\Models\RecipientAccount;

class CreateRecipientAccountAction
{
    public function execute(Recipient $recipient, array $data): RecipientAccount
    {
        return $recipient->accounts()->create([
            'operator_id' => $data['operator_id'],
            'phone_number' => $data['phone_number'],
            'status' => 'active',
        ]);
    }
}
