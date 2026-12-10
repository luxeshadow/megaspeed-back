<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'UpdateCountryRequest',
    type: 'object',
    description: 'Tous les champs sont facultatifs. Envoyer flag vide pour retirer le drapeau.',
    properties: [
        'name' => new OA\Schema(type: 'string', maxLength: 255, example: 'Sénégal'),
        'code' => new OA\Schema(type: 'string', minLength: 2, maxLength: 2, example: 'SN'),
        'currency' => new OA\Schema(type: 'string', minLength: 3, maxLength: 3, example: 'XOF'),
        'phone_code' => new OA\Schema(type: 'string', example: '+221'),
        'flag' => new OA\Schema(type: 'string', format: 'binary', nullable: true, description: 'Image PNG, JPG ou WebP, 2 Mo maximum'),
        'status' => new OA\Schema(type: 'string', enum: ['0', '1'], example: '1', description: '1 = actif, 0 = inactif'),
    ],
)]
class UpdateCountryRequestSchema {}
