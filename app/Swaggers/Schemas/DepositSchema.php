<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'Deposit',
    type: 'object',
    required: ['id', 'user_id', 'payment_method_id', 'deposit_reference', 'purpose', 'amount', 'metadata', 'status'],
    properties: [
        'id' => new OA\Schema(type: 'integer', readOnly: true, example: 1),
        'user_id' => new OA\Schema(type: 'integer', readOnly: true, example: 1),
        'payment_method_id' => new OA\Schema(type: 'integer', example: 1),
        'payment_method' => new OA\Schema(ref: '#/components/schemas/PaymentMethod', readOnly: true),
        'deposit_reference' => new OA\Schema(type: 'string', readOnly: true, example: 'DEP-550E8400-E29B-41D4-A716-446655440000'),
        'payment_method_reference' => new OA\Schema(type: 'string', nullable: true, example: 'INTERAC-ABC123'),
        'purpose' => new OA\Schema(type: 'string', enum: ['wallet', 'transfer']),
        'amount' => new OA\Schema(type: 'string', description: 'Montant en CAD avec 2 décimales', example: '100.00'),
        'metadata' => new OA\Schema(type: 'object', properties: [
            'method' => new OA\Schema(type: 'string', example: 'interac', description: 'Nom normalisé de la méthode choisie'),
            'currency' => new OA\Schema(type: 'string', enum: ['CAD']),
            'instructions' => new OA\Schema(ref: '#/components/schemas/InteracInstructions'),
            'wallet_transaction_id' => new OA\Schema(type: 'integer', readOnly: true),
            'confirmed_by' => new OA\Schema(type: 'integer', readOnly: true),
        ]),
        'status' => new OA\Schema(type: 'string', enum: ['pending', 'completed', 'rejected']),
        'completed_at' => new OA\Schema(type: 'string', format: 'date-time', nullable: true, readOnly: true),
        'created_at' => new OA\Schema(type: 'string', format: 'date-time', nullable: true, readOnly: true),
        'updated_at' => new OA\Schema(type: 'string', format: 'date-time', nullable: true, readOnly: true),
        'deleted_at' => new OA\Schema(type: 'string', format: 'date-time', nullable: true, readOnly: true),
    ],
)]
class DepositSchema {}
