<?php

namespace App\Enums\WalletTransactions;

enum WalletTransactionTypeEnum: string
{
    case BONUS = 'bonus';
    case REFERRAL = 'referral';
    case DEPOSIT = 'deposit';
    case TRANSFER = 'transfer';
}
