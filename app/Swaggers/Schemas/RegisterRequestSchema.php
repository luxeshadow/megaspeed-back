<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'RegisterRequest',
    type: 'object',
    required: ['fullname', 'username', 'email', 'phone', 'password'],
    properties: [
        'fullname' => new OA\Schema(type: 'string', example: 'Alice Dupont'),
        'username' => new OA\Schema(type: 'string', example: 'alice_dupont'),
        'email' => new OA\Schema(type: 'string', format: 'email', example: 'alice@example.com'),
        'phone' => new OA\Schema(type: 'string', example: '+15145550123'),
        'password' => new OA\Schema(type: 'string', format: 'password', minLength: 8, writeOnly: true, example: 'Secret-password-123!'),
        'referral_code' => new OA\Schema(type: 'string', nullable: true, example: 'AB12CD34EF56'),
    ],
)]
class RegisterRequestSchema {}
