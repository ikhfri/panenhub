
@extends('layouts.public')

@section('title', 'Marketplace — PanenHub')
@section('description', 'Jelajahi dan temukan berbagai hasil pertanian segar langsung dari petani lokal.')

@section('content')

@php
    // Data sementara, nantinya diganti dengan data dari database.
    $categories = [
        'Sayuran',
        'Buah-buahan',
        'Umbi-umbian',
        'Biji-bijian',
        'Rempah',
    ];

    $products = [
        [
            'id' => 1,
            'name' => 'Tomat Segar',
            'category' => 'Sayuran',
            'price' => 12000,
            'unit' => 'kg',
            'stock' => 50,
            'location' => 'Bogor, Jawa Barat',
            'farmer' => 'Pak Budi',
            'image' => 'https://images.unsplash.com/photo-1546094096-0df4bcaaa337?w=700&q=85',
            'created_at' => '2026-11-15',
        ],
        [
            'id' => 2,
            'name' => 'Cabai Merah',
            'category' => 'Sayuran',
            'price' => 28000,
            'unit' => 'kg',
            'stock' => 20,
            'location' => 'Cianjur, Jawa Barat',
            'farmer' => 'Pak Ahmad',
            'image' => 'https://images.unsplash.com/photo-1588252303782-cb80119abd6d?w=700&q=85',
            'created_at' => '2026-11-14',
        ],
        [
            'id' => 3,
            'name' => 'Wortel Segar',
            'category' => 'Sayuran',
            'price' => 14000,
            'unit' => 'kg',
            'stock' => 60,
            'location' => 'Bandung, Jawa Barat',
            'farmer' => 'Bu Siti',
            'image' => 'https://images.unsplash.com/photo-1445282768818-728615cc910a?w=700&q=85',
            'created_at' => '2026-11-13',
        ],
        [
            'id' => 4,
            'name' => 'Kentang Lokal',
            'category' => 'Umbi-umbian',
            'price' => 15000,
            'unit' => 'kg',
            'stock' => 80,
            'location' => 'Garut, Jawa Barat',
            'farmer' => 'Pak Dedi',
            'image' => 'https://images.unsplash.com/photo-1518977676601-b53f82aba655?w=700&q=85',
            'created_at' => '2026-11-12',
        ],
        [
            'id' => 5,
            'name' => 'Alpukat Mentega',
            'category' => 'Buah-buahan',
            'price' => 22000,
            'unit' => 'kg',
            'stock' => 35,
            'location' => 'Sukabumi, Jawa Barat',
            'farmer' => 'Pak Rudi',
            'image' => 'https://images.unsplash.com/photo-1523049673857-eb18f1d7b578?w=700&q=85',
            'created_at' => '2026-11-11',
        ],
        [
            'id' => 6,
            'name' => 'Jagung Manis',
            'category' => 'Biji-bijian',
            'price' => 10000,
            'unit' => 'kg',
            'stock' => 100,
            'location' => 'Bogor, Jawa Barat',
            'farmer' => 'Bu Rina',
            'image' => 'https://images.unsplash.com/photo-1551754655-cd27e38d2076?w=700&q=85',
            'created_at' => '2026-11-10',
        ],
        [
            'id' => 7,
            'name' => 'Bawang Merah',
            'category' => 'Rempah',
            'price' => 32000,
            'unit' => 'kg',
            'stock' => 40,
            'location' => 'Brebes, Jawa Tengah',
            'farmer' => 'Pak Hendra',
            'image' => 'https://images.unsplash.com/photo-1618512496248-a07fe83aa8cb?w=700&q=85',
            'created_at' => '2026-11-09',
        ],
        [
            'id' => 8,
            'name' => 'Pisang Cavendish',
            'category' => 'Buah-buahan',
            'price' => 18000,
            'unit' => 'kg',
            'stock' => 45,
            'location' => 'Cianjur, Jawa Barat',
            'farmer' => 'Bu Lina',
            'image' => 'https://images.unsplash.com/photo-1571771894821-ce9b6c11b08e?w=700&q=85',
            'created_at' => '2026-11-08',
        ],
    ];

    $search = request('search', '');
    $selectedCategory = request('category', '');
    $sort = request('sort', 'latest');

    $filteredProducts = collect($products)
        ->filter(function ($product) use ($search, $selectedCategory) {
            $matchesSearch = $search === '' ||
                str_contains(strtolower($product['name']), strtolower($search)) ||
                str_contains(strtolower($product['category']), strtolower($search)) ||
                str_contains(strtolower($product['farmer']), strtolower($search));

            $matchesCategory = $selectedCategory === '' ||
                $product['category'] === $selectedCategory;

            return $matchesSearch && $matchesCategory;
        });

    if ($sort === 'price_low') {
        $filteredProducts = $filteredProducts->sortBy('price');
    } elseif ($sort === 'price_high') {
        $filteredProducts = $filteredProducts->sortByDesc('price');
    } else {
        $filteredProducts = $filteredProducts->sortByDesc('created_at');
    }

    $filteredProducts = $filteredProducts->values();

    $formatPrice = fn ($price) => 'Rp' . number_format($price, 0, ',', '.');
@endphp

{{-- PAGE HEADER --}}
<section class="border-b border-border bg-white">
    <div class="container-main py-10 md:py-14">

        <div class="max-w-2xl">
            <p class="text-sm font-semibold text-brand">
                Marketplace PanenHub
            </p>

            <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-text md:text-4xl">
                Temukan Hasil Panen Terbaik
            </h1>

            <p class="mt-3 text-sm leading-7 text-muted md:text-base">
                Jelajahi berbagai produk pertanian segar dan berkualitas
                langsung dari petani lokal.
            </p>
        </div>

        {{-- SEARCH --}}
        <form action="{{ url('/marketplace') }}" method="GET"
            class="mt-8 flex flex-col gap-3 sm:flex-row">

            <div class="relative flex-1">
                <svg class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-muted"
                    fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="1.8">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path stroke-linecap="round" d="m16 16 4 4"></path>
                </svg>

                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari produk atau nama petani..."
                    class="input-field pl-12"
                >
            </div>

            <input type="hidden" name="category" value="{{ $selectedCategory }}">
            <input type="hidden" name="sort" value="{{ $sort }}">

            <button type="submit" class="btn-primary sm:min-w-32">
                Cari Produk
            </button>
        </form>

    </div>
</section>


{{-- MARKETPLACE CONTENT --}}
<section class="container-main py-10 md:py-12">

    {{-- TOOLBAR --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

        <div>
            <h2 class="text-lg font-bold text-text">
                Semua Produk
            </h2>

            <p class="mt-1 text-sm text-muted">
                Menampilkan {{ $filteredProducts->count() }} produk
                @if ($selectedCategory)
                    dalam kategori {{ $selectedCategory }}
                @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">

            {{-- FILTER POPUP --}}
            <details class="group relative">
                <summary class="inline-flex cursor-pointer list-none items-center gap-2 rounded-xl border border-border bg-white px-4 py-3 text-sm font-semibold text-text transition hover:border-brand">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 6h16M7 12h10m-7 6h4"/>
                    </svg>

                    Filter

                    @if ($selectedCategory)
                        <span class="h-2 w-2 rounded-full bg-accent"></span>
                    @endif

                    <svg class="h-4 w-4 transition group-open:rotate-180"
                        fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m6 9 6 6 6-6"/>
                    </svg>
                </summary>

                <div class="absolute right-0 z-30 mt-3 w-72 rounded-2xl border border-border bg-white p-5 shadow-xl">

                    <div class="flex items-center justify-between">
                        <h3 class="font-bold text-text">Filter Produk</h3>

                        <a href="{{ url('/marketplace') }}"
                            class="text-xs font-semibold text-brand hover:underline">
                            Reset
                        </a>
                    </div>

                    <form action="{{ url('/marketplace') }}" method="GET">

                        <input type="hidden" name="search" value="{{ $search }}">
                        <input type="hidden" name="sort" value="{{ $sort }}">

                        <div class="mt-5">
                            <p class="mb-3 text-sm font-semibold text-text">
                                Kategori
                            </p>

                            <div class="space-y-3">
                                <label class="flex cursor-pointer items-center gap-3 text-sm text-muted">
                                    <input type="radio" name="category" value=""
                                        @checked($selectedCategory === '')
                                        class="accent-[#245C3A]">
                                    Semua Kategori
                                </label>

                                @foreach ($categories as $category)
                                    <label class="flex cursor-pointer items-center gap-3 text-sm text-muted">
                                        <input type="radio" name="category"
                                            value="{{ $category }}"
                                            @checked($selectedCategory === $category)
                                            class="accent-[#245C3A]">
                                        {{ $category }}
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <button type="submit" class="btn-primary mt-6 w-full">
                            Terapkan Filter
                        </button>

                    </form>
                </div>
            </details>

            {{-- SORT --}}
            <form action="{{ url('/marketplace') }}" method="GET">
                <input type="hidden" name="search" value="{{ $search }}">
                <input type="hidden" name="category" value="{{ $selectedCategory }}">

                <select name="sort" onchange="this.form.submit()"
                    class="rounded-xl border border-border bg-white px-4 py-3 text-sm font-medium text-text outline-none focus:border-brand">
                    <option value="latest" @selected($sort === 'latest')>
                        Terbaru
                    </option>
                    <option value="price_low" @selected($sort === 'price_low')>
                        Harga Terendah
                    </option>
                    <option value="price_high" @selected($sort === 'price_high')>
                        Harga Tertinggi
                    </option>
                </select>
            </form>

        </div>
    </div>


    {{-- ACTIVE FILTER --}}
    @if ($search || $selectedCategory)
        <div class="mt-6 flex flex-wrap items-center gap-2">

            <span class="text-xs text-muted">Filter aktif:</span>

            @if ($search)
                <span class="rounded-full bg-sage/30 px-3 py-1.5 text-xs font-medium text-brand">
                    Pencarian: {{ $search }}
                </span>
            @endif

            @if ($selectedCategory)
                <span class="rounded-full bg-sage/30 px-3 py-1.5 text-xs font-medium text-brand">
                    {{ $selectedCategory }}
                </span>
            @endif

            <a href="{{ url('/marketplace') }}"
                class="ml-1 text-xs font-semibold text-brand hover:underline">
                Hapus semua
            </a>
        </div>
    @endif


    {{-- PRODUCT GRID --}}
    @if ($filteredProducts->isNotEmpty())

        <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-4">

            @foreach ($filteredProducts as $product)
                <article class="product-card group">

                    {{-- IMAGE --}}
                    <a href="{{ url('/products/' . $product['id']) }}"
                        class="relative block overflow-hidden bg-[#F3F5F1]">

                        <img
                            src="{{ $product['image'] }}"
                            alt="{{ $product['name'] }}"
                            loading="lazy"
                            class="h-40 w-full object-cover transition duration-500 group-hover:scale-105 sm:h-52"
                        >

                        <span class="absolute left-3 top-3 rounded-lg bg-white/95 px-2.5 py-1 text-[10px] font-semibold text-brand shadow-sm">
                            {{ $product['category'] }}
                        </span>
                    </a>

                    {{-- PRODUCT INFO --}}
                    <div class="p-3 sm:p-4">

                        <p class="text-xs text-muted">
                            {{ $product['farmer'] }}
                        </p>

                        <a href="{{ url('/products/' . $product['id']) }}"
                            class="mt-1 block font-bold text-text transition hover:text-brand">
                            {{ $product['name'] }}
                        </a>

                        <div class="mt-2">
                            <p class="text-base font-extrabold text-brand">
                                {{ $formatPrice($product['price']) }}

                                <span class="text-xs font-medium text-muted">
                                    / {{ $product['unit'] }}
                                </span>
                            </p>
                        </div>

                        <div class="mt-3 space-y-1 border-t border-border pt-3">

                            <div class="flex items-center gap-1.5 text-xs text-muted">
                                <svg class="h-3.5 w-3.5 shrink-0"
                                    fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/>
                                    <circle cx="12" cy="10" r="2.5"/>
                                </svg>

                                <span class="truncate">
                                    {{ $product['location'] }}
                                </span>
                            </div>

                            <p class="text-xs text-muted">
                                Stok tersedia: {{ $product['stock'] }} {{ $product['unit'] }}
                            </p>
                        </div>

                    </div>
                </article>
            @endforeach

        </div>

    @else

        {{-- EMPTY STATE --}}
        <div class="mt-10 rounded-2xl border border-dashed border-border bg-white px-5 py-16 text-center">

            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-sage/20 text-brand">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="1.6">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path stroke-linecap="round" d="m16 16 4 4"></path>
                </svg>
            </div>

            <h3 class="mt-5 text-lg font-bold text-text">
                Produk tidak ditemukan
            </h3>

            <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-muted">
                Coba gunakan kata kunci lain atau ubah kategori pencarian Anda.
            </p>

            <a href="{{ url('/marketplace') }}" class="btn-primary mt-6">
                Lihat Semua Produk
            </a>

        </div>

    @endif

</section>

@endsection
