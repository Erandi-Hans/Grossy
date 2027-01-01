@php
    $isEdit = isset($category);
    $isActive = (bool) old('is_active', $isEdit ? $category->is_active : true);
@endphp

<div class="space-y-5">
    <div>
        <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Category Name <span class="text-red-500">*</span>
        </label>
        <input type="text" id="name" name="name" value="{{ old('name', $category->name ?? '') }}"
            placeholder="e.g., Dairy & Eggs" required maxlength="100"
            class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-2.5 text-sm text-slate-800 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
        @error('name')
            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
        @error('slug')
            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Description <span class="text-xs font-normal text-slate-400">(Optional)</span>
        </label>
        <textarea id="description" name="description" rows="3" maxlength="500"
            placeholder="Short note about items under this category..."
            class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-2.5 text-sm text-slate-800 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20">{{ old('description', $category->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3">
        <input type="hidden" name="is_active" value="0">
        <label class="flex items-start gap-3 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked($isActive)
                class="mt-0.5 h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
            <span>
                <span class="block text-sm font-semibold text-slate-800">Active Category</span>
                <span class="block text-xs text-slate-500">
                    Active categories appear in the Stock creation dropdown for Admin and Staff.
                </span>
            </span>
        </label>
        @error('is_active')
            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-6 flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
    <a href="{{ route('admin.categories.index') }}"
        class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
        Cancel
    </a>
    <button type="submit"
        class="rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700 transition">
        {{ $submitLabel }}
    </button>
</div>