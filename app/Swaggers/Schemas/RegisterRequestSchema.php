<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'RegisterRequest',
    type: 'object',
    required: ['username', 'email', 'password', 'password_confirmation', 'has_accepted_policy'],
    properties: [
        'has_accepted_policy' => new OA\Schema(type: 'boolean', example: true, description: 'Acceptation de la politique de confidentialité obligatoire pour toute nouvelle inscription'),
        'username' => new OA\Schema(type: 'string', example: 'alice_dupont'),
        'email' => new OA\Schema(type: 'string', format: 'email', example: 'alice@example.com'),
        'password' => new OA\Schema(type: 'string', format: 'password', minLength: 8, writeOnly: true, example: 'Secret-password-123!'),
        'password_confirmation' => new OA\Schema(type: 'string', format: 'password', minLength: 8, writeOnly: true, example: 'Secret-password-123!'),
        'referral_code' => new OA\Schema(type: 'string', nullable: true, example: 'AB12CD34EF56'),
    ],
)]
class RegisterRequestSchema {}
