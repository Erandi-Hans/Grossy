<?php
namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Str;

class UserRepository implements UserRepositoryInterface{

public function findByEmail(string $email) : ?User
{
    return User::where('email',$email)->first();
}

public function updateLastLogin(User $user): bool
{
    return $user->update(
        ['last_login_at' => now(),]
    );
}

public function updatePassword(User $user, string $hashedPassword): bool
{
    return $user->forceFill([
        'password' => $hashedPassword,
        'remember_token' => Str::random(60),
    ])->save();
}
}