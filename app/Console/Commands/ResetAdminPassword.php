<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ResetAdminPassword extends Command
{
    protected $signature = 'pos:reset-admin';

    protected $description = 'Securely reset a Store Admin password offline (POS recovery)';

    public function handle(): int
    {
        $email = trim((string) $this->ask('Enter Admin email address'));

        $user = User::where('email', $email)->first();

        if (! $user || $user->role !== 'admin') {
            $this->error('No Admin account found with that email.');
            return self::FAILURE;
        }

        $password = (string) $this->secret('Enter new password (min 8 characters)');

        if (strlen($password) < 8) {
            $this->error('Password must be at least 8 characters.');
            return self::FAILURE;
        }

        $confirm = (string) $this->secret('Confirm new password');

        if ($password !== $confirm) {
            $this->error('Passwords do not match.');
            return self::FAILURE;
        }


        $user->forceFill([
            'password' => Hash::make($password),
            'remember_token' => Str::random(60),
        ])->save();


        if (config('session.driver') === 'database') {
            DB::table('sessions')->where('user_id', $user->id)->delete();
        }

        $this->info("Password reset successfully for {$user->email}.");

        return self::SUCCESS;
    }
}