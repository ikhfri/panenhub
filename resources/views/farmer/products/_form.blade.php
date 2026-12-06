
@php
    $isEdit = $product !== null;
@endphp

{{-- Nama Produk --}}
<div>
    <label class="mb-2 block text-sm font-semibold text-[#292F2B]">
        Nama Produk
    </label>

    <input
        type="text"
        name="name"
        value="{{ old('name', $product?->name) }}"
        placeholder="Contoh: Tomat Segar"
        required
        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#245C3A]"
    >

    @error('name')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

{{-- Kategori --}}
<div>
    <label class="mb-2 block text-sm font-semibold text-[#292F2B]">
        Kategori
    </label>

    <select
        name="category_id"
        required
        class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm outline-none focus:border-[#245C3A]"
    >
        <option value="">Pilih kategori</option>

        @foreach ($categories as $category)
            <option
                value="{{ $category->id }}"
                @selected(old('category_id', $product?->category_id) == $category->id)
            >
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    @error('category_id')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

{{-- Deskripsi --}}
<div>
    <label class="mb-2 block text-sm font-semibold text-[#292F2B]">
        Deskripsi
    </label>

    <textarea
        name="description"
        rows="4"
        placeholder="Jelaskan kondisi dan kualitas produk..."
        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#245C3A]"
    >{{ old('description', $product?->description) }}</textarea>

    @error('description')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

{{-- Harga dan Unit --}}
<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label class="mb-2 block text-sm font-semibold text-[#292F2B]">
            Harga (Rp)
        </label>

        <input
    type="number"
    name="price"
    min="0.01"
    step="any"
    value="{{ old('price', $product?->price) }}"
    placeholder="15000.00"
    required
    class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#245C3A]"
>

        @error('price')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-semibold text-[#292F2B]">
            Satuan
        </label>

        <input
            type="text"
            name="unit"
            value="{{ old('unit', $product?->unit) }}"
            placeholder="kg, ikat, buah"
            required
            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#245C3A]"
        >

        @error('unit')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>

{{-- Stok dan Status --}}
<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label class="mb-2 block text-sm font-semibold text-[#292F2B]">
            Stok
        </label>

        <input
            type="number"
            name="stock"
            min="0"
            value="{{ old('stock', $product?->stock ?? 0) }}"
            required
            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#245C3A]"
        >

        @error('stock')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-semibold text-[#292F2B]">
            Status Produk
        </label>

        <select
            name="status"
            required
            class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm outline-none focus:border-[#245C3A]"
        >
            <option value="draft" @selected(old('status', $product?->status ?? 'draft') === 'draft')>
                Draft
            </option>

            <option value="active" @selected(old('status', $product?->status) === 'active')>
                Aktif / Terbitkan
            </option>
        </select>

        @error('status')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror

        @if (auth()->user()->farmerProfile?->verification_status !== 'verified')
            <p class="mt-1 text-xs text-orange-600">
                Toko belum terverifikasi. Kamu hanya bisa menyimpan produk sebagai draft.
            </p>
        @endif
    </div>
</div>

{{-- Gambar --}}
<div>
    <label class="mb-2 block text-sm font-semibold text-[#292F2B]">
        Gambar Produk
    </label>

    <input
        type="file"
        name="images[]"
        accept="image/jpeg,image/png,image/webp"
        multiple
        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm"
    >

    <p class="mt-1 text-xs text-gray-500">
        Maksimal 5 gambar, masing-masing maksimal 2 MB. Format JPG, PNG, atau WebP.
    </p>

    @error('images')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror

    @error('images.*')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror

    <label class="mb-2 mt-4 block text-sm font-semibold text-[#292F2B]">
        Atau URL Gambar
    </label>

    <textarea
        name="image_urls"
        rows="3"
        placeholder="https://contoh.com/tomat.jpg"
        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#245C3A]"
    >{{ is_array(old('image_urls')) ? implode("\n", old('image_urls')) : old('image_urls') }}</textarea>

    <p class="mt-1 text-xs text-gray-500">
        Satu URL per baris (http/https). Total gambar file dan URL maksimal 5.
    </p>

    @error('image_urls')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror

    @error('image_urls.*')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror

    @if ($product && $product->images->isNotEmpty())
        <div class="mt-4 flex flex-wrap gap-3">
            @foreach ($product->images as $image)
                <img
                    src="{{ $image->url }}"
                    alt="Gambar {{ $product->name }}"
                    class="h-20 w-20 rounded-xl border border-gray-200 object-cover"
                >
            @endforeach
        </div>

        <p class="mt-2 text-xs text-gray-500">
            Gambar baru akan ditambahkan ke gambar yang sudah ada.
        </p>
    @endif
</div>
