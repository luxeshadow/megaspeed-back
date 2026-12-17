<?php

namespace App\Swaggers\Schemas;

use OpenApi\Spec as OA;

#[OA\Schema(component: 'CreateWalletTransferRequest', type: 'object', required: ['recipient_account_id', 'send_amount'], properties: ['recipient_account_id' => new OA\Schema(type: 'integer', example: 1),
    'send_amount' => new OA\Schema(type: 'number', exclusiveMinimum: 0, maximum: 50, example: 25, description: 'Montant en CAD, maximum deux décimales'), ])]
class CreateWalletTransferRequestSchema {}
