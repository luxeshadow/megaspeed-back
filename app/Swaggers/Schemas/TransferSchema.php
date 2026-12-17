<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(
    component: 'Transfer',
    title: 'Transfer',
    type: 'object',
    required: ['sender_id', 'recipient_account_id', 'transfer_reference', 'funding_method', 'send_amount', 'source_currency', 'receive_amount', 'transfer_rate', 'destination_currency', 'status'],
    properties: [
        'id' => new OA\Schema(type: 'integer', format: 'int64', readOnly: true, example: 1),
        'sender_id' => new OA\Schema(type: 'integer', format: 'int64', example: 1),
        'recipient_account_id' => new OA\Schema(type: 'integer', format: 'int64', example: 1),
        'deposit' => new OA\Schema(ref: '#/components/schemas/Deposit', nullable: true, readOnly: true),
        'recipient_account' => new OA\Schema(ref: '#/components/schemas/RecipientAccount', readOnly: true),
        'deposit_id' => new OA\Schema(type: 'integer', format: 'int64', example: 1, nullable: true),
        'transfer_reference' => new OA\Schema(type: 'string', maxLength: 255, example: 'TRF-20261203-0001'),
        'funding_method' => new OA\Schema(type: 'string', enum: ['wallet', 'deposit'], example: 'deposit'),
        'send_amount' => new OA\Schema(type: 'string', description: 'Montant envoyé en CAD, maximum 50.00', example: '25.00'),
        'source_currency' => new OA\Schema(type: 'string', maxLength: 3, example: 'CAD'),
        'execution_method' => new OA\Schema(type: 'string', maxLength: 255, nullable: true),
        'execution_method_reference' => new OA\Schema(type: 'string', maxLength: 255, nullable: true),
        'receive_amount' => new OA\Schema(type: 'string', description: 'Décimal à 2 chiffres après la virgule, sérialisé en chaîne.', example: '100.00'),
        'transfer_rate' => new OA\Schema(type: 'string', description: 'Décimal à 6 chiffres après la virgule, sérialisé en chaîne.', example: '1.000000'),
        'destination_currency' => new OA\Schema(type: 'string', maxLength: 3, example: 'XOF'),
        'status' => new OA\Schema(type: 'string', enum: ['pending', 'ready_to_send', 'processing', 'completed', 'failed', 'cancelled'], example: 'pending'),
        'status_updated_at' => new OA\Schema(type: 'string', format: 'date-time', readOnly: true, nullable: true, description: 'Date de création ou du dernier changement de statut'),
        'created_at' => new OA\Schema(type: 'string', format: 'date-time', readOnly: true, nullable: true, example: '2026-12-03T12:00:00.000000Z'),
        'deleted_at' => new OA\Schema(type: 'string', format: 'date-time', nullable: true, readOnly: true),
        'updated_at' => new OA\Schema(type: 'string', format: 'date-time', readOnly: true, nullable: true, example: '2026-12-03T12:00:00.000000Z'),
    ],
)]
class TransferSchema {}
