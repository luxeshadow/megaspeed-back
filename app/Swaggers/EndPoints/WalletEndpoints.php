<?php

namespace App\Swaggers\EndPoints;

use OpenApi\Spec as OA;

#[OA\Tag(name: 'Wallets', description: 'Portefeuille de l’utilisateur connecté')]
#[OA\Operation(
    path: '/api/wallets/my',
    method: 'get',
    operationId: 'getMyWallet',
    tags: ['Wallets'],
    summary: 'Récupérer mon portefeuille',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    responses: [
        new OA\Response(response: 200, description: 'Portefeuille retourné', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', required: ['data'], properties: ['data' => new OA\Schema(ref: '#/components/schemas/Wallet')]))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Compte inactif'),
        new OA\Response(response: 404, description: 'Portefeuille introuvable'),
    ],
)]
class WalletEndpoints {}
