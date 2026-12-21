<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <div>
        <label for="name" class="block text-xs font-bold text-slate-700 mb-2">Full Name</label>
        <input id="name" name="name" type="text" required value="{{ old('name', $user->name ?? '') }}"
            class="w-full px-4 py-2.5 text-sm rounded-xl bg-slate-50 border border-slate-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
        @error('name')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="email" class="block text-xs font-bold text-slate-700 mb-2">Email Address</label>
        <input id="email" name="email" type="email" required value="{{ old('email', $user->email ?? '') }}"
            class="w-full px-4 py-2.5 text-sm rounded-xl bg-slate-50 border border-slate-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
        @error('email')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="role" class="block text-xs font-bold text-slate-700 mb-2">System Role</label>
        <select id="role" name="role" required
            class="w-full px-4 py-2.5 text-sm rounded-xl bg-slate-50 border border-slate-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <option value="staff" @selected(old('role', $user->role ?? 'staff') === 'staff')>Staff (Cashier / Inventory)
            </option>
            <option value="admin" @selected(old('role', $user->role ?? '') === 'admin')>Admin (Full Access)</option>
        </select>
        @error('role')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>
</div>