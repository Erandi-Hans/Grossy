<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {}

    public function attemptLogin(array $credentials, bool $remember = false): User
    {
        $user = $this->userRepository->findByEmail($credentials['email']);

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        Auth::login($user, $remember);
        request()->session()->regenerate();

        // UserObserver::updated() එකෙන් login_logs table එකට auto-log වෙනවා
        $user->forceFill([
            'last_login_at' => now(),
        ])->save();

        return $user;
    }

    

    public function logout(): void
{
    Auth::guard('web')->logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();
}
}