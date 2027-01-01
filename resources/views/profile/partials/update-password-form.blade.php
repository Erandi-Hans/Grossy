{{--
Update Password Form Partial
Allows the authenticated user to change their password after confirming the current one.
Validation errors are retrieved from Laravel Breeze's 'updatePassword' error bag.
--}}
<header class="border-b border-slate-100 pb-4 mb-5">
    <h3 class="text-base font-extrabold text-slate-900">Update Password</h3>
    <p class="mt-1 text-xs text-slate-500">
        Use a strong, unique password to keep your POS account secure.
    </p>
</header>

{{-- Password update form (PUT -> password.update) --}}
<form method="POST" action="{{ route('password.update') }}" class="space-y-4">
    @csrf
    @method('put')

    {{-- Current Password Input --}}
    <div>
        <label for="update_password_current_password"
            class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
            Current Password
        </label>
        <input id="update_password_current_password" name="current_password" type="password" required
            autocomplete="current-password"
            class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">

        {{-- Validation errors from the updatePassword error bag --}}
        @foreach ($errors->updatePassword->get('current_password') as $message)
            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
        @endforeach
    </div>

    {{-- New Password Input --}}
    <div>
        <label for="update_password_password"
            class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
            New Password
        </label>
        <input id="update_password_password" name="password" type="password" required autocomplete="new-password"
            class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">

        {{-- Validation errors from the updatePassword error bag --}}
        @foreach ($errors->updatePassword->get('password') as $message)
            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
        @endforeach
    </div>

    {{-- Confirm New Password Input --}}
    <div>
        <label for="update_password_password_confirmation"
            class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
            Confirm Password
        </label>
        <input id="update_password_password_confirmation" name="password_confirmation" type="password" required
            autocomplete="new-password"
            class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">

        {{-- Validation errors from the updatePassword error bag --}}
        @foreach ($errors->updatePassword->get('password_confirmation') as $message)
            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
        @endforeach
    </div>

    {{-- Submit button and temporary inline success indicator --}}
    <div class="pt-2 flex items-center gap-3">
        <button type="submit"
            class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold transition cursor-pointer">
            Update Password
        </button>

        {{-- Auto-dismissing confirmation text powered by Alpine.js --}}
        @if (session('status') === 'password-updated')
            <span x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2500)"
                class="text-xs font-bold text-emerald-600">
                Password updated.
            </span>
        @endif
    </div>
</form>