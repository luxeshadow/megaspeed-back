<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'MessageResponse',
    type: 'object',
    required: ['message'],
    properties: [
        'message' => new OA\Schema(type: 'string', example: 'Opération effectuée.'),
    ],
)]
class MessageResponseSchema {}
