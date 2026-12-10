<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'StoreRecipientRequest',
    type: 'object',
    required: ['fullname', 'accounts'],
    properties: [
        'fullname' => new OA\Schema(type: 'string', maxLength: 255, example: 'Alice Dupont'),
        'is_favorite' => new OA\Schema(type: 'boolean', example: false),
        'accounts' => new OA\Schema(type: 'array', minItems: 1, items: new OA\Schema(type: 'object', required: ['operator_id', 'phone_number'], properties: [
            'operator_id' => new OA\Schema(type: 'integer', example: 1),
            'phone_number' => new OA\Schema(type: 'string', maxLength: 255, example: '+237690000000'),
        ])),
    ],
)]
class StoreRecipientRequestSchema {}
