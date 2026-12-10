<?php

namespace App\Swaggers\EndPoints;

use OpenApi\Spec as OA;

#[OA\Tag(name: 'PaymentMethods', description: 'Méthodes de paiement')]
#[OA\Operation(
    path: '/api/payment-methods',
    method: 'get',
    operationId: 'listPaymentMethods',
    tags: ['PaymentMethods'],
    summary: 'Liste paginée des méthodes de paiement',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    parameters: [
        new OA\Parameter(name: 'search', in: 'query', schema: new OA\Schema(type: 'string')),
        new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 100, default: 15)),
        new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer', minimum: 1, default: 1)),
    ],
    responses: [
        new OA\Response(response: 200, description: 'Méthodes retournées', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/PaymentMethodCollection'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 422, description: 'Données invalides ou méthode liée à un dépôt'),
    ],
)]
#[OA\Operation(
    path: '/api/payment-methods',
    method: 'post',
    operationId: 'storePaymentMethod',
    tags: ['PaymentMethods'],
    summary: 'Créer une méthode de paiement — admin',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'multipart/form-data', schema: new OA\Schema(ref: '#/components/schemas/StorePaymentMethodRequest'))),
    responses: [
        new OA\Response(response: 201, description: 'Méthode créée', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/PaymentMethodResponse'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 422, description: 'Données invalides ou méthode liée à un dépôt'),
    ],
)]
#[OA\Operation(
    path: '/api/payment-methods/{payment_method}',
    method: 'get',
    operationId: 'showPaymentMethod',
    tags: ['PaymentMethods'],
    summary: 'Consulter une méthode de paiement',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    parameters: [new OA\Parameter(name: 'payment_method', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1))],
    responses: [
        new OA\Response(response: 200, description: 'Méthode retournée', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/PaymentMethodResponse'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 404, description: 'Méthode introuvable'),
    ],
)]
#[OA\Operation(
    path: '/api/payment-methods/{payment_method}',
    method: 'post',
    operationId: 'updatePaymentMethodWithLogo',
    tags: ['PaymentMethods'],
    summary: 'Modifier une méthode et son logo — admin',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    parameters: [new OA\Parameter(name: 'payment_method', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1))],
    requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'multipart/form-data', schema: new OA\Schema(ref: '#/components/schemas/UpdatePaymentMethodRequest'))),
    responses: [
        new OA\Response(response: 200, description: 'Méthode modifiée', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/PaymentMethodResponse'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 404, description: 'Méthode introuvable'),
        new OA\Response(response: 422, description: 'Données invalides ou méthode liée à un dépôt'),
    ],
)]
#[OA\Operation(
    path: '/api/payment-methods/{payment_method}',
    method: 'delete',
    operationId: 'deletePaymentMethod',
    tags: ['PaymentMethods'],
    summary: 'Supprimer une méthode de paiement — admin',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    parameters: [new OA\Parameter(name: 'payment_method', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1))],
    responses: [
        new OA\Response(response: 200, description: 'Méthode supprimée', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/MessageResponse'))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 403, description: 'Accès refusé'),
        new OA\Response(response: 404, description: 'Méthode introuvable'),
        new OA\Response(response: 422, description: 'Données invalides ou méthode liée à un dépôt'),
    ],
)]
class PaymentMethodEndpoints {}
