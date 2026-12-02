<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\AuthService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    use ApiResponse;

    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->authService->login($request->validated());

        return $this->success([
            'user' => $result['user'],
            'access_token' => $result['token'],
            'tenant_id' => tenant('id'),
            'token_type' => $result['token_type'],
        ], 'Login successful');
    }

    public function logout(): JsonResponse
    {
        JWTAuth::invalidate(JWTAuth::getToken());

        return $this->success(null, 'Successfully logged out');
    }

    public function refresh(): JsonResponse
    {
        $newToken = JWTAuth::parseToken()->refresh();

        return $this->success([
            'access_token' => $newToken,
            'token_type' => 'bearer',
        ], 'Token refreshed successfully');
    }

    public function profile(): JsonResponse
    {
        return $this->success(
            auth()->user()->load('branch', 'roles'),
            'Profile retrieved successfully'
        );
    }
}
