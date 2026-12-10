<?php

namespace App\Swaggers\EndPoints;

use OpenApi\Spec as OA;

#[OA\Tag(name: 'Auth', description: 'Authentification')]
#[OA\Operation(
    path: '/api/auth/register',
    method: 'post',
    operationId: 'register',
    tags: ['Auth'],
    summary: 'Créer un compte et son portefeuille crédité de 5 CAD',
    security: [],
    requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(
        mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/RegisterRequest'),
    )),
    responses: [
        new OA\Response(response: 201, description: 'Compte créé', content: new OA\MediaType(
            mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/AuthResponse'),
        )),
        new OA\Response(response: 422, description: 'Données invalides ou opération refusée'),
        new OA\Response(response: 429, description: 'Trop de demandes ou de tentatives'),
    ],
)]
#[OA\Operation(
    path: '/api/auth/login',
    method: 'post',
    operationId: 'login',
    tags: ['Auth'],
    summary: 'Se connecter par e-mail ou username, sans OTP',
    security: [],
    requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(
        mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/LoginRequest'),
    )),
    responses: [
        new OA\Response(response: 200, description: 'Connexion réussie', content: new OA\MediaType(
            mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/AuthResponse'),
        )),
        new OA\Response(response: 422, description: 'Données invalides ou opération refusée'),
        new OA\Response(response: 429, description: 'Trop de demandes ou de tentatives'),
    ],
)]
#[OA\Operation(
    path: '/api/auth/login/google',
    method: 'post',
    operationId: 'loginByGoogle',
    tags: ['Auth'],
    summary: 'Se connecter avec Google',
    security: [],
    requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(
        mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/GoogleLoginRequest'),
    )),
    responses: [
        new OA\Response(response: 200, description: 'Connexion réussie ; bonus de 5 CAD uniquement pour un nouveau compte', content: new OA\MediaType(
            mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/AuthResponse'),
        )),
        new OA\Response(response: 401, description: 'Token Google invalide'),
        new OA\Response(response: 403, description: 'Compte inactif'),
        new OA\Response(response: 422, description: 'Données invalides ou opération refusée'),
        new OA\Response(response: 429, description: 'Trop de demandes ou de tentatives'),
    ],
)]
#[OA\Operation(
    path: '/api/auth/forgot-password',
    method: 'post',
    operationId: 'forgotPassword',
    tags: ['Auth'],
    summary: 'Envoyer le code de réinitialisation par e-mail',
    security: [],
    requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(
        mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/SendOtpRequest'),
    )),
    responses: [
        new OA\Response(response: 200, description: 'Un code de 6 caractères valable 10 minutes est envoyé si le compte existe', content: new OA\MediaType(
            mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/MessageResponse'),
        )),
        new OA\Response(response: 422, description: 'Données invalides ou opération refusée'),
        new OA\Response(response: 429, description: 'Trop de demandes ou de tentatives'),
    ],
)]
#[OA\Operation(
    path: '/api/auth/resend-otp',
    method: 'post',
    operationId: 'resendOtp',
    tags: ['Auth'],
    summary: 'Renvoyer un nouveau code',
    security: [],
    requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(
        mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/SendOtpRequest'),
    )),
    responses: [
        new OA\Response(response: 200, description: 'Le nouveau code remplace le précédent', content: new OA\MediaType(
            mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/MessageResponse'),
        )),
        new OA\Response(response: 422, description: 'Données invalides ou opération refusée'),
        new OA\Response(response: 429, description: 'Trop de demandes ou de tentatives'),
    ],
)]
#[OA\Operation(
    path: '/api/auth/verify-otp',
    method: 'post',
    operationId: 'verifyOtp',
    tags: ['Auth'],
    summary: 'Vérifier le code et obtenir un token de réinitialisation',
    security: [],
    requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(
        mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/VerifyOtpRequest'),
    )),
    responses: [
        new OA\Response(response: 200, description: 'Code vérifié ; le token retourné permet de changer le mot de passe', content: new OA\MediaType(
            mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/OtpVerificationResponse'),
        )),
        new OA\Response(response: 422, description: 'Données invalides ou opération refusée'),
        new OA\Response(response: 429, description: 'Trop de demandes ou de tentatives'),
    ],
)]
#[OA\Operation(
    path: '/api/auth/reset-password',
    method: 'post',
    operationId: 'resetPassword',
    tags: ['Auth'],
    summary: 'Réinitialiser le mot de passe',
    security: [],
    requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(
        mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/ResetPasswordRequest'),
    )),
    responses: [
        new OA\Response(response: 200, description: 'Mot de passe modifié ; les anciennes connexions sont révoquées', content: new OA\MediaType(
            mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/MessageResponse'),
        )),
        new OA\Response(response: 422, description: 'Données invalides ou opération refusée'),
        new OA\Response(response: 429, description: 'Trop de demandes ou de tentatives'),
    ],
)]
#[OA\Operation(
    path: '/api/auth/logout',
    method: 'post',
    operationId: 'logout',
    tags: ['Auth'],
    summary: 'Se déconnecter de cet appareil',
    security: [new OA\Security\Requirement(scheme: 'sanctum')],
    responses: [
        new OA\Response(response: 200, description: 'Token actuel supprimé', content: new OA\MediaType(
            mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/MessageResponse'),
        )),
        new OA\Response(response: 401, description: 'Non authentifié'),
    ],
)]
class AuthEndpoints {}
