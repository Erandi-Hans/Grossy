{{-- Reusable form fields shared between Stock Create and Edit views (DRY) --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <div>
        <label for="sku" class="block text-xs font-bold text-slate-700 mb-2">SKU / Item Code</label>
        <input id="sku" name="sku" type="text" required placeholder="e.g. GRC-001"
            value="{{ old('sku', $stock->sku ?? '') }}"
            class="w-full px-4 py-2.5 text-sm uppercase rounded-xl bg-slate-50 border border-slate-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
        @error('sku')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="name" class="block text-xs font-bold text-slate-700 mb-2">Product Name</label>
        <input id="name" name="name" type="text" required placeholder="e.g. Keeri Samba Rice 5kg"
            value="{{ old('name', $stock->name ?? '') }}"
            class="w-full px-4 py-2.5 text-sm rounded-xl bg-slate-50 border border-slate-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
        @error('name')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="category" class="block text-xs font-bold text-slate-700 mb-2">Category</label>
        <select id="category" name="category" required
            class="w-full px-4 py-2.5 text-sm rounded-xl bg-slate-50 border border-slate-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <option value="">Select category</option>
            @foreach (\App\Models\Stock::CATEGORIES as $itemCategory)
                <option value="{{ $itemCategory }}" @selected(old('category', $stock->category ?? '') === $itemCategory)>
                    {{ $itemCategory }}
                </option>
            @endforeach
        </select>
        @error('category')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="unit" class="block text-xs font-bold text-slate-700 mb-2">Unit of Measurement</label>
        <select id="unit" name="unit" required
            class="w-full px-4 py-2.5 text-sm rounded-xl bg-slate-50 border border-slate-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
            @foreach (\App\Models\Stock::UNITS as $itemUnit)
                <option value="{{ $itemUnit }}" @selected(old('unit', $stock->unit ?? 'pcs') === $itemUnit)>
                    {{ $itemUnit }}
                </option>
            @endforeach
        </select>
        @error('unit')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="cost_price" class="block text-xs font-bold text-slate-700 mb-2">Cost Price (Rs.)</label>
        <input id="cost_price" name="cost_price" type="number" step="0.01" min="0" required
            value="{{ old('cost_price', isset($stock) ? $stock->cost_price : '0.00') }}"
            class="w-full px-4 py-2.5 text-sm rounded-xl bg-slate-50 border border-slate-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
        @error('cost_price')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="unit_price" class="block text-xs font-bold text-slate-700 mb-2">Selling Price (Rs.)</label>
        <input id="unit_price" name="unit_price" type="number" step="0.01" min="0" required
            value="{{ old('unit_price', $stock->unit_price ?? '') }}"
            class="w-full px-4 py-2.5 text-sm rounded-xl bg-slate-50 border border-slate-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
        @error('unit_price')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="quantity" class="block text-xs font-bold text-slate-700 mb-2">Current Quantity</label>
        <input id="quantity" name="quantity" type="number" step="1" min="0" required
            value="{{ old('quantity', $stock->quantity ?? 0) }}"
            class="w-full px-4 py-2.5 text-sm rounded-xl bg-slate-50 border border-slate-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
        @error('quantity')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="reorder_level" class="block text-xs font-bold text-slate-700 mb-2">Low-Stock Reorder Level</label>
        <input id="reorder_level" name="reorder_level" type="number" step="1" min="0" required
            value="{{ old('reorder_level', $stock->reorder_level ?? 10) }}"
            class="w-full px-4 py-2.5 text-sm rounded-xl bg-slate-50 border border-slate-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
        @error('reorder_level')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="expiry_date" class="block text-xs font-bold text-slate-700 mb-2">Expiry Date (Optional)</label>
        <input id="expiry_date" name="expiry_date" type="date"
            value="{{ old('expiry_date', isset($stock) && $stock->expiry_date ? $stock->expiry_date->format('Y-m-d') : '') }}"
            class="w-full px-4 py-2.5 text-sm rounded-xl bg-slate-50 border border-slate-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
        @error('expiry_date')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="flex items-end pb-2">
        {{-- Hidden fallback ensures unchecked state is submitted as 0 --}}
        <input type="hidden" name="is_active" value="0">
        <label for="is_active" class="inline-flex items-center gap-2.5 cursor-pointer select-none">
            <input id="is_active" name="is_active" type="checkbox" value="1" @checked((bool) old('is_active', $stock->is_active ?? true))
                class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
            <span class="text-sm font-semibold text-slate-700">Active (available for sale)</span>
        </label>
        @error('is_active')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>
</div>