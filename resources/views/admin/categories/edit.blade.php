@extends('layouts.pos')

@section('title', 'Edit Category')
@section('header', 'Edit Category')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
            <div class="mb-6 flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Edit Category</h2>
                    <p class="text-sm text-slate-500">Slug: <span class="font-mono text-xs">{{ $category->slug }}</span></p>
                </div>
                <span
                    class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                    {{ $category->stocks_count }} linked item(s)
                </span>
            </div>

            <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                @csrf
                @method('PUT')
                @include('admin.categories._form', ['submitLabel' => 'Save Changes'])
            </form>
        </div>
    </div>
@endsection