<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'OtpVerificationResponse',
    type: 'object',
    required: ['message', 'token'],
    properties: [
        'message' => new OA\Schema(type: 'string', example: 'Code vérifié.'),
        'token' => new OA\Schema(type: 'string', description: 'Token de réinitialisation à usage unique, valable 10 minutes', example: 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa'),
    ],
)]
class OtpVerificationResponseSchema {}
