<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApiAuthRegisterRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(ApiAuthRegisterRequest $request): JsonResponse
    {
        $data = $request->validated();
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
        return $this->issueToken($user, 201);
    }

    public function login(): JsonResponse
    {
        $credentials = request(['email', 'password']);

        if (!auth()->attempt($credentials)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        return $this->issueToken(auth()->user());
    }

    private function issueToken(User $user, int $status = 200): JsonResponse
    {
        $token = bin2hex(random_bytes(32));
        $user->api_token = hash('sha256', $token);
        $user->save();
        return response()->json([
            'token'      => $token,
            'token_type' => 'Bearer',
            'user_name'  => $user->name,
            'user_email' => $user->email,
        ], $status);
    }

    public function logout(): JsonResponse
    {
        auth()->user()->update(['api_token' => null]);
        return response()->json(['message' => 'Успешный выход из системы']);
    }

}
