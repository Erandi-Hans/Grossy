<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use DomainException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserService
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {}

    public function listUsers(?string $search = null, ?string $role = null): LengthAwarePaginator
    {
        return $this->userRepository->paginateWithFilters($search, $role, 10);
    }

    public function createUser(array $data): User
    {
        return $this->userRepository->create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'role'     => $data['role'],
            'password' => Hash::make($data['password']),
        ]);
    }

    public function updateUser(User $user, array $data, ?int $actorId): bool
    {

        if ($user->id === $actorId && $data['role'] !== 'admin') {
            throw new DomainException('You cannot remove Admin access from your own account.');
        }

        return $this->userRepository->update($user, [
            'name'  => $data['name'],
            'email' => $data['email'],
            'role'  => $data['role'],
        ]);
    }

    public function deleteUser(User $user, ?int $actorId): bool
    {
        if ($user->id === $actorId) {
            throw new DomainException('You cannot delete your own account while logged in.');
        }

        return DB::transaction(function () use ($user) {
            $this->userRepository->invalidateSessions($user);
            return $this->userRepository->delete($user);
        });
    }

    public function resetPassword(User $user, ?int $actorId): string
    {
        if ($user->id === $actorId) {
            throw new DomainException('Use your Profile page to change your own password.');
        }

 
        $temporaryPassword = Str::password(10, true, true, false, false);

        DB::transaction(function () use ($user, $temporaryPassword) {

            $this->userRepository->updatePassword($user, Hash::make($temporaryPassword));
            $this->userRepository->invalidateSessions($user);
        });

        return $temporaryPassword;
    }
}