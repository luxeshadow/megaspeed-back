<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'UpdateRecipientRequest',
    type: 'object',

    properties: [
        'fullname' => new OA\Schema(type: 'string', maxLength: 255, example: 'Alice Dupont'),
        'is_favorite' => new OA\Schema(type: 'boolean', example: false),
    ],
)]
class UpdateRecipientRequestSchema {}
