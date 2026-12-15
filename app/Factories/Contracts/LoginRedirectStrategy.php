<?php 

namespace App\Factories\Contracts;

use Illuminate\Http\RedirectResponse;
interface LoginRedirectStrategy{
    public function redirect():RedirectResponse;
}