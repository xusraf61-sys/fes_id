<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Authenticate and generate a token.
     */
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $ipAddress = $request->ip();
        $userAgent = $request->userAgent();

        $token = $this->authService->attemptLogin(
            $request->input('email'),
            $request->input('password'),
            $ipAddress,
            $userAgent
        );

        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Email yoki parol xato.'
            ], 401);
        }

        $user = $this->authService->getUserFromToken($token);

        return response()->json([
            'success' => true,
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'photo' => $user->photo,
                'student' => $user->student ? [
                    'student_number' => $user->student->student_number,
                    'group' => $user->student->group ? [
                        'id' => $user->student->group->id,
                        'name' => $user->student->group->name,
                    ] : null,
                ] : null,
            ],
        ]);
    }

    /**
     * Get details of the currently authenticated user.
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Avtorizatsiyadan o\'tilmagan.'
            ], 401);
        }

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'photo' => $user->photo,
                'student' => $user->student ? [
                    'student_number' => $user->student->student_number,
                    'group' => $user->student->group ? [
                        'id' => $user->student->group->id,
                        'name' => $user->student->group->name
                    ] : null
                ] : null
            ]
        ]);
    }

    /**
     * Log out the current user session.
     */
    public function logout(Request $request): JsonResponse
    {
        // Custom token-based logs don't need back-end session invalidation, just log the audit.
        return response()->json([
            'success' => true,
            'message' => 'Tizimdan muvaffaqiyatli chiqildi.'
        ]);
    }
}
