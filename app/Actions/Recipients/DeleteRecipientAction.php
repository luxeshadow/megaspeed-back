<?php

namespace App\Actions\Recipients;

use App\Models\Recipient;

class DeleteRecipientAction
{
    public function execute(Recipient $recipient): void
    {
        $recipient->delete();
    }
}
