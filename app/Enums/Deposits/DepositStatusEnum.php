<?php

namespace App\Enums\Deposits;

enum DepositStatusEnum: string
{
    case PENDING = 'pending';
    case COMPLETED = 'completed';
    case REJECTED = 'rejected';
}
