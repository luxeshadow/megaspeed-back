<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'Wallet',
    title: 'Wallet',
    type: 'object',
    required: ['user_id', 'balance', 'currency', 'status'],
    properties: [
        'id' => new OA\Schema(type: 'integer', format: 'int64', readOnly: true, example: 1),
        'user_id' => new OA\Schema(type: 'integer', format: 'int64', example: 1),
        'balance' => new OA\Schema(type: 'string', description: 'Décimal à 2 chiffres après la virgule, sérialisé en chaîne.', example: '100.00'),
        'currency' => new OA\Schema(type: 'string', maxLength: 3, example: 'CAD'),
        'status' => new OA\Schema(type: 'boolean', example: true),
        'created_at' => new OA\Schema(type: 'string', format: 'date-time', readOnly: true, nullable: true, example: '2026-12-03T12:00:00.000000Z'),
        'deleted_at' => new OA\Schema(type: 'string', format: 'date-time', nullable: true, readOnly: true),
        'updated_at' => new OA\Schema(type: 'string', format: 'date-time', readOnly: true, nullable: true, example: '2026-12-03T12:00:00.000000Z'),
    ],
)]
class WalletSchema {}
