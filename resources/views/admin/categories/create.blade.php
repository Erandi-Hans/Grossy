@extends('layouts.pos')

@section('title', 'Add Category')
@section('header', 'Add Category')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
            <div class="mb-6">
                <h2 class="text-lg font-bold text-slate-900">Create Stock Category</h2>
                <p class="text-sm text-slate-500">Add a reusable category for Grossy Food City inventory items.</p>
            </div>

            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                @include('admin.categories._form', ['submitLabel' => 'Create Category'])
            </form>
        </div>
    </div>
@endsection