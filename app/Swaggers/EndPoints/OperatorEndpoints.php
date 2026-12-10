<?php

namespace App\Swaggers\EndPoints;

use OpenApi\Spec as OA;

#[OA\Tag(name: 'Operators', description: 'Gestion des opérateurs')]
#[OA\Operation(
    path: '/api/operators',
    method: 'get',
    operationId: 'listOperators',
    tags: ['Operators'],
    summary: 'Liste paginée des opérateurs',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    parameters: [
        new OA\Parameter(name: 'country_id', in: 'query', description: 'Filtrer par pays', schema: new OA\Schema(type: 'integer')),
        new OA\Parameter(name: 'search', in: 'query', description: 'Recherche par nom', schema: new OA\Schema(type: 'string')),
        new OA\Parameter(name: 'status', in: 'query', schema: new OA\Schema(type: 'integer', enum: [0, 1])),
        new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 100, default: 15)),
        new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer', minimum: 1, default: 1)),
    ],
    responses: [
        new OA\Response(response: 200, description: 'Opérateurs retournés', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/OperatorCollection'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 422, description: 'Données invalides ou opérateur lié à un compte bénéficiaire'),
    ],
)]
#[OA\Operation(
    path: '/api/operators',
    method: 'post',
    operationId: 'storeOperator',
    tags: ['Operators'],
    summary: 'Créer un opérateur — admin',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'multipart/form-data', schema: new OA\Schema(ref: '#/components/schemas/StoreOperatorRequest'))),
    responses: [
        new OA\Response(response: 201, description: 'Opérateur créé', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/OperatorResponse'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 422, description: 'Données invalides ou opérateur lié à un compte bénéficiaire'),
    ],
)]
#[OA\Operation(
    path: '/api/operators/{operator}',
    method: 'get',
    operationId: 'showOperator',
    tags: ['Operators'],
    summary: 'Consulter un opérateur',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    parameters: [new OA\Parameter(name: 'operator', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1))],
    responses: [
        new OA\Response(response: 200, description: 'Opérateur retourné', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/OperatorResponse'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 404, description: 'Opérateur introuvable'),
    ],
)]
#[OA\Operation(
    path: '/api/operators/{operator}',
    method: 'post',
    operationId: 'updateOperatorWithLogo',
    tags: ['Operators'],
    summary: 'Modifier un opérateur et son logo — admin',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    parameters: [new OA\Parameter(name: 'operator', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1))],
    requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'multipart/form-data', schema: new OA\Schema(ref: '#/components/schemas/UpdateOperatorRequest'))),
    responses: [
        new OA\Response(response: 200, description: 'Opérateur modifié', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/OperatorResponse'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 404, description: 'Opérateur introuvable'),
        new OA\Response(response: 422, description: 'Données invalides ou opérateur lié à un compte bénéficiaire'),
    ],
)]
#[OA\Operation(
    path: '/api/operators/{operator}',
    method: 'delete',
    operationId: 'deleteOperator',
    tags: ['Operators'],
    summary: 'Supprimer un opérateur — admin',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    parameters: [new OA\Parameter(name: 'operator', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1))],
    responses: [
        new OA\Response(response: 200, description: 'Opérateur supprimé', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/MessageResponse'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 404, description: 'Opérateur introuvable'),
        new OA\Response(response: 422, description: 'Données invalides ou opérateur lié à un compte bénéficiaire'),
    ],
)]
class OperatorEndpoints {}
