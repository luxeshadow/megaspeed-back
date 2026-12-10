<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'UpdateOperatorRequest',
    type: 'object',
    description: 'Champs facultatifs. Envoyer logo vide pour retirer le logo.',
    properties: [
        'country_id' => new OA\Schema(type: 'integer', example: 1),
        'name' => new OA\Schema(type: 'string', maxLength: 255, example: 'Orange Money'),
        'code' => new OA\Schema(type: 'string', maxLength: 255, example: 'ORANGE_SN'),
        'logo' => new OA\Schema(type: 'string', format: 'binary', nullable: true, description: 'Image PNG, JPG ou WebP, 2 Mo maximum'),
        'status' => new OA\Schema(type: 'string', enum: ['0', '1'], example: '1'),
    ],
)]
class UpdateOperatorRequestSchema {}
