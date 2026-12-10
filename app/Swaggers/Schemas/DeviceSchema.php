<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'Device',
    title: 'Device',
    type: 'object',
    required: ['user_id', 'device_token', 'device_name', 'platform', 'status', 'last_active_at'],
    properties: [
        'id' => new OA\Schema(type: 'integer', format: 'int64', readOnly: true, example: 1),
        'user_id' => new OA\Schema(type: 'integer', format: 'int64', example: 1),
        'device_token' => new OA\Schema(type: 'string'),
        'device_name' => new OA\Schema(type: 'string', maxLength: 255),
        'platform' => new OA\Schema(type: 'string', maxLength: 255, example: 'android'),
        'status' => new OA\Schema(type: 'string', maxLength: 255, example: 'active'),
        'last_active_at' => new OA\Schema(type: 'string', format: 'date-time', example: '2026-12-03T12:00:00.000000Z'),
        'created_at' => new OA\Schema(type: 'string', format: 'date-time', readOnly: true, nullable: true, example: '2026-12-03T12:00:00.000000Z'),
        'deleted_at' => new OA\Schema(type: 'string', format: 'date-time', nullable: true, readOnly: true),
        'updated_at' => new OA\Schema(type: 'string', format: 'date-time', readOnly: true, nullable: true, example: '2026-12-03T12:00:00.000000Z'),
    ],
)]
class DeviceSchema {}
