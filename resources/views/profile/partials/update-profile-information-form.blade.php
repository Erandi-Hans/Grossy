{{--
Update Profile Information Form Partial
Allows the authenticated user to update their display name and email address.
Uses explicit light-mode Tailwind classes to prevent OS/browser dark mode overrides.
--}}
<header class="border-b border-slate-100 pb-4 mb-5">
    <h3 class="text-base font-extrabold text-slate-900">Profile Information</h3>
    <p class="mt-1 text-xs text-slate-500">
        Update your account's display name and email address.
    </p>
</header>

{{-- Hidden form used to re-send email verification if the route is enabled --}}
@if (Route::has('verification.send'))
    <form id="send-verification" method="POST" action="{{ route('verification.send') }}">
        @csrf
    </form>
@endif

{{-- Profile update form (PATCH -> profile.update) --}}
<form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
    @csrf
    @method('patch')

    {{-- Full Name Input --}}
    <div>
        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
            Full Name
        </label>
        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus
            autocomplete="name"
            class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">

        {{-- Validation error message for name --}}
        @error('name')
            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Email Address Input --}}
    <div>
        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
            Email Address
        </label>
        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required
            autocomplete="username"
            class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">

        {{-- Validation error message for email --}}
        @error('email')
            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror

        {{-- Optional email verification notice (only rendered when MustVerifyEmail is active) --}}
        @if (
                $user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail() &&
                         Route::has('verification.send')
            )
                <div class="mt-3 p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800">
                    <p>
                        Your email address is unverified.
                        <button form="send-verification" type="submit"
                            class="underline font-bold hover:text-amber-900 cursor-pointer">
                            Click here to re-send the verification email.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-1.5 font-semibold text-emerald-700">
                            A new verification link has been sent to your email address.
                        </p>
                    @endif
                </div>
        @endif
    </div>

    {{-- Submit button and temporary inline success indicator --}}
    <div class="pt-2 flex items-center gap-3">
        <button type="submit"
            class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold transition cursor-pointer">
            Save Changes
        </button>

        {{-- Auto-dismissing confirmation text powered by Alpine.js --}}
        @if (session('status') === 'profile-updated')
            <span x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2500)"
                class="text-xs font-bold text-emerald-600">
                Saved successfully.
            </span>
        @endif
    </div>
</form>