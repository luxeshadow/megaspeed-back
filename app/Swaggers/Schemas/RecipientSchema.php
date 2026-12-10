<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'Recipient',
    title: 'Recipient',
    type: 'object',
    required: ['owner_id', 'fullname', 'is_favorite'],
    properties: [
        'id' => new OA\Schema(type: 'integer', format: 'int64', readOnly: true, example: 1),
        'owner_id' => new OA\Schema(type: 'integer', format: 'int64', readOnly: true, example: 1),
        'fullname' => new OA\Schema(type: 'string', maxLength: 255, example: 'Alice Dupont'),
        'is_favorite' => new OA\Schema(type: 'boolean', example: true),
        'accounts' => new OA\Schema(type: 'array', readOnly: true, description: 'Comptes retournés après création', items: new OA\Schema(ref: '#/components/schemas/RecipientAccount')),
        'created_at' => new OA\Schema(type: 'string', format: 'date-time', readOnly: true, nullable: true, example: '2026-12-03T12:00:00.000000Z'),
        'deleted_at' => new OA\Schema(type: 'string', format: 'date-time', nullable: true, readOnly: true),
        'updated_at' => new OA\Schema(type: 'string', format: 'date-time', readOnly: true, nullable: true, example: '2026-12-03T12:00:00.000000Z'),
    ],
)]
class RecipientSchema {}
