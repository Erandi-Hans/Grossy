<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\LoginLog;
use App\Models\PasswordResetLog;
use App\Models\Stock;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $isAdmin = $user?->role === 'admin';

        $stats = [
            'stocks'          => Stock::count(),
            'customers'       => Customer::count(),
            'users'           => $isAdmin ? User::count() : null,
            'staff'           => $isAdmin ? User::where('role', 'staff')->count() : null,
            'admins'          => $isAdmin ? User::where('role', 'admin')->count() : null,
            'today_logins'    => $isAdmin ? LoginLog::whereDate('logged_in_at', today())->count() : null,
            'password_resets' => $isAdmin ? PasswordResetLog::count() : null,
        ];

        $recentUsers = $isAdmin
            ? User::query()
                ->whereNotNull('last_login_at')
                ->orderByDesc('last_login_at')
                ->limit(5)
                ->get(['id', 'name', 'email', 'role', 'last_login_at'])
            : collect();

        return view('dashboard', compact('user', 'isAdmin', 'stats', 'recentUsers'));
    }
}