<?php

namespace App\Repositories\Contracts;

use App\Models\User;

interface UserRepositoryInterface{
    public function findByEmail(string $email): ?User;
    public function updateLastLogin(User $user) : bool;

    public function updatePassword(User $user, string $hashedPassword): bool;
}
