<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'LoginRequest',
    type: 'object',
    required: ['credential', 'password'],
    properties: [
        'credential' => new OA\Schema(type: 'string', description: 'E-mail ou nom d’utilisateur', example: 'alice@example.com'),
        'password' => new OA\Schema(type: 'string', format: 'password', writeOnly: true, example: 'Secret-password-123!'),
    ],
)]
class LoginRequestSchema {}
