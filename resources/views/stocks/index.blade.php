@extends('layouts.pos')

@section('title', 'Stocks')
@section('header', 'Stock Management')

@section('header-action')
    <a href="{{ route('stocks.create') }}"
       class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold transition">
        + Add Stock Item
    </a>
@endsection

@section('content')
    {{-- Summary KPI Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Items</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">In Stock</p>
            <p class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $stats['in_stock'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-amber-600">Low Stock</p>
            <p class="text-2xl font-extrabold text-amber-700 mt-1">{{ $stats['low_stock'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-red-600">Out of Stock</p>
            <p class="text-2xl font-extrabold text-red-700 mt-1">{{ $stats['out_of_stock'] }}</p>
        </div>
    </div>

    {{-- Search and Filter Bar --}}
    <form method="GET" action="{{ route('stocks.index') }}"
          class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-col md:flex-row gap-3">
        <input type="text" name="search" value="{{ $search }}"
               placeholder="Search by product name or SKU..."
               class="flex-1 px-4 py-2 text-sm rounded-xl bg-slate-50 border border-slate-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">

        <select name="category"
                class="px-4 py-2 text-sm rounded-xl bg-slate-50 border border-slate-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <option value="">All Categories</option>
            @foreach (\App\Models\Stock::CATEGORIES as $itemCategory)
                <option value="{{ $itemCategory }}" @selected($category === $itemCategory)>
                    {{ $itemCategory }}
                </option>
            @endforeach
        </select>

        <select name="status"
                class="px-4 py-2 text-sm rounded-xl bg-slate-50 border border-slate-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <option value="">All Levels</option>
            <option value="in_stock" @selected($status === 'in_stock')>In Stock</option>
            <option value="low_stock" @selected($status === 'low_stock')>Low Stock</option>
            <option value="out_of_stock" @selected($status === 'out_of_stock')>Out of Stock</option>
        </select>

        <button type="submit"
                class="px-5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold cursor-pointer">
            Filter
        </button>

        @if ($search || $category || $status)
            <a href="{{ route('stocks.index') }}"
               class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold text-center">
                Reset
            </a>
        @endif
    </form>

    {{-- Stock Items Table --}}
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3.5 font-bold">Product</th>
                        <th class="px-6 py-3.5 font-bold">Category</th>
                        <th class="px-6 py-3.5 font-bold">Price (Rs.)</th>
                        <th class="px-6 py-3.5 font-bold">Quantity</th>
                        <th class="px-6 py-3.5 font-bold">Expiry</th>
                        <th class="px-6 py-3.5 font-bold">Status</th>
                        <th class="px-6 py-3.5 font-bold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($stocks as $stock)
                        @php($level = $stock->stockStatus())
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-900">
                                    {{ $stock->name }}
                                    @unless ($stock->is_active)
                                        <span class="ml-1.5 text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 uppercase">Inactive</span>
                                    @endunless
                                </p>
                                <p class="text-xs font-mono text-slate-500">{{ $stock->sku }}</p>
                            </td>
                            <td class="px-6 py-4 text-xs font-semibold text-slate-600">
                                {{ $stock->category?->name ?? '—' }}
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-900">{{ number_format((float) $stock->unit_price, 2) }}</p>
                                <p class="text-[11px] text-slate-400">Cost: {{ number_format((float) $stock->cost_price, 2) }}</p>
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-800">
                                {{ $stock->quantity }} <span class="text-xs font-medium text-slate-500">{{ $stock->unit }}</span>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                @if ($stock->expiry_date)
                                    @if ($stock->expiry_date->isPast() && ! $stock->expiry_date->isToday())
                                        <span class="font-bold text-red-600">{{ $stock->expiry_date->format('Y-m-d') }} (Expired)</span>
                                    @elseif ($stock->expiry_date->isToday())
                                        <span class="font-bold text-amber-700">Expires Today</span>
                                    @else
                                        <span class="text-slate-600">{{ $stock->expiry_date->format('Y-m-d') }}</span>
                                    @endif
                                @else
                                    <span class="text-slate-400">&mdash;</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if ($level === 'in_stock')
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        In Stock
                                    </span>
                                @elseif ($level === 'low_stock')
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                        Low Stock
                                    </span>
                                @else
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold bg-red-50 text-red-700 border border-red-200">
                                        Out of Stock
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('stocks.edit', $stock) }}"
                                       class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('stocks.destroy', $stock) }}"
                                          onsubmit="return confirm('Delete stock item {{ $stock->name }}? This action cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 text-xs font-bold cursor-pointer">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-sm text-slate-500">
                                No stock items found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($stocks->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $stocks->links() }}
            </div>
        @endif
    </div>
@endsection