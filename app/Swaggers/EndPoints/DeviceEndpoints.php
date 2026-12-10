<?php

namespace App\Swaggers\EndPoints;

use OpenApi\Spec as OA;

#[OA\Tag(name: 'Devices', description: 'Enregistrement des appareils pour les notifications push')]
#[OA\Operation(
    path: '/api/devices',
    method: 'post',
    operationId: 'createDevice',
    tags: ['Devices'],
    summary: 'Enregistrer un appareil pour le compte connecté',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(
        type: 'object',
        required: ['device_token', 'platform'],
        properties: [
            'device_token' => new OA\Schema(type: 'string', maxLength: 4096, description: 'Token FCM fourni par Firebase Messaging'),
            'device_name' => new OA\Schema(type: 'string', maxLength: 255, nullable: true, example: 'iPhone'),
            'platform' => new OA\Schema(type: 'string', maxLength: 255, example: 'ios'),
        ],
    ))),
    responses: [
        new OA\Response(response: 201, description: 'Appareil enregistré', content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: ['data' => new OA\Schema(ref: '#/components/schemas/Device')]))),
        new OA\Response(response: 401, description: 'Non authentifié'),
        new OA\Response(response: 422, description: 'Données invalides ou token déjà enregistré'),
    ],
)]
class DeviceEndpoints {}
