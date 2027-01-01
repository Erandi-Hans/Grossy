@extends('layouts.pos')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
    <!-- Welcome Banner -->
    <div
        class="rounded-3xl bg-gradient-to-r from-emerald-600 to-emerald-700 text-white p-6 sm:p-8 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span
                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-[11px] font-bold uppercase tracking-wider mb-3">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-200"></span>
                Grossy Food City • {{ ucfirst($user->role) }} Portal
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                Welcome back, {{ $user->name }}!
            </h2>
            <p class="text-sm text-emerald-100 mt-1.5">
                @if ($isAdmin)
                    Monitor store users, inventory stock, customer records, and security audit logs from one place.
                @else
                    Manage daily stock updates and customer records smoothly across the store.
                @endif
            </p>
        </div>

        @if ($isAdmin && Route::has('admin.users.index'))
            <a href="{{ route('admin.users.index') }}"
                class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-white text-emerald-700 hover:bg-emerald-50 text-sm font-bold transition shadow-xs shrink-0">
                Manage Users &rarr;
            </a>
        @endif
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 {{ $isAdmin ? 'xl:grid-cols-4' : 'xl:grid-cols-3' }} gap-4 sm:gap-5">
        @if ($isAdmin)
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Users</p>
                <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $stats['users'] }}</p>
                <p class="text-xs text-slate-500 mt-1.5">
                    {{ $stats['admins'] }} Admin • {{ $stats['staff'] }} Staff
                </p>
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Stock Items</p>
            <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $stats['stocks'] }}</p>
            <p class="text-xs text-emerald-600 font-semibold mt-1.5">
                {{ Route::has('stocks.index') ? 'Active module' : 'Stock CRUD coming next' }}
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Customers</p>
            <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $stats['customers'] }}</p>
            <p class="text-xs text-slate-500 mt-1.5">
                {{ Route::has('customers.index') ? 'Active module' : 'Customer CRUD planned' }}
            </p>
        </div>

        @if ($isAdmin)
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Logins Today</p>
                <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $stats['today_logins'] }}</p>
                <p class="text-xs text-slate-500 mt-1.5">
                    {{ $stats['password_resets'] }} password reset audit log(s)
                </p>
            </div>
        @else
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Account Role</p>
                <p class="text-3xl font-extrabold text-emerald-600 mt-2 capitalize">{{ $user->role }}</p>
                <p class="text-xs text-slate-500 mt-1.5">Standard store access</p>
            </div>
        @endif
    </div>

    @if ($isAdmin)
        <!-- Admin Activity & Quick Actions -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Recent Logins -->
            <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-sm font-extrabold text-slate-900">Recent User Logins</h3>
                    @if (Route::has('admin.users.index'))
                        <a href="{{ route('admin.users.index') }}"
                            class="text-xs font-bold text-emerald-600 hover:text-emerald-700">
                            View all users
                        </a>
                    @endif
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead
                            class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-100">
                            <tr>
                                <th class="px-6 py-3 font-bold">User</th>
                                <th class="px-6 py-3 font-bold">Role</th>
                                <th class="px-6 py-3 font-bold text-right">Last Login</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($recentUsers as $item)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-6 py-3.5">
                                        <p class="font-bold text-slate-900">{{ $item->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $item->email }}</p>
                                    </td>
                                    <td class="px-6 py-3.5">
                                        <span
                                            class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold capitalize {{ $item->role === 'admin' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-700 border border-slate-200' }}">
                                            {{ $item->role }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3.5 text-right text-xs text-slate-600">
                                        {{ \Carbon\Carbon::parse($item->last_login_at)->diffForHumans() }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-8 text-center text-xs text-slate-500">
                                        No login activity recorded yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Quick Actions & Security -->
            <div class="space-y-4">
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-3">
                    <h3 class="text-sm font-extrabold text-slate-900">Quick Actions</h3>

                    @if (Route::has('admin.users.create'))
                        <a href="{{ route('admin.users.create') }}"
                            class="block w-full px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold text-center transition">
                            + Add New User
                        </a>
                    @endif

                    @if (Route::has('admin.users.index'))
                        <a href="{{ route('admin.users.index') }}"
                            class="block w-full px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold text-center transition">
                            Manage Users &amp; Reset Passwords
                        </a>
                    @endif
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-2">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-700">POS Security Status</h3>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Public email resets are disabled. Account recovery and login events are monitored via database audit
                        logs.
                    </p>
                </div>
            </div>
        </div>
    @endif
@endsection