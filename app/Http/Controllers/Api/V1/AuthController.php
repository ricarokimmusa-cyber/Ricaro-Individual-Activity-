<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use App\Traits\ApiResponses;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    use ApiResponses;

    // Register a new user
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = JWTAuth::fromUser($user);

        return $this->success('User registered successfully.', [
            'user' => $user,
            'token' => $token,
            'token_type' => 'bearer',
        ], 201);
    }

    // Login user
    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->validated();

        if (!$token = auth('api')->attempt($credentials)) {
            return $this->error('Invalid email or password.', 401);
        }

        return $this->success('Login successful.', [
            'user' => auth('api')->user(),
            'token' => $token,
            'token_type' => 'bearer',
        ]);
    }

    // Get authenticated user
    public function me(): JsonResponse
    {
        return $this->success('User retrieved successfully.', [
            'user' => auth('api')->user(),
        ]);
    }

    // Logout user
    public function logout(): JsonResponse
    {
        auth('api')->logout();

        return $this->success('Successfully logged out.', null);
    }
}
