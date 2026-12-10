<?php

namespace App\Swaggers\EndPoints;

use OpenApi\Spec as OA;

#[OA\Tag(name: 'Recipients', description: 'Gestion des destinataires du compte connecté')]
#[OA\Operation(
    path: '/api/recipients',
    method: 'get',
    operationId: 'listRecipients',
    tags: ['Recipients'],
    summary: 'Lister ses destinataires ; tous pour un admin',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    parameters: [
        new OA\Parameter(name: 'is_favorite', in: 'query', schema: new OA\Schema(type: 'boolean')),
        new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 100, default: 15)),
        new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer', minimum: 1)),
    ],

    responses: [
        new OA\Response(response: 200, description: 'Opération effectuée', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/RecipientCollection'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 404, description: 'Destinataire introuvable'),
        new OA\Response(response: 422, description: 'Données invalides'),
    ],
)]
#[OA\Operation(
    path: '/api/recipients',
    method: 'post',
    operationId: 'createRecipient',
    tags: ['Recipients'],
    summary: 'Créer un destinataire et ses comptes opérateurs en une seule opération',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],

    requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/StoreRecipientRequest'))),
    responses: [
        new OA\Response(response: 201, description: 'Opération effectuée', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/RecipientResponse'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 404, description: 'Destinataire introuvable'),
        new OA\Response(response: 422, description: 'Données invalides'),
    ],
)]
#[OA\Operation(
    path: '/api/recipients/{recipient}',
    method: 'get',
    operationId: 'showRecipient',
    tags: ['Recipients'],
    summary: 'Consulter un destinataire — propriétaire ou admin',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    parameters: [new OA\Parameter(name: 'recipient', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1))],

    responses: [
        new OA\Response(response: 200, description: 'Opération effectuée', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/RecipientResponse'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 404, description: 'Destinataire introuvable'),
        new OA\Response(response: 422, description: 'Données invalides'),
    ],
)]
#[OA\Operation(
    path: '/api/recipients/{recipient}',
    method: 'put',
    operationId: 'updateRecipient',
    tags: ['Recipients'],
    summary: 'Modifier un destinataire — propriétaire uniquement',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    parameters: [new OA\Parameter(name: 'recipient', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1))],
    requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/UpdateRecipientRequest'))),
    responses: [
        new OA\Response(response: 200, description: 'Opération effectuée', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/RecipientResponse'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 404, description: 'Destinataire introuvable'),
        new OA\Response(response: 422, description: 'Données invalides'),
    ],
)]
#[OA\Operation(
    path: '/api/recipients/{recipient}',
    method: 'patch',
    operationId: 'patchRecipient',
    tags: ['Recipients'],
    summary: 'Modifier partiellement un destinataire — propriétaire uniquement',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    parameters: [new OA\Parameter(name: 'recipient', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1))],
    requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/UpdateRecipientRequest'))),
    responses: [
        new OA\Response(response: 200, description: 'Opération effectuée', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/RecipientResponse'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 404, description: 'Destinataire introuvable'),
        new OA\Response(response: 422, description: 'Données invalides'),
    ],
)]
#[OA\Operation(
    path: '/api/recipients/{recipient}',
    method: 'delete',
    operationId: 'deleteRecipient',
    tags: ['Recipients'],
    summary: 'Supprimer un destinataire en douceur — propriétaire ou admin',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    parameters: [new OA\Parameter(name: 'recipient', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1))],

    responses: [
        new OA\Response(response: 200, description: 'Opération effectuée', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: ['message' => new OA\Schema(type: 'string', example: 'Destinataire supprimé.')]))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 404, description: 'Destinataire introuvable'),
        new OA\Response(response: 422, description: 'Données invalides'),
    ],
)]
class RecipientEndpoints {}
