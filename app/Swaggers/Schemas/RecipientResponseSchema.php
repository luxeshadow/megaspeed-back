<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'RecipientResponse',
    type: 'object',
    required: ['data'],
    properties: [
        'data' => new OA\Schema(ref: '#/components/schemas/Recipient'),
    ],
)]
class RecipientResponseSchema {}
