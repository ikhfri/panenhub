
<div class="space-y-6">
    <div>
        <label for="name" class="mb-2 block text-sm font-semibold text-gray-700">
            Nama Kategori
        </label>
        <input
            id="name"
            type="text"
            name="name"
            value="{{ old('name', $category?->name) }}"
            placeholder="Contoh: Sayuran"
            required
            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-[#245C3A] focus:ring-2 focus:ring-[#245C3A]/10"
        >
        @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="mb-2 block text-sm font-semibold text-gray-700">
            Deskripsi
        </label>
        <textarea
            id="description"
            name="description"
            rows="4"
            placeholder="Jelaskan kategori produk ini..."
            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-[#245C3A] focus:ring-2 focus:ring-[#245C3A]/10"
        >{{ old('description', $category?->description) }}</textarea>
        @error('description')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="sort_order" class="mb-2 block text-sm font-semibold text-gray-700">
            Urutan Tampilan
        </label>
        <input
            id="sort_order"
            type="number"
            name="sort_order"
            min="0"
            value="{{ old('sort_order', $category?->sort_order ?? 0) }}"
            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-[#245C3A]"
        >
        @error('sort_order')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <label class="flex items-center gap-3">
        <input
            type="checkbox"
            name="is_active"
            value="1"
            @checked(old('is_active', $category?->is_active ?? true))
            class="h-4 w-4 rounded border-gray-300 text-[#245C3A] focus:ring-[#245C3A]"
        >
        <span class="text-sm font-medium text-gray-700">
            Aktifkan kategori
        </span>
    </label>

    <div class="flex flex-wrap gap-3 border-t border-gray-100 pt-5">
        <button type="submit"
                class="rounded-xl bg-[#245C3A] px-6 py-3 text-sm font-semibold text-white hover:bg-[#19482C]">
            {{ $submitLabel }}
        </button>

        <a href="{{ route('admin.categories.index') }}"
           class="rounded-xl border border-gray-300 px-6 py-3 text-sm font-semibold text-gray-600 hover:bg-gray-50">
            Batal
        </a>
    </div>
</div>
