@extends('layouts.pos')

@section('title', 'Edit User')
@section('header', 'Edit User: ' . $user->name)

@section('content')
    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-5">
            @csrf
            @method('PUT')

            @include('admin.users._form', ['user' => $user])

            <p class="text-xs text-slate-500">
                Passwords cannot be edited directly here. Use the <strong>Reset Password</strong> action on the Users list
                to generate an audited temporary password.
            </p>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold transition cursor-pointer">
                    Save Changes
                </button>
                <a href="{{ route('admin.users.index') }}"
                    class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection