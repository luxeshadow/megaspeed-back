<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'WalletTransaction',
    title: 'WalletTransaction',
    type: 'object',
    required: ['wallet_id', 'reference', 'type', 'direction', 'amount', 'balance_before', 'balance_after'],
    properties: [
        'id' => new OA\Schema(type: 'integer', format: 'int64', readOnly: true, example: 1),
        'wallet_id' => new OA\Schema(type: 'integer', format: 'int64', example: 1),
        'reference' => new OA\Schema(type: 'string', maxLength: 255, example: 'WTX-20261203-0001'),
        'type' => new OA\Schema(type: 'string', enum: ['bonus', 'referral', 'deposit', 'transfer'], example: 'transfer'),
        'direction' => new OA\Schema(type: 'string', enum: ['credit', 'debit'], example: 'debit'),
        'amount' => new OA\Schema(type: 'string', description: 'Décimal à 2 chiffres après la virgule, sérialisé en chaîne.', example: '100.00'),
        'balance_before' => new OA\Schema(type: 'string', description: 'Décimal à 2 chiffres après la virgule, sérialisé en chaîne.', example: '100.00'),
        'balance_after' => new OA\Schema(type: 'string', description: 'Décimal à 2 chiffres après la virgule, sérialisé en chaîne.', example: '100.00'),
        'created_at' => new OA\Schema(type: 'string', format: 'date-time', readOnly: true, nullable: true, example: '2026-12-03T12:00:00.000000Z'),
        'deleted_at' => new OA\Schema(type: 'string', format: 'date-time', nullable: true, readOnly: true),
        'updated_at' => new OA\Schema(type: 'string', format: 'date-time', readOnly: true, nullable: true, example: '2026-12-03T12:00:00.000000Z'),
    ],
)]
class WalletTransactionSchema {}
