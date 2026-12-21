<?php

namespace App\Observers;

use App\Models\LoginLog;
use App\Models\PasswordResetLog;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserObserver
{
    public function updated(User $user): void
    {
        if ($user->wasChanged('last_login_at') && $user->last_login_at !== null) {
            LoginLog::create([
                'user_id'      => $user->id,
                'ip_address'   => request()->ip(),
                'user_agent'   => request()->userAgent(),
                'logged_in_at' => $user->last_login_at,
            ]);
        }

        if ($user->wasChanged('password')) {
            $actorId = Auth::id();

            $method = match (true) {
                app()->runningInConsole() => 'cli_recovery',
                $actorId === $user->id => 'self_change',
                default => 'admin_reset',
            };

            PasswordResetLog::create([
                'user_id'    => $user->id,
                'reset_by'   => $actorId,
                'method'     => $method,
                'ip_address' => app()->runningInConsole() ? '127.0.0.1' : request()->ip(),
                'reset_at'   => now(),
            ]);
        }
    }
}