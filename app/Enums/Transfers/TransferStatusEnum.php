<?php

namespace App\Enums\Transfers;

enum TransferStatusEnum: string
{
    case PENDING = 'pending';
    case READY_TO_SEND = 'ready_to_send';
    case PROCESSING = 'processing';
    case COMPLETED = 'completed';
    case FAILED = 'failed';
    case CANCELLED = 'cancelled';
}
