<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'PaymentMethodResponse',
    type: 'object',
    required: ['data'],
    properties: [
        'data' => new OA\Schema(ref: '#/components/schemas/PaymentMethod'),
    ],
)]
class PaymentMethodResponseSchema {}
