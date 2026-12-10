<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'RecipientAccount',
    title: 'RecipientAccount',
    type: 'object',
    required: ['recipient_id', 'operator_id', 'phone_number', 'status'],
    properties: [
        'id' => new OA\Schema(type: 'integer', format: 'int64', readOnly: true, example: 1),
        'recipient_id' => new OA\Schema(type: 'integer', format: 'int64', example: 1),
        'operator_id' => new OA\Schema(type: 'integer', format: 'int64', example: 1),
        'phone_number' => new OA\Schema(type: 'string', maxLength: 255, example: '+221771234567'),
        'operator' => new OA\Schema(ref: '#/components/schemas/Operator', readOnly: true),
        'status' => new OA\Schema(type: 'string', maxLength: 255, example: 'active'),
        'created_at' => new OA\Schema(type: 'string', format: 'date-time', readOnly: true, nullable: true, example: '2026-12-03T12:00:00.000000Z'),
        'deleted_at' => new OA\Schema(type: 'string', format: 'date-time', nullable: true, readOnly: true),
        'updated_at' => new OA\Schema(type: 'string', format: 'date-time', readOnly: true, nullable: true, example: '2026-12-03T12:00:00.000000Z'),
    ],
)]
class RecipientAccountSchema {}
