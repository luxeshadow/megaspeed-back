<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'GoogleLoginRequest',
    type: 'object',
    required: ['token'],
    properties: [
        'token' => new OA\Schema(type: 'string', description: 'ID token fourni par Google', example: 'google-id-token'),
        'referral_code' => new OA\Schema(type: 'string', nullable: true, example: 'AB12CD34EF56'),
    ],
)]
class GoogleLoginRequestSchema {}
