<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'GoogleLoginRequest',
    type: 'object',
    required: ['token'],
    properties: [
        'has_accepted_policy' => new OA\Schema(type: 'boolean', example: true, description: 'Acceptation de la politique de confidentialité obligatoire pour toute nouvelle inscription'),
        'token' => new OA\Schema(type: 'string', description: 'ID token fourni par Google', example: 'google-id-token'),
        'referral_code' => new OA\Schema(type: 'string', nullable: true, example: 'AB12CD34EF56'),
    ],
)]
class GoogleLoginRequestSchema {}
