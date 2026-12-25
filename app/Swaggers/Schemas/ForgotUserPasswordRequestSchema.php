<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'ForgotUserPasswordRequest',
    type: 'object',
    required: ['email'],
    properties: [
        'email' => new OA\Schema(type: 'string', format: 'email', example: 'alice@example.com'),
    ],
)]
class ForgotUserPasswordRequestSchema {}
