{{--
Profile Settings Page (Grossy Food City POS)
Extends the custom POS layout to keep styling consistent with the dashboard.
Self-deletion is intentionally omitted from this view to preserve POS audit logs.
--}}
@extends('layouts.pos')

@section('title', 'Profile Settings')
    @section('header', 'Profile Settings')

        {{-- Header action button linking back to the main dashboard --}}
        @section('header-action')
            <a href="{{ route('dashboard') }}"
                class="hidden sm:inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                <span>← Back to Dashboard</span>
            </a>
        @endsection

        @section('content')
            @php
                                // Fall back to the authenticated user if the controller does not pass $user explicitly
                $user = $user ?? auth()->user();
                $isAdmin = ($user->role ?? 'staff') === 'admin';
            @endphp

            {{-- User Profile Summary Card: avatar initial, display name, role badge, email, and join date --}}
            <div
                class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-4 min-w-0">
                    {{-- Avatar circle displaying the first character of the user's name --}}
                    <div
                        class="w-14 h-14 rounded-2xl bg-emerald-600 text-white text-xl font-extrabold flex items-center justify-center uppercase shrink-0"
                        aria-hidden="true">
                        {{ \Illuminate\Support\Str::substr($user->name, 0, 1) }}
                    </div>

                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-lg font-extrabold text-slate-900 truncate">{{ $user->name }}</h2>

                            {{-- Role badge styled according to access level (Admin vs. Staff) --}}
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider {{ $isAdmin ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-700 border border-slate-200' }}">
                                {{ $user->role ?? 'staff' }}
                            </span>
                        </div>
                        <p class="text-sm text-slate-500 truncate mt-0.5">{{ $user->email }}</p>
                    </div>
                </div>

                {{-- Display account creation date when available --}}
                @if ($user->created_at)
                    <div class="sm:text-right shrink-0">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Account Created</p>
                        <p class="text-sm font-semibold text-slate-700 mt-0.5">{{ $user->created_at->format('M d, Y')
                            }}</p>
                    </div>
                @endif
            </div>

            {{-- Two-column responsive grid housing profile details and password update forms --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
                {{-- Profile Information Card --}}
                <section class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6">
                    @include('profile.partials.update-profile-information-form')
                </section>

                {{-- Password Update Card --}}
                <section class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6">
                    @include('profile.partials.update-password-form')
                </section>
            </div>

            {{--
            Account Governance Notice
            Replaces Laravel Breeze's default self-delete section so POS accounts and
            historical audit records cannot be accidentally removed by end users.
            Note: partials/delete-user-form.blade.php is kept untouched for compatibility.
            --}}
            <div class="bg-slate-100/80 border border-slate-200 rounded-2xl p-4 sm:p-5 flex items-start gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-500 shrink-0 mt-0.5" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                <div class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    <p class="font-bold text-slate-800">Account Deactivation &amp; Role Changes</p>
                    <p class="mt-0.5">
                        To protect store audit logs, POS accounts cannot be self-deleted from this page.
                        Role updates and account removal are managed by an Administrator via User Management.
                    </p>
                </div>
            </div>
        @endsection