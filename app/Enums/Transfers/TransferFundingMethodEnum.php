<?php

namespace App\Enums\Transfers;

enum TransferFundingMethodEnum: string
{
    case WALLET = 'wallet';
    case DEPOSIT = 'deposit';
}
