<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'TransferResponse',
    type: 'object',
    required: ['data'],
    properties: [
        'data' => new OA\Schema(ref: '#/components/schemas/Transfer'),
    ],
)]
class TransferResponseSchema {}
