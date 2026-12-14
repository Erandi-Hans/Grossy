<?php

namespace App\Repositories\Conracts;

use App\Models\User;

interface UserRepositoryInterface{
    public function findByEmail(string $email): ?User;
    public function updateLastLogin(User $user) : bool;
}
