<?php 
 namespace App\Factories\Redirects;

 use app\Factories\Contracts\LoginRedirectStrategy;
 use Illuminate\Http\RedirectResponse;

 class AdminRedirectStrategy implements LoginRedirectStrategy{
    public function redirect():RedirectResponse{
        return redirect()->intended(route('dashboard'))
        ->with('status','Welcome back, Admin! Full Grossy Food City inventory access unlocked.');
    }
 }
