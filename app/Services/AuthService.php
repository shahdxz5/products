<?php

namespace App\Services;

use App\Mail\WelcomeMail;
use App\Repositories\Contracts\AuthRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthService
{
    protected AuthRepositoryInterface $authRepository;

    public function __construct(AuthRepositoryInterface $authRepository){
        $this->authRepository = $authRepository;
    }

    public function register(array $data): array{
        $user = $this->authRepository->createUser($data);

        try {
            Mail::to($user->email)->send(new WelcomeMail($user));
        } catch (\Throwable $e) {
            Log::error('Welcome email failed: ' . $e->getMessage());
        }

        $token = JWTAuth::fromUser($user);

        return [
            'user'  => $user,
            'token' => $token,
        ];
    }
    public function login(array $data): ?array{
        $token = JWTAuth::attempt($data);

        if (!$token){
            return null;
        }
    return ['token' => $token];
    }
    public function logout(): void{
        JWTAuth::invalidate(JWTAuth::getToken());
    }

    public function forgotPassword(string $email): void{
        Password::sendResetLink(['email' => $email]);
    }

    public function resetPassword(array $data): string{
        return Password::reset($data, function ($user, $password) {
            $this->authRepository->updatePassword($user, $password);
        });
    }
}
