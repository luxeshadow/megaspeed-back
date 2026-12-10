<?php

namespace App\Actions\Notifications;

use App\Enums\Notifications\NotificationTypeEnum;
use App\Jobs\SendReferralRewardPush;
use App\Models\Device;
use App\Models\Notification;
use App\Models\User;

class CreateNotificationAction
{
    public function execute(User $user, string $title, string $message, NotificationTypeEnum $type, array $metadata = [],
    ): Notification {
        $notification = Notification::create([
            'user_id' => $user->id,
            'title' => $title,
            'message' => $message,
            'type' => $type->value,
            'metadata' => $metadata,
        ]);

        if (in_array($type, [NotificationTypeEnum::REFERRAL_REWARD, NotificationTypeEnum::TRANSFER_COMPLETED], true)) {
            Device::where('user_id', $user->id)
                ->where('status', 'active')
                ->whereNotNull('device_token')
                ->where('device_token', '!=', '')
                ->each(function (Device $device) use ($notification): void {
                    SendReferralRewardPush::dispatch($notification->id, $device->id)->afterCommit();
                });
        }

        return $notification;
    }
}
