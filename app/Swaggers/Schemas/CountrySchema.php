<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'Country',
    type: 'object',
    required: ['id', 'name', 'code', 'currency', 'phone_code', 'status'],
    properties: [
        'id' => new OA\Schema(type: 'integer', readOnly: true, example: 1),
        'name' => new OA\Schema(type: 'string', example: 'Sénégal'),
        'code' => new OA\Schema(type: 'string', example: 'SN'),
        'currency' => new OA\Schema(type: 'string', example: 'XOF'),
        'phone_code' => new OA\Schema(type: 'string', example: '+221'),
        'flag' => new OA\Schema(type: 'string', nullable: true, example: 'countries/flags/drapeau.png'),
        'flag_url' => new OA\Schema(type: 'string', format: 'uri', nullable: true, readOnly: true, description: 'URL publique du drapeau'),
        'status' => new OA\Schema(type: 'boolean', example: true),
        'created_at' => new OA\Schema(type: 'string', format: 'date-time', nullable: true, readOnly: true),
        'deleted_at' => new OA\Schema(type: 'string', format: 'date-time', nullable: true, readOnly: true),
        'updated_at' => new OA\Schema(type: 'string', format: 'date-time', nullable: true, readOnly: true),
    ],
)]
class CountrySchema {}
