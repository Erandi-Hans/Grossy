<?php

namespace App\Http\Controllers\Auth;

use App\Factories\LoginRedirectFactory;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CustomAuthController extends Controller
{
    public function __construct(
        protected AuthService $authService
    ) {}

    public function login(LoginRequest $request): RedirectResponse
    {
        $user = $this->authService->attemptLogin(
            $request->only('email', 'password'),
            $request->boolean('remember')
        );

        $request->session()->regenerate();

        return LoginRedirectFactory::make($user->role)->redirect();
    }

    public function logout(Request $request): RedirectResponse
    {
        $this->authService->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}