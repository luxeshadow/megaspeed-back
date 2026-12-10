<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'InteracInstructions',
    type: 'object',
    description: 'Coordonnées de démonstration à remplacer dans InteracDepositInfoEnum avant utilisation réelle.',
    required: ['email', 'message'],
    properties: [
        'email' => new OA\Schema(type: 'string', format: 'email', example: 'deposits@megaspeed.example'),
        'message' => new OA\Schema(type: 'string', example: 'DEP-550E8400-E29B-41D4-A716-446655440000', description: 'Référence unique du dépôt à copier dans le message Interac'),
        'security_question' => new OA\Schema(type: 'string', example: 'Quelle application utilisez-vous ?', description: 'Facultative : si la banque demande une question de sécurité'),
        'security_question_optional' => new OA\Schema(type: 'boolean', example: true),
        'security_answer' => new OA\Schema(type: 'string', example: 'MEGASPEED-DEMO', description: 'Facultative : si la banque demande une réponse de sécurité'),
        'security_answer_optional' => new OA\Schema(type: 'boolean', example: true),
    ],
)]
class InteracInstructionsSchema {}
