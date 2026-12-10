<?php

namespace App\Enums\Deposits;

enum DepositPurposeEnum: string
{
    case WALLET = 'wallet';
    case TRANSFER = 'transfer';
}
