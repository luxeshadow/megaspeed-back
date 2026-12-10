<?php

namespace App\Actions\Recipients;

use App\Actions\RecipientAccounts\CreateRecipientAccountAction;
use App\Models\Recipient;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CreateRecipientAction
{
    public function __construct(private readonly CreateRecipientAccountAction $createRecipientAccount) {}

    public function execute(User $user, array $data): Recipient
    {
        return DB::transaction(function () use ($user, $data): Recipient {
            $recipient = Recipient::create([
                'owner_id' => $user->id,
                'fullname' => $data['fullname'],
                'is_favorite' => $data['is_favorite'] ?? false,
            ]);

            foreach ($data['accounts'] as $account) {
                $this->createRecipientAccount->execute($recipient, $account);
            }

            return $recipient->load('accounts.operator');
        });
    }
}
