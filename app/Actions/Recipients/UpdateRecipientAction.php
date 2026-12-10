<?php

namespace App\Actions\Recipients;

use App\Models\Recipient;

class UpdateRecipientAction
{
    public function execute(Recipient $recipient, array $data): Recipient
    {
        $recipient->update(array_intersect_key($data, array_flip(['fullname', 'is_favorite'])));

        return $recipient;
    }
}
