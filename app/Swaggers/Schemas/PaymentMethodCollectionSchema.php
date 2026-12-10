<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'PaymentMethodCollection',
    type: 'object',
    required: ['data', 'links', 'meta'],
    properties: [
        'data' => new OA\Schema(type: 'array', items: new OA\Schema(ref: '#/components/schemas/PaymentMethod')),
        'links' => new OA\Schema(type: 'object', description: 'Liens de pagination'),
        'meta' => new OA\Schema(type: 'object', properties: ['current_page' => new OA\Schema(type: 'integer'), 'last_page' => new OA\Schema(type: 'integer'), 'per_page' => new OA\Schema(type: 'integer'), 'total' => new OA\Schema(type: 'integer')]),
    ],
)]
class PaymentMethodCollectionSchema {}
