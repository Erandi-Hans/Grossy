@extends('layouts.pos')

@section('title', 'Customers')
@section('header', 'Customer Management')

@section('header-action')
    <a href="{{ route('customers.create') }}"
       class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold transition">
        + Add Customer
    </a>
@endsection

@section('content')
    {{-- Summary KPI Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Customers</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Active</p>
            <p class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $stats['active'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Inactive</p>
            <p class="text-2xl font-extrabold text-slate-600 mt-1">{{ $stats['inactive'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-amber-600">Total Loyalty Points</p>
            <p class="text-2xl font-extrabold text-amber-700 mt-1">{{ number_format($stats['total_points']) }}</p>
        </div>
    </div>

    {{-- Search and Filter Bar --}}
    <form method="GET" action="{{ route('customers.index') }}"
          class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ $search }}"
               placeholder="Search by name, phone, or email..."
               class="flex-1 px-4 py-2 text-sm rounded-xl bg-slate-50 border border-slate-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">

        <select name="status"
                class="px-4 py-2 text-sm rounded-xl bg-slate-50 border border-slate-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <option value="">All Statuses</option>
            <option value="active" @selected($status === 'active')>Active</option>
            <option value="inactive" @selected($status === 'inactive')>Inactive</option>
        </select>

        <button type="submit"
                class="px-5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold cursor-pointer">
            Filter
        </button>

        @if ($search || $status)
            <a href="{{ route('customers.index') }}"
               class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold text-center">
                Reset
            </a>
        @endif
    </form>

    {{-- Customers Table --}}
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3.5 font-bold">Customer</th>
                        <th class="px-6 py-3.5 font-bold">Contact</th>
                        <th class="px-6 py-3.5 font-bold">Address</th>
                        <th class="px-6 py-3.5 font-bold">Loyalty Points</th>
                        <th class="px-6 py-3.5 font-bold">Status</th>
                        <th class="px-6 py-3.5 font-bold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($customers as $customer)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-900">{{ $customer->name }}</p>
                                <p class="text-[11px] text-slate-400">Joined {{ $customer->created_at?->format('Y-m-d') }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-800">{{ $customer->phone }}</p>
                                <p class="text-xs text-slate-500">{{ $customer->email ?? 'No email' }}</p>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-600 max-w-xs truncate">
                                {{ $customer->address ?? '—' }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                    {{ number_format($customer->loyalty_points) }} pts
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if ($customer->is_active)
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                        Inactive
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('customers.edit', $customer) }}"
                                       class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('customers.destroy', $customer) }}"
                                          onsubmit="return confirm('Delete customer {{ $customer->name }}? This action cannot be undone.')">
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
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">
                                No customers found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($customers->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $customers->links() }}
            </div>
        @endif
    </div>
@endsection