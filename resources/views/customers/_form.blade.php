{{-- Reusable form fields shared between Customer Create and Edit views (DRY) --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <div>
        <label for="name" class="block text-xs font-bold text-slate-700 mb-2">Full Name</label>
        <input id="name" name="name" type="text" required placeholder="e.g. Nimal Perera"
            value="{{ old('name', $customer->name ?? '') }}"
            class="w-full px-4 py-2.5 text-sm rounded-xl bg-slate-50 border border-slate-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
        @error('name')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="phone" class="block text-xs font-bold text-slate-700 mb-2">Phone Number</label>
        <input id="phone" name="phone" type="text" required placeholder="e.g. 0771234567"
            value="{{ old('phone', $customer->phone ?? '') }}"
            class="w-full px-4 py-2.5 text-sm rounded-xl bg-slate-50 border border-slate-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
        @error('phone')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="email" class="block text-xs font-bold text-slate-700 mb-2">Email Address (Optional)</label>
        <input id="email" name="email" type="email" placeholder="e.g. customer@example.com"
            value="{{ old('email', $customer->email ?? '') }}"
            class="w-full px-4 py-2.5 text-sm rounded-xl bg-slate-50 border border-slate-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
        @error('email')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="loyalty_points" class="block text-xs font-bold text-slate-700 mb-2">Loyalty Points</label>
        <input id="loyalty_points" name="loyalty_points" type="number" step="1" min="0"
            value="{{ old('loyalty_points', $customer->loyalty_points ?? 0) }}"
            class="w-full px-4 py-2.5 text-sm rounded-xl bg-slate-50 border border-slate-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
        @error('loyalty_points')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="address" class="block text-xs font-bold text-slate-700 mb-2">Address (Optional)</label>
        <textarea id="address" name="address" rows="3" placeholder="Street address, city..."
            class="w-full px-4 py-2.5 text-sm rounded-xl bg-slate-50 border border-slate-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('address', $customer->address ?? '') }}</textarea>
        @error('address')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        {{-- Hidden fallback ensures unchecked state is submitted as 0 --}}
        <input type="hidden" name="is_active" value="0">
        <label for="is_active" class="inline-flex items-center gap-2.5 cursor-pointer select-none">
            <input id="is_active" name="is_active" type="checkbox" value="1" @checked((bool) old('is_active', $customer->is_active ?? true))
                class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
            <span class="text-sm font-semibold text-slate-700">Active Customer Account</span>
        </label>
        @error('is_active')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>
</div>