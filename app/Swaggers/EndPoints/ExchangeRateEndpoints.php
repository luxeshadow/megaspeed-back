<?php

namespace App\Swaggers\EndPoints;

use OpenApi\Spec as OA;

#[OA\Tag(name: 'ExchangeRates', description: 'Taux de change')]
#[OA\Operation(
    path: '/api/exchange-rates',
    method: 'get',
    operationId: 'listExchangeRates',
    tags: ['ExchangeRates'],
    summary: 'Liste paginée des taux de change',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    parameters: [
        new OA\Parameter(name: 'source_currency', in: 'query', schema: new OA\Schema(type: 'string', example: 'CAD')),
        new OA\Parameter(name: 'destination_currency', in: 'query', schema: new OA\Schema(type: 'string', example: 'XOF')),
        new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 100, default: 15)),
        new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer', minimum: 1, default: 1)),
    ],
    responses: [
        new OA\Response(response: 200, description: 'Taux retournés', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/ExchangeRateCollection'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 422, description: 'Données invalides ou paire de devises déjà utilisée'),
    ],
)]
#[OA\Operation(
    path: '/api/exchange-rates',
    method: 'post',
    operationId: 'storeExchangeRate',
    tags: ['ExchangeRates'],
    summary: 'Créer un taux de change — admin',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/StoreExchangeRateRequest'))),
    responses: [
        new OA\Response(response: 201, description: 'Taux créé', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/ExchangeRateResponse'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 422, description: 'Données invalides ou paire de devises déjà utilisée'),
    ],
)]
#[OA\Operation(
    path: '/api/exchange-rates/{exchange_rate}',
    method: 'get',
    operationId: 'showExchangeRate',
    tags: ['ExchangeRates'],
    summary: 'Consulter un taux de change',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    parameters: [new OA\Parameter(name: 'exchange_rate', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1))],
    responses: [
        new OA\Response(response: 200, description: 'Taux retourné', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/ExchangeRateResponse'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 404, description: 'Taux introuvable'),
    ],
)]
#[OA\Operation(
    path: '/api/exchange-rates/{exchange_rate}',
    method: 'patch',
    operationId: 'updateExchangeRate',
    tags: ['ExchangeRates'],
    summary: 'Modifier un taux de change — admin',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    parameters: [new OA\Parameter(name: 'exchange_rate', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1))],
    requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/UpdateExchangeRateRequest'))),
    responses: [
        new OA\Response(response: 200, description: 'Taux modifié', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/ExchangeRateResponse'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 404, description: 'Taux introuvable'),
        new OA\Response(response: 422, description: 'Données invalides ou paire de devises déjà utilisée'),
    ],
)]
#[OA\Operation(
    path: '/api/exchange-rates/{exchange_rate}',
    method: 'delete',
    operationId: 'deleteExchangeRate',
    tags: ['ExchangeRates'],
    summary: 'Supprimer un taux de change — admin',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    parameters: [new OA\Parameter(name: 'exchange_rate', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1))],
    responses: [
        new OA\Response(response: 200, description: 'Taux supprimé logiquement', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/MessageResponse'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 404, description: 'Taux introuvable'),
    ],
)]
class ExchangeRateEndpoints {}
