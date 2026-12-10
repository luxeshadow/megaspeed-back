<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'VerifyOtpRequest',
    type: 'object',
    required: ['email', 'otp'],
    properties: [
        'email' => new OA\Schema(type: 'string', format: 'email', example: 'alice@example.com'),
        'otp' => new OA\Schema(type: 'string', minLength: 6, maxLength: 6, example: 'A7K2P9'),
    ],
)]
class VerifyOtpRequestSchema {}
