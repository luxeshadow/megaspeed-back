<?php

namespace App\Actions\Devices;

use App\Models\Device;
use App\Models\User;

class CreateDeviceAction
{
    public function execute(User $user, array $data): Device
    {
        return Device::create([
            'user_id' => $user->id,
            'device_token' => $data['device_token'],
            'device_name' => $data['device_name'] ?? null,
            'platform' => $data['platform'],
            'status' => 'active',
            'last_active_at' => now(),
        ]);
    }
}
