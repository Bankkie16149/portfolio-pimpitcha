<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    private const TOKEN_TTL_MINUTES = 60;

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'error' => 'Invalid email or password.',
            ], 401);
        }

        // Prune expired tokens to keep personal_access_tokens clean
        $user->tokens()
            ->where(function ($query) {
                $query->whereNotNull('expires_at')
                    ->where('expires_at', '<=', now());
            })
            ->orWhere(function ($query) use ($user) {
                $query->where('tokenable_id', $user->id)
                    ->where('tokenable_type', $user->getMorphClass())
                    ->whereNull('expires_at')
                    ->where('created_at', '<=', now()->subMinutes(self::TOKEN_TTL_MINUTES));
            })
            ->delete();

        $expiresAt = now()->addMinutes(self::TOKEN_TTL_MINUTES);
        $token = $user->createToken('admin-dashboard', ['*'], $expiresAt)->plainTextToken;

        return response()->json([
            'token' => $token,
            'expires_at' => $expiresAt->toIso8601String(),
            'expires_in' => self::TOKEN_TTL_MINUTES * 60,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['success' => true]);
    }
}
