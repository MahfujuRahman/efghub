<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\Auth\LoginRequest;
use App\Services\Api\V1\Auth\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends ApiController
{
    public function __construct(private readonly AuthService $authService) {}

    public function login(LoginRequest $request): JsonResponse
    {
        return $this->respondOk($this->authService->login($request), __('You are logged in.'));
    }

    public function logout(Request $request): JsonResponse
    {
        $this->authService->logout($request);

        return $this->respondOk(null, __('You are logged out.'));
    }
}
