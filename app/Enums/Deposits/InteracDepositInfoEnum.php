<?php

namespace App\Enums\Deposits;

enum InteracDepositInfoEnum: string
{
    case EMAIL = 'deposits@megaspeed.example';
    case MESSAGE = 'Depot Megaspeed';
    case SECURITY_QUESTION = 'Quelle application utilisez-vous ?';
    case SECURITY_ANSWER = 'MEGASPEED-DEMO';
}
