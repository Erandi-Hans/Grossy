<?php
namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Str;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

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
public function paginateWithFilters(?string $search = null, ?string $role = null, int $perPage = 10): LengthAwarePaginator
{
    return User::query()
        ->when(filled($search), function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        })
        ->when(filled($role), fn ($query) => $query->where('role', $role))
        ->orderByDesc('created_at')
        ->paginate($perPage)
        ->withQueryString();
}

public function create(array $data): User
{
    return User::create($data);
}

public function update(User $user, array $data): bool
{
    return $user->update($data);
}

public function delete(User $user): bool
{
    return (bool) $user->delete();
}



public function invalidateSessions(User $user): void
{
    if (config('session.driver') === 'database') {
        DB::table('sessions')->where('user_id', $user->id)->delete();
    }
}

}