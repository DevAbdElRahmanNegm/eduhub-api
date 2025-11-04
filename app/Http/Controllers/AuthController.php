<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\AuthResource;
use App\Http\Resources\UserResource;
use App\Services\UserService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    use ApiResponse;

    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        $result = $this->userService->register($request->validated());

        return $this->createdResponse(
            new AuthResource($result['user'], $result['token']),
            'User registered successfully'
        );
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->userService->login($request->validated());

        if (! $result) {
            return $this->unauthorizedResponse('Invalid credentials');
        }

        return $this->successResponse(
            new AuthResource($result['user'], $result['token']),
            'Login successful'
        );
    }

    public function logout(): JsonResponse
    {
        $this->userService->logout();

        return $this->successResponse(null, 'Successfully logged out');
    }

    public function refresh(): JsonResponse
    {
        $token = $this->userService->refresh();
        $user = $this->userService->getAuthenticatedUser();

        return $this->successResponse(
            new AuthResource($user, $token),
            'Token refreshed successfully'
        );
    }

    public function profile(): JsonResponse
    {
        $user = $this->userService->getAuthenticatedUser();

        return $this->successResponse(
            new UserResource($user),
            'User retrieved successfully'
        );
    }
}
