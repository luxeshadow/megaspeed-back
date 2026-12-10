<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'Notification',
    title: 'Notification',
    type: 'object',
    required: ['user_id', 'title', 'message', 'type', 'metadata', 'read_at'],
    properties: [
        'id' => new OA\Schema(type: 'integer', format: 'int64', readOnly: true, example: 1),
        'user_id' => new OA\Schema(type: 'integer', format: 'int64', example: 1),
        'title' => new OA\Schema(type: 'string', maxLength: 255, example: 'Transfert effectué'),
        'message' => new OA\Schema(type: 'string', example: 'Votre transfert a été effectué.'),
        'type' => new OA\Schema(type: 'string', maxLength: 255, example: 'transfer'),
        'metadata' => new OA\Schema(type: 'object', additionalProperties: true, example: ['source' => 'mobile']),
        'read_at' => new OA\Schema(type: 'string', format: 'date-time', example: '2026-12-03T12:00:00.000000Z'),
        'created_at' => new OA\Schema(type: 'string', format: 'date-time', readOnly: true, nullable: true, example: '2026-12-03T12:00:00.000000Z'),
        'deleted_at' => new OA\Schema(type: 'string', format: 'date-time', nullable: true, readOnly: true),
        'updated_at' => new OA\Schema(type: 'string', format: 'date-time', readOnly: true, nullable: true, example: '2026-12-03T12:00:00.000000Z'),
    ],
)]
class NotificationSchema {}
