<?php

namespace App\Enums\Notifications;

enum NotificationTypeEnum: string
{
    case REFERRAL_REWARD = 'referral_reward';
    case SYSTEM = 'system';
    case TRANSFER_COMPLETED = 'transfer_completed';
}
