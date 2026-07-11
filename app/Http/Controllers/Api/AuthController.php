<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(LoginRequest $request): JsonResponse
    {
        $result = AuthService::getInstance()->login($request->validated());

        return $this->sendSuccessResponse([
            'token' => $result['token'],
            'user' => new UserResource($result['user']),
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        return $this->sendSuccessResponse(new UserResource($request->user()));
    }

    public function logout(Request $request): JsonResponse
    {
        AuthService::getInstance()->logout($request->user());

        return $this->sendNoContentResponse();
    }
}
