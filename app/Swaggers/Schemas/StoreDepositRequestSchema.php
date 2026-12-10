<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'StoreDepositRequest',
    type: 'object',
    description: 'Crée un dépôt portefeuille en attente selon la méthode choisie. Interac est actuellement pris en charge. Aucun crédit à cette étape.',
    required: ['payment_method_id', 'amount'],
    properties: [
        'payment_method_id' => new OA\Schema(type: 'integer', example: 1, description: 'Identifiant de la méthode choisie dans payment_methods ; Interac est actuellement pris en charge'),
        'amount' => new OA\Schema(type: 'string', example: '100.00', description: 'Montant positif en CAD, au maximum 2 décimales'),
        'purpose' => new OA\Schema(type: 'string', enum: ['wallet'], default: 'wallet'),
    ],
)]
class StoreDepositRequestSchema {}
