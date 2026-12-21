<?php 

namespace App\Services;

use App\Models\User; 
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function __construct(
        protected UserRepositoryInterface $userRepository
    ){}
    
        public function attemptLogin(array $credentials,bool $remember = false)
        {
            $user = $this->userRepository->findByEmail($credentials['email']);

            if(! $user || ! Auth::attempt($credentials, $remember))
                {
                    throw ValidationException::withMessages([
                        'email'=> __('auth.failed'),
                        ]);
                }
                
                $this->userRepository->updateLastLogin($user);
                return $user;
        }

        public function logout(): void
        {
            Auth::logout();
        }
    
}