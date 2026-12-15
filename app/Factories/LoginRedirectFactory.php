<?php

namespace App\Factories;

use App\Factories\Contracts\LoginRedirectStrategy;
use App\Factories\Redirects\AdminRedirectStrategy;
use App\Factories\Redirects\StaffRedirectStrategy;

class LoginRedirectFactory{
    public static function make(string $role): LoginRedirectStrategy
    {
        return match($role){
            'admin'=> new AdminRedirectStrategy(),
            default => new StaffRedirectStrategy(),
        };
    }
}