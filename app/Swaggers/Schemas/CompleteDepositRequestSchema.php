<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'CompleteDepositRequest',
    type: 'object',
    required: ['payment_method_reference'],
    properties: [
        'payment_method_reference' => new OA\Schema(type: 'string', maxLength: 255, example: 'INTERAC-ABC123', description: 'Référence bancaire du virement réellement reçu et contrôlé par l’admin'),
    ],
)]
class CompleteDepositRequestSchema {}
