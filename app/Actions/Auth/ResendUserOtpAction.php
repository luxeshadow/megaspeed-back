<?php

namespace App\Actions\Auth;

use App\Models\User;

class ResendUserOtpAction
{
    public function __construct(private readonly SendUserOtpAction $sendUserOtp) {}

    public function execute(User $user): void
    {
        $this->sendUserOtp->execute($user);
    }
}
