<?php

namespace App\Enums\WalletTransactions;

enum WalletTransactionDirectionEnum: string
{
    case CREDIT = 'credit';
    case DEBIT = 'debit';
}
