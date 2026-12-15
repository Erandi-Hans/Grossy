<?php 
namespace App\Factories\Redirects;

use App\Factories\Contracts\LoginRedirectStrategy;
use Illuminate\Http\RedirectResponse;

class StaffRedirectStrategy implements LoginRedirectStrategy{
    public function redirect() : RedirectResponse{
        return redirect()->intended(route("dashboard"))
        ->with("status","Welcome back! Ready for daily store operations.");
    }
}