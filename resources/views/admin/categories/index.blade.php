@extends('layouts.pos')

@section('title', 'Categories')
@section('header', 'Stock Categories')

@section('content')
    <div class="space-y-6">
        {{-- Page Heading & Action --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Stock Categories</h2>
                <p class="text-sm text-slate-500">Admin-only master data controlling categories available in inventory.</p>
            </div>
            <a href="{{ route('admin.categories.create') }}"
                class="inline-flex items-center justify-center rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700 transition">
                + Add Category
            </a>
        </div>

        {{-- Summary KPI Cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Categories</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['total'] }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Active</p>
                <p class="mt-2 text-3xl font-bold text-emerald-600">{{ $stats['active'] }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Inactive</p>
                <p class="mt-2 text-3xl font-bold text-slate-600">{{ $stats['inactive'] }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">In Use by Stocks</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['in_use'] }}</p>
            </div>
        </div>

        {{-- Search & Status Filter --}}
        <form method="GET" action="{{ route('admin.categories.index') }}"
            class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
            <div class="flex flex-col gap-3 sm:flex-row">
                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                    placeholder="Search category name, slug, or description..."
                    class="flex-1 rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                <select name="status"
                    class="rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-2 text-sm text-slate-700 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                    <option value="">All Status</option>
                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>Active</option>
                    <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Inactive</option>
                </select>
                <button type="submit"
                    class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 transition">
                    Filter
                </button>
                @if(!empty($filters['search']) || !empty($filters['status']))
                    <a href="{{ route('admin.categories.index') }}"
                        class="rounded-xl border border-slate-200 px-4 py-2 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- Categories Table --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/80">
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Category</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Slug</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Stock Items</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Status</th>
                            <th
                                class="px-5 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($categories as $category)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-900">{{ $category->name }}</p>
                                    @if ($category->description)
                                        <p class="mt-0.5 text-xs text-slate-500 line-clamp-1">{{ $category->description }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-4 font-mono text-xs text-slate-500">{{ $category->slug }}</td>
                                <td class="px-5 py-4">
                                    <span
                                        class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                                        {{ $category->stocks_count }} item(s)
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    @if ($category->is_active)
                                        <span
                                            class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                                            Active
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600">
                                            Inactive
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('admin.categories.edit', $category) }}"
                                        class="inline-flex items-center rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                                        Edit
                                    </a>

                                    @if ($category->stocks_count > 0)
                                        <button type="button" disabled
                                            title="Cannot delete: {{ $category->stocks_count }} stock item(s) linked"
                                            class="inline-flex items-center rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-400 cursor-not-allowed">
                                            Delete
                                        </button>
                                    @else
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                            class="inline"
                                            onsubmit="return confirm('Delete category \'{{ addslashes($category->name) }}\'?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-100 transition">
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-sm text-slate-500">
                                    No categories found. Click <strong>+ Add Category</strong> to create your first category.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($categories->hasPages())
                <div class="border-t border-slate-100 px-5 py-3">
                    {{ $categories->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection