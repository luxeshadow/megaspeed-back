<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'ResetPasswordRequest',
    type: 'object',
    required: ['email', 'token', 'password', 'password_confirmation'],
    properties: [
        'email' => new OA\Schema(type: 'string', format: 'email', example: 'alice@example.com'),
        'token' => new OA\Schema(type: 'string', description: 'Token reçu après vérification du code OTP', minLength: 64, maxLength: 64, example: 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa'),
        'password' => new OA\Schema(type: 'string', format: 'password', minLength: 8, writeOnly: true, example: 'Secret-password-123!'),
        'password_confirmation' => new OA\Schema(type: 'string', format: 'password', minLength: 8, writeOnly: true, example: 'Secret-password-123!'),
    ],
)]
class ResetPasswordRequestSchema {}
