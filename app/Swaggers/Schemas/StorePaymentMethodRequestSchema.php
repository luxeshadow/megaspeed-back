<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'StorePaymentMethodRequest',
    type: 'object',
    required: ['name'],
    properties: [
        'name' => new OA\Schema(type: 'string', maxLength: 255, example: 'Interac'),
        'description' => new OA\Schema(type: 'string', nullable: true, example: 'Paiement par virement Interac'),
        'logo' => new OA\Schema(type: 'string', format: 'binary', nullable: true, description: 'Image PNG, JPG ou WebP, 2 Mo maximum'),
    ],
)]
class StorePaymentMethodRequestSchema {}
