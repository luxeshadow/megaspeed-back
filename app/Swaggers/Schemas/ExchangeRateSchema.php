<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'ExchangeRate',
    type: 'object',
    required: ['id', 'owner_id', 'source_currency', 'destination_currency', 'rate'],
    properties: [
        'id' => new OA\Schema(type: 'integer', readOnly: true, example: 1),
        'owner_id' => new OA\Schema(type: 'integer', readOnly: true, description: 'Admin ayant créé le taux', example: 1),
        'source_currency' => new OA\Schema(type: 'string', minLength: 3, maxLength: 3, example: 'CAD'),
        'destination_currency' => new OA\Schema(type: 'string', minLength: 3, maxLength: 3, example: 'XOF'),
        'rate' => new OA\Schema(type: 'string', description: 'Taux positif, retourné avec 6 décimales ; exemple indicatif', example: '450.000000'),
        'created_at' => new OA\Schema(type: 'string', format: 'date-time', nullable: true, readOnly: true),
        'updated_at' => new OA\Schema(type: 'string', format: 'date-time', nullable: true, readOnly: true),
        'deleted_at' => new OA\Schema(type: 'string', format: 'date-time', nullable: true, readOnly: true),
    ],
)]
class ExchangeRateSchema {}
