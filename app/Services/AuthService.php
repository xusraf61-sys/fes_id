<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Interfaces\ActivityLogRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    protected UserRepositoryInterface $userRepository;
    protected JwtService $jwtService;
    protected ActivityLogRepositoryInterface $activityLogRepository;

    public function __construct(
        UserRepositoryInterface $userRepository,
        JwtService $jwtService,
        ActivityLogRepositoryInterface $activityLogRepository
    ) {
        $this->userRepository = $userRepository;
        $this->jwtService = $jwtService;
        $this->activityLogRepository = $activityLogRepository;
    }

    /**
     * Authenticate user credentials and return a JWT token.
     */
    public function attemptLogin(string $email, string $password, ?string $ipAddress = null, ?string $userAgent = null): ?string
    {
        $user = $this->userRepository->findByEmail($email);

        if (!$user || !Hash::check($password, $user->password)) {
            $this->activityLogRepository->log(
                null,
                'failed_login_attempt',
                $ipAddress,
                $userAgent,
                ['email' => $email]
            );
            return null;
        }

        // Generate token payload
        $payload = [
            'uid' => $user->id,
            'role' => $user->role,
            'email' => $user->email,
        ];

        $token = $this->jwtService->generateToken($payload);

        $this->activityLogRepository->log(
            $user->id,
            'login_success',
            $ipAddress,
            $userAgent,
            []
        );

        return $token;
    }

    /**
     * Retrieve user matching a decrypted JWT token.
     */
    public function getUserFromToken(string $token): ?User
    {
        $payload = $this->jwtService->decodeToken($token);
        if (!$payload || !isset($payload['uid'])) {
            return null;
        }

        return $this->userRepository->find($payload['uid']);
    }
}
