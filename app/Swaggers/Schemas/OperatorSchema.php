<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'Operator',
    type: 'object',
    required: ['id', 'country_id', 'name', 'code', 'status'],
    properties: [
        'id' => new OA\Schema(type: 'integer', readOnly: true, example: 1),
        'country_id' => new OA\Schema(type: 'integer', example: 1),
        'country' => new OA\Schema(ref: '#/components/schemas/Country', readOnly: true),
        'name' => new OA\Schema(type: 'string', example: 'Orange Money'),
        'code' => new OA\Schema(type: 'string', example: 'ORANGE_SN'),
        'logo' => new OA\Schema(type: 'string', nullable: true, example: 'operators/logos/logo.png'),
        'logo_url' => new OA\Schema(type: 'string', format: 'uri', nullable: true, readOnly: true, description: 'URL publique du logo'),
        'status' => new OA\Schema(type: 'boolean', example: true),
        'created_at' => new OA\Schema(type: 'string', format: 'date-time', nullable: true, readOnly: true),
        'deleted_at' => new OA\Schema(type: 'string', format: 'date-time', nullable: true, readOnly: true),
        'updated_at' => new OA\Schema(type: 'string', format: 'date-time', nullable: true, readOnly: true),
    ],
)]
class OperatorSchema {}
