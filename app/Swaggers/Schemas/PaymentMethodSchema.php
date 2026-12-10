<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'PaymentMethod',
    type: 'object',
    required: ['id', 'owner_id', 'name'],
    properties: [
        'id' => new OA\Schema(type: 'integer', readOnly: true, example: 1),
        'owner_id' => new OA\Schema(type: 'integer', readOnly: true, description: 'Admin ayant créé la méthode', example: 1),
        'name' => new OA\Schema(type: 'string', example: 'Interac'),
        'description' => new OA\Schema(type: 'string', nullable: true, example: 'Paiement par virement Interac'),
        'logo' => new OA\Schema(type: 'string', nullable: true, example: 'payment-methods/logos/logo.png'),
        'logo_url' => new OA\Schema(type: 'string', format: 'uri', nullable: true, readOnly: true),
        'created_at' => new OA\Schema(type: 'string', format: 'date-time', nullable: true, readOnly: true),
        'deleted_at' => new OA\Schema(type: 'string', format: 'date-time', nullable: true, readOnly: true),
        'updated_at' => new OA\Schema(type: 'string', format: 'date-time', nullable: true, readOnly: true),
    ],
)]
class PaymentMethodSchema {}
