<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Household;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    /**
     * Register a new parent account and issue a JWT.
     */
    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', Password::min(8)],
            'avatar_emoji' => ['nullable', 'string', 'max:10'],
            'locale' => ['nullable', 'string', 'in:fr,ar'],
        ]);

        $user = \App\Models\User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'verified' => 1,
        ]);

        // Pointly columns are not in the Wave fillable whitelist.
        $user->locale = $data['locale'] ?? 'fr';
        $user->avatar_emoji = $data['avatar_emoji'] ?? '👤';
        $user->save();

        $token = JWTAuth::fromUser($user);

        return response()->json([
            'token' => $token,
            'user' => $this->userPayload($user),
        ], 201);
    }

    /**
     * Authenticate a parent and return a JWT.
     */
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! $token = JWTAuth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ])) {
            throw ValidationException::withMessages([
                'email' => [__('pointly.auth.failed')],
            ]);
        }

        return $this->respondWithToken($token);
    }

    /**
     * Refresh the current JWT.
     */
    public function refresh(): JsonResponse
    {
        return $this->respondWithToken(JWTAuth::refresh());
    }

    /**
     * Send a password reset link.
     */
    public function forgotPassword(Request $request): JsonResponse
    {
        $request->validate(['email' => 'required|email']);

        $status = \Illuminate\Support\Facades\Password::broker()->sendResetLink(
            $request->only('email')
        );

        if ($status === \Illuminate\Support\Facades\Password::RESET_LINK_SENT) {
            return response()->json(['message' => __($status)]);
        }

        throw ValidationException::withMessages([
            'email' => [__($status)],
        ]);
    }

    /**
     * Invalidate the current JWT (logout).
     */
    public function logout(): JsonResponse
    {
        JWTAuth::invalidate(JWTAuth::getToken());

        return response()->json(['message' => __('pointly.auth.logged_out')]);
    }

    /**
     * Current authenticated parent.
     */
    public function me(): JsonResponse
    {
        return response()->json([
            'user' => $this->userPayload(JWTAuth::user()),
        ]);
    }

    /**
     * Build the public user representation consumed by the mobile client.
     */
    private function userPayload(\App\Models\User $user): array
    {
        $membership = $user->householdMembership;
        $household = $user->household();

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'username' => $user->username,
            'avatar_emoji' => $user->avatar_emoji ?? '👤',
            'locale' => $user->locale ?? 'fr',
            'role' => $membership?->role->value,
            'has_household' => filled($household),
            'household_id' => $household?->id,
            'onboarding_completed' => (bool) ($household?->onboarding_completed),
        ];
    }

    private function respondWithToken(string $token): JsonResponse
    {
        return response()->json([
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => JWTAuth::factory()->getTTL() * 60,
            'user' => $this->userPayload(JWTAuth::user()),
        ]);
    }
}
