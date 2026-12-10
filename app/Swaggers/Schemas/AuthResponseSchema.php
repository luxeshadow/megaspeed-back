<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'AuthResponse',
    type: 'object',
    required: ['user', 'token'],
    properties: [
        'user' => new OA\Schema(ref: '#/components/schemas/User'),
        'token' => new OA\Schema(type: 'string', description: 'Token Sanctum à utiliser en Bearer', example: '1|xxxxxxxxxxxxxxxxxxxxxxxx'),
        'wallet' => new OA\Schema(ref: '#/components/schemas/Wallet', nullable: true),
    ],
)]
class AuthResponseSchema {}
