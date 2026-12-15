<?php 
namespace App\Observers;

use App\Models\LoginLog;
use App\Models\User;

class UserObserver
{
    public function updated(User $user): void
    {
        if($user->wasChanged('last_login_at') && $user->last_login_at !== null) {
            LoginLog::create([
               'user_id' => $user -> id,
               'ip_address'=> request()->id(),
               'user-agent'=>request()->userAgent(),
               'logged_in_at'=>$user->last_login_at, 
            ]);
        }
    }
}