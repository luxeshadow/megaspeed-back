<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'User',
    title: 'User',
    type: 'object',
    required: ['fullname', 'username', 'email', 'phone', 'password', 'status'],
    properties: [
        'has_accepted_policy' => new OA\Schema(type: 'boolean', example: true, description: 'Acceptation de la politique de confidentialité obligatoire pour toute nouvelle inscription'),
        'id' => new OA\Schema(type: 'integer', format: 'int64', readOnly: true, example: 1),
        'fullname' => new OA\Schema(type: 'string', maxLength: 255, example: 'Alice Dupont'),
        'username' => new OA\Schema(type: 'string', maxLength: 255, example: 'alice_dupont'),
        'email' => new OA\Schema(type: 'string', maxLength: 255, format: 'email', example: 'alice@example.com'),
        'phone' => new OA\Schema(type: 'string', maxLength: 255, nullable: true, example: '+15145550123'),
        'email_verified_at' => new OA\Schema(type: 'string', format: 'date-time', nullable: true, example: '2026-12-03T12:00:00.000000Z', readOnly: true),
        'password' => new OA\Schema(type: 'string', maxLength: 255, format: 'password', writeOnly: true, example: 'Exemple-mot-de-passe-123!'),
        'google_id' => new OA\Schema(type: 'string', maxLength: 255, example: '123456789012345678901', nullable: true),
        'referral_code' => new OA\Schema(type: 'string', nullable: true, readOnly: true, example: 'AB12CD34EF56'),
        'status' => new OA\Schema(type: 'string', maxLength: 255, example: 'active'),
        'created_at' => new OA\Schema(type: 'string', format: 'date-time', readOnly: true, nullable: true, example: '2026-12-03T12:00:00.000000Z'),
        'deleted_at' => new OA\Schema(type: 'string', format: 'date-time', nullable: true, readOnly: true),
        'updated_at' => new OA\Schema(type: 'string', format: 'date-time', readOnly: true, nullable: true, example: '2026-12-03T12:00:00.000000Z'),
    ],
)]
class UserSchema {}
