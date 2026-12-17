<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\LoginUserAction;
use App\Actions\Auth\LoginUserByGoogleAction;
use App\Actions\Auth\LogoutUserAction;
use App\Actions\Auth\RegisterUserAction;
use App\Actions\Auth\ResendUserOtpAction;
use App\Actions\Auth\ResetUserPasswordAction;
use App\Actions\Auth\SendUserOtpAction;
use App\Actions\Auth\VerifyUserOtpAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginUserByGoogleRequest;
use App\Http\Requests\Auth\LoginUserRequest;
use App\Http\Requests\Auth\ResetUserPasswordRequest;
use App\Http\Requests\Auth\SendUserOtpRequest;
use App\Http\Requests\Auth\StoreUserRequest;
use App\Http\Requests\Auth\VerifyUserOtpRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(LoginUserRequest $request, LoginUserAction $action): JsonResponse
    {
        return response()->json($action->execute($request->validated()));
    }

    public function register(StoreUserRequest $request, RegisterUserAction $action): JsonResponse
    {
        return response()->json($action->execute($request->validated()), 201);
    }

    public function loginByGoogle(LoginUserByGoogleRequest $request, LoginUserByGoogleAction $action): JsonResponse
    {
        $data = $request->validated();

        return response()->json($action->execute($data['token'], $data['referral_code'] ?? null, (bool) ($data['has_accepted_policy'] ?? false)));
    }

    public function forgotPassword(SendUserOtpRequest $request, SendUserOtpAction $action): JsonResponse
    {
        $user = User::where('email', $request->validated('email'))->first();

        if ($user) {
            $action->execute($user);
        }

        return response()->json(['message' => 'Si un compte existe avec cette adresse, un code a été envoyé.']);
    }

    public function resendOtp(SendUserOtpRequest $request, ResendUserOtpAction $action): JsonResponse
    {
        $user = User::where('email', $request->validated('email'))->first();

        if ($user) {
            $action->execute($user);
        }

        return response()->json(['message' => 'Si un compte existe avec cette adresse, un nouveau code a été envoyé.']);
    }

    public function verifyOtp(VerifyUserOtpRequest $request, VerifyUserOtpAction $action): JsonResponse
    {
        $data = $request->validated();
        $token = $action->execute($data['email'], $data['otp']);

        return response()->json(['message' => 'Code vérifié.', 'token' => $token]);
    }

    public function resetPassword(ResetUserPasswordRequest $request, ResetUserPasswordAction $action): JsonResponse
    {
        $action->execute($request->validated());

        return response()->json(['message' => 'Votre mot de passe a été réinitialisé. Connectez-vous à nouveau.']);
    }

    public function logout(Request $request, LogoutUserAction $action): JsonResponse
    {
        $action->execute($request->user());

        return response()->json(['message' => 'Déconnexion réussie.']);
    }
}
