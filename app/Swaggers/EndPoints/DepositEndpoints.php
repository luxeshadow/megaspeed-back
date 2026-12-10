<?php

namespace App\Swaggers\EndPoints;

use OpenApi\Spec as OA;

#[OA\Tag(name: 'Deposits', description: 'Dépôts portefeuille selon la méthode de paiement choisie, confirmés manuellement')]
#[OA\Operation(
    path: '/api/deposits',
    method: 'get',
    operationId: 'listDeposits',
    tags: ['Deposits'],
    summary: 'Lister ses dépôts ; tous les dépôts pour un admin',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    parameters: [
        new OA\Parameter(name: 'status', in: 'query', schema: new OA\Schema(type: 'string', enum: ['pending', 'completed', 'rejected'])),
        new OA\Parameter(name: 'purpose', in: 'query', schema: new OA\Schema(type: 'string', enum: ['wallet', 'transfer'])),
        new OA\Parameter(name: 'payment_method_id', in: 'query', schema: new OA\Schema(type: 'integer')),
        new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 100, default: 15)),
        new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer', minimum: 1, default: 1)),
    ],
    responses: [
        new OA\Response(response: 200, description: 'Dépôts retournés', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/DepositCollection'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 422, description: 'Données invalides ou opération refusée'),
    ],
)]
#[OA\Operation(
    path: '/api/deposits',
    method: 'post',
    operationId: 'createWalletDeposit',
    tags: ['Deposits'],
    summary: 'Créer un dépôt portefeuille et recevoir les instructions de paiement',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/StoreDepositRequest'))),
    responses: [
        new OA\Response(response: 201, description: 'Demande en attente ; aucun crédit effectué', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/DepositResponse'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 404, description: 'Dépôt, méthode de paiement ou portefeuille introuvable'),
        new OA\Response(response: 422, description: 'Données invalides ou opération refusée'),
    ],
)]
#[OA\Operation(
    path: '/api/deposits/{deposit}',
    method: 'get',
    operationId: 'showDeposit',
    tags: ['Deposits'],
    summary: 'Consulter un dépôt et ses instructions',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    parameters: [new OA\Parameter(name: 'deposit', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1))],
    responses: [
        new OA\Response(response: 200, description: 'Dépôt retourné', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/DepositResponse'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 404, description: 'Dépôt, méthode de paiement ou portefeuille introuvable'),
    ],
)]
#[OA\Operation(
    path: '/api/deposits/{deposit}/complete',
    method: 'post',
    operationId: 'completeDeposit',
    tags: ['Deposits'],
    summary: 'Confirmer la réception du virement — admin',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    parameters: [new OA\Parameter(name: 'deposit', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1))],
    requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/CompleteDepositRequest'))),
    responses: [
        new OA\Response(response: 200, description: 'Dépôt confirmé et portefeuille CAD crédité sans double versement', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/DepositResponse'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 404, description: 'Dépôt, méthode de paiement ou portefeuille introuvable'),
        new OA\Response(response: 422, description: 'Données invalides ou opération refusée'),
    ],
)]
#[OA\Operation(
    path: '/api/deposits/{deposit}/reject',
    method: 'post',
    operationId: 'rejectDeposit',
    tags: ['Deposits'],
    summary: 'Annuler un dépôt en attente — admin',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    parameters: [new OA\Parameter(name: 'deposit', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1))],
    responses: [
        new OA\Response(response: 200, description: 'Statut passé à rejected, sans versement ni motif requis', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/DepositResponse'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 404, description: 'Dépôt, méthode de paiement ou portefeuille introuvable'),
        new OA\Response(response: 422, description: 'Données invalides ou opération refusée'),
    ],
)]
class DepositEndpoints {}
