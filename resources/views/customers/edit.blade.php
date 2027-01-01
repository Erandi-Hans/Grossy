@extends('layouts.pos')

@section('title', 'Edit Customer')
@section('header', 'Edit Customer: ' . $customer->name)

@section('content')
    <div class="max-w-3xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <form method="POST" action="{{ route('customers.update', $customer) }}" class="space-y-6">
            @csrf
            @method('PUT')

            @include('customers._form', ['customer' => $customer])

            <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold transition cursor-pointer">
                    Update Customer
                </button>
                <a href="{{ route('customers.index') }}"
                    class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection