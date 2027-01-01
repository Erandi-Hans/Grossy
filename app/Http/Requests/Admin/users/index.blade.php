@extends('layouts.pos')

@section('title', 'Users')
@section('header', 'User Management')

@section('header-action')
    <a href="{{ route('admin.users.create') }}"
        class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold transition">
        + Add User
    </a>
@endsection

@section('content')

    @if (session('temp_password'))
        <div x-data="{ copied: false, pwd: @js(session('temp_password')) }"
            class="p-4 rounded-2xl bg-amber-50 border border-amber-300 text-amber-900 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="text-sm">
                <p class="font-bold">Temporary password generated for {{ session('temp_password_user') }}</p>
                <p class="text-xs text-amber-800 mt-0.5">Copy and share this securely now. It will not be shown again.</p>
            </div>
            <div class="flex items-center gap-2">
                <code class="px-3 py-1.5 rounded-lg bg-white border border-amber-300 font-mono text-sm font-bold select-all"
                    x-text="pwd"></code>
                <button type="button"
                    @click="navigator.clipboard.writeText(pwd); copied = true; setTimeout(() => copied = false, 2000)"
                    class="px-3 py-1.5 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold cursor-pointer">
                    <span x-text="copied ? 'Copied!' : 'Copy'"></span>
                </button>
            </div>
        </div>
    @endif

    <!-- Search & Filter Bar -->
    <form method="GET" action="{{ route('admin.users.index') }}"
        class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search by name or email..."
            class="flex-1 px-4 py-2 text-sm rounded-xl bg-slate-50 border border-slate-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">

        <select name="role"
            class="px-4 py-2 text-sm rounded-xl bg-slate-50 border border-slate-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <option value="">All Roles</option>
            <option value="admin" @selected($role === 'admin')>Admin</option>
            <option value="staff" @selected($role === 'staff')>Staff</option>
        </select>

        <button type="submit"
            class="px-5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold cursor-pointer">
            Filter
        </button>

        @if ($search || $role)
            <a href="{{ route('admin.users.index') }}"
                class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold text-center">
                Reset
            </a>
        @endif
    </form>

    <!-- Users Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3.5 font-bold">User</th>
                        <th class="px-6 py-3.5 font-bold">Role</th>
                        <th class="px-6 py-3.5 font-bold">Last Login</th>
                        <th class="px-6 py-3.5 font-bold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $user)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-900">{{ $user->name }}</p>
                                <p class="text-xs text-slate-500">{{ $user->email }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold capitalize {{ $user->role === 'admin' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-700 border border-slate-200' }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-600">
                                {{ $user->last_login_at ? \Carbon\Carbon::parse($user->last_login_at)->diffForHumans() : 'Never' }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                        class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
                                        Edit
                                    </a>

                                    @if ($user->id !== \Illuminate\Support\Facades\Auth::id())
                                        <form method="POST" action="{{ route('admin.users.reset-password', $user) }}"
                                            onsubmit="return confirm('Generate a temporary password and log out {{ $user->name }}?')">
                                            @csrf
                                            <button type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-xs font-bold cursor-pointer">
                                                Reset Password
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                            onsubmit="return confirm('Delete user {{ $user->name }}? This action cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 text-xs font-bold cursor-pointer">
                                                Delete
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-[11px] font-semibold text-slate-400 px-2">Current</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-sm text-slate-500">
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection