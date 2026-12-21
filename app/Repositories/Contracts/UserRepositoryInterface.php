<?php

namespace App\Repositories\Contracts;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

use App\Models\User;

interface UserRepositoryInterface{
    public function findByEmail(string $email): ?User;
    public function updateLastLogin(User $user) : bool;

    public function updatePassword(User $user, string $hashedPassword): bool;

    public function paginateWithFilters(?string $search = null, ?string $role = null, int $perPage = 10): LengthAwarePaginator;

public function create(array $data): User;

public function update(User $user, array $data): bool;

public function delete(User $user): bool;



public function invalidateSessions(User $user): void;

    
}
