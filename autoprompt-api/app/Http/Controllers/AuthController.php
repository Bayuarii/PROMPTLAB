<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Services\RegisterService;
use App\Services\LoginService;
use App\Services\LogoutService;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\LogoutRequest;
use Illuminate\Support\Facades\Password;
use App\Services\ForgotPasswordService;
use App\Services\ResetPasswordService;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Resources\UserResource;
class AuthController extends Controller {

    public function register(
        RegisterRequest $request,
        RegisterService $service
    ): JsonResponse {
        $result = $service->execute($request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'user registered successfully',
            'data' => [
                'user' => new UserResource($result['user']),
                'token' => $result['token']
            ]
        ], 201);
    }

    public function login(
        LoginRequest $request,
        LoginService $service
    ): JsonResponse {
            $result = $service->execute($request->validated());
            
            return response()->json([
                'status' => 'success',
                'message' => 'login successful',
                'data' => [
                    'user' => new UserResource($result['user']),
                    'token' => $result['token']
                ]
            ]); 
        }

    public function logout(
        LogoutRequest $request,
        LogoutService $service
    ): JsonResponse {
        $service->execute($request->user());

        return response()->json([
            'status' => 'success',
            'message' => 'Logged out successfully'
        ]);
    }

    public function forgotPassword(
        forgotPasswordRequest $request,
        forgotPasswordService $service
    ): JsonResponse {
        $status = $service->execute($request->email);

        if($status ==  Password::RESET_LINK_SENT) {
            return response() -> json ([
                'status' => 'success',
                'message' => 'Reset link sent to email.'
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Unable to send reset link'
        ], 400);
    }

    public function resetPassword(
        resetPasswordRequest $request
    ): JsonResponse {
        $user = \App\Models\User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Email belum terdaftar'
            ], 400);
        }

        $user->password = \Illuminate\Support\Facades\Hash::make($request->password);
        $user->save();

        return response()->json([
            'status' => 'success',
            'message' => 'password reset successfully'
        ]);
    }
}

