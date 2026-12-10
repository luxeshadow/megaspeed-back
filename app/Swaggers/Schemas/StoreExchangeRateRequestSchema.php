<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'StoreExchangeRateRequest',
    type: 'object',
    required: ['source_currency', 'destination_currency', 'rate'],
    properties: [
        'source_currency' => new OA\Schema(type: 'string', minLength: 3, maxLength: 3, example: 'CAD'),
        'destination_currency' => new OA\Schema(type: 'string', minLength: 3, maxLength: 3, example: 'XOF'),
        'rate' => new OA\Schema(type: 'string', description: 'Taux positif, retourné avec 6 décimales ; exemple indicatif', example: '450.000000'),
    ],
)]
class StoreExchangeRateRequestSchema {}
