<?php

namespace App\Swaggers\EndPoints;

use OpenApi\Spec as OA;

#[OA\Tag(name: 'Countries', description: 'Gestion des pays')]
#[OA\Operation(
    path: '/api/countries',
    method: 'get',
    operationId: 'listCountries',
    tags: ['Countries'],
    summary: 'Liste paginée des pays',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    parameters: [
        new OA\Parameter(name: 'search', in: 'query', description: 'Recherche par nom', schema: new OA\Schema(type: 'string')),
        new OA\Parameter(name: 'status', in: 'query', schema: new OA\Schema(type: 'integer', enum: [0, 1])),
        new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 100, default: 15)),
        new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer', minimum: 1, default: 1)),
    ],
    responses: [
        new OA\Response(response: 200, description: 'Pays retournés', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/CountryCollection'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 422, description: 'Données invalides ou pays lié à un opérateur'),
    ],
)]
#[OA\Operation(
    path: '/api/countries',
    method: 'post',
    operationId: 'storeCountry',
    tags: ['Countries'],
    summary: 'Créer un pays — admin',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'multipart/form-data', schema: new OA\Schema(ref: '#/components/schemas/StoreCountryRequest'))),
    responses: [
        new OA\Response(response: 201, description: 'Pays créé', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/CountryResponse'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 422, description: 'Données invalides ou pays lié à un opérateur'),
    ],
)]
#[OA\Operation(
    path: '/api/countries/{country}',
    method: 'get',
    operationId: 'showCountry',
    tags: ['Countries'],
    summary: 'Consulter un pays',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    parameters: [new OA\Parameter(name: 'country', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1))],
    responses: [
        new OA\Response(response: 200, description: 'Pays retourné', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/CountryResponse'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 404, description: 'Pays introuvable'),
    ],
)]
#[OA\Operation(
    path: '/api/countries/{country}',
    method: 'post',
    operationId: 'updateCountryWithFlag',
    tags: ['Countries'],
    summary: 'Modifier un pays et son drapeau — admin',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    parameters: [new OA\Parameter(name: 'country', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1))],
    requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'multipart/form-data', schema: new OA\Schema(ref: '#/components/schemas/UpdateCountryRequest'))),
    responses: [
        new OA\Response(response: 200, description: 'Pays modifié', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/CountryResponse'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 404, description: 'Pays introuvable'),
        new OA\Response(response: 422, description: 'Données invalides ou pays lié à un opérateur'),
    ],
)]
#[OA\Operation(
    path: '/api/countries/{country}',
    method: 'delete',
    operationId: 'deleteCountry',
    tags: ['Countries'],
    summary: 'Supprimer un pays — admin',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    parameters: [new OA\Parameter(name: 'country', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1))],
    responses: [
        new OA\Response(response: 200, description: 'Pays supprimé', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/MessageResponse'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 404, description: 'Pays introuvable'),
        new OA\Response(response: 422, description: 'Données invalides ou pays lié à un opérateur'),
    ],
)]
class CountryEndpoints {}
