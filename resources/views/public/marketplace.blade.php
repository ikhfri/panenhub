@extends('layouts.public')

@section('title', 'Marketplace — PanenHub')
@section('description', 'Jelajahi dan temukan berbagai hasil pertanian segar langsung dari petani lokal.')

@section('content')

@php
    $search = request('search', '');
    $selectedCategory = request('category', '');
    $sort = request('sort', 'latest');

    $selectedCategoryName = $categories
        ->firstWhere('slug', $selectedCategory)?->name;

    $isFiltered = $search !== '' || $selectedCategory !== '';

    $resultsHeading = match (true) {
        $search !== '' => 'Hasil untuk “'.$search.'”',
        $selectedCategoryName !== null => $selectedCategoryName,
        default => 'Semua produk',
    };
@endphp

{{-- HEADER + SEARCH --}}
<section class="border-b border-[#E9EDE6] bg-[#F7F8F3]">
    <div class="container-main py-8 sm:py-10">

        <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-[#29372D] sm:text-3xl">
                    Marketplace
                </h1>
                <p class="mt-1.5 text-sm text-[#6F7A70]">
                    Hasil panen dari petani terverifikasi, dijual langsung tanpa perantara.
                </p>
            </div>

            <form action="{{ route('marketplace') }}" method="GET" role="search"
                class="flex w-full gap-2 rounded-xl border border-[#E5E9E2] bg-white p-1.5 lg:max-w-xl">

                <label class="flex min-w-0 flex-1 items-center gap-3 px-3">
                    <span class="sr-only">Cari produk</span>
                    <svg class="h-5 w-5 shrink-0 text-[#89958A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/>
                        <path stroke-linecap="round" d="m16 16 4 4"/>
                    </svg>

                    <input
                        type="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari produk atau nama kebun..."
                        class="w-full border-0 bg-transparent py-2.5 text-sm text-[#29372D] outline-none placeholder:text-[#A1AAA1] focus:ring-0"
                    >
                </label>

                @if ($selectedCategory)
                    <input type="hidden" name="category" value="{{ $selectedCategory }}">
                @endif
                <input type="hidden" name="sort" value="{{ $sort }}">

                <button type="submit"
                    class="shrink-0 rounded-lg bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#19482D]">
                    Cari
                </button>
            </form>
        </div>

        {{-- CATEGORY CHIPS (single category control) --}}
        <nav aria-label="Kategori" class="-mx-5 mt-6 overflow-x-auto px-5 md:-mx-8 md:px-8">
            <div class="flex w-max gap-2">
                <a href="{{ route('marketplace', array_filter(['search' => $search, 'sort' => $sort])) }}"
                    @if (! $selectedCategory) aria-current="page" @endif
                    @class([
                        'inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold transition',
                        'border-brand bg-brand text-white' => ! $selectedCategory,
                        'border-[#E1E6DE] bg-white text-[#48564A] hover:border-[#AFC8A9]' => $selectedCategory,
                    ])>
                    Semua
                </a>

                @foreach ($categories as $category)
                    @php $isActive = $selectedCategory === $category->slug; @endphp

                    <a href="{{ route('marketplace', array_filter(['search' => $search, 'category' => $category->slug, 'sort' => $sort])) }}"
                        @if ($isActive) aria-current="page" @endif
                        @class([
                            'inline-flex items-center gap-2 rounded-full border py-2 pl-2.5 pr-4 text-sm font-semibold transition',
                            'border-brand bg-brand text-white' => $isActive,
                            'border-[#E1E6DE] bg-white text-[#48564A] hover:border-[#AFC8A9]' => ! $isActive,
                        ])>
                        <x-public.category-icon :slug="$category->slug" class="h-4 w-4 {{ $isActive ? 'text-white' : 'text-[#43834D]' }}" />
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </nav>

    </div>
</section>


{{-- RESULTS --}}
<section class="container-main py-8 sm:py-10">

    {{-- TOOLBAR --}}
    <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-3">
        <div class="min-w-0">
            <h2 class="truncate text-lg font-bold text-[#29372D]">
                {{ $resultsHeading }}
            </h2>
            <p class="mt-0.5 text-sm text-[#6F7A70]">
                {{ $products->total() }} produk
                @if ($search && $selectedCategoryName)
                    di {{ $selectedCategoryName }}
                @endif
            </p>
        </div>

        <form action="{{ route('marketplace') }}" method="GET" class="flex items-center gap-2">
            @if ($search)
                <input type="hidden" name="search" value="{{ $search }}">
            @endif
            @if ($selectedCategory)
                <input type="hidden" name="category" value="{{ $selectedCategory }}">
            @endif

            <label for="sort" class="text-sm text-[#6F7A70]">Urutkan</label>
            <select id="sort" name="sort"
                onchange="this.form.submit()"
                class="rounded-lg border border-[#E5E9E2] bg-white py-2 pl-3 pr-8 text-sm font-medium text-[#48564A] outline-none focus:border-[#43834D]">
                <option value="latest" @selected($sort === 'latest')>Terbaru</option>
                <option value="price_low" @selected($sort === 'price_low')>Harga terendah</option>
                <option value="price_high" @selected($sort === 'price_high')>Harga tertinggi</option>
            </select>
            <noscript>
                <button type="submit" class="btn-secondary py-2">Terapkan</button>
            </noscript>
        </form>
    </div>

    {{-- ACTIVE FILTERS --}}
    @if ($isFiltered)
        <div class="mt-4 flex flex-wrap items-center gap-2">
            @if ($search)
                <a href="{{ route('marketplace', array_filter(['category' => $selectedCategory, 'sort' => $sort])) }}"
                    class="inline-flex items-center gap-1.5 rounded-full bg-[#EDF4E9] py-1.5 pl-3 pr-2 text-xs font-semibold text-brand hover:bg-[#E0EDDA]"
                    aria-label="Hapus pencarian {{ $search }}">
                    “{{ $search }}”
                    <span aria-hidden="true" class="text-sm leading-none">&times;</span>
                </a>
            @endif

            @if ($selectedCategory)
                <a href="{{ route('marketplace', array_filter(['search' => $search, 'sort' => $sort])) }}"
                    class="inline-flex items-center gap-1.5 rounded-full bg-[#EDF4E9] py-1.5 pl-3 pr-2 text-xs font-semibold text-brand hover:bg-[#E0EDDA]"
                    aria-label="Hapus filter kategori {{ $selectedCategoryName ?? $selectedCategory }}">
                    {{ $selectedCategoryName ?? $selectedCategory }}
                    <span aria-hidden="true" class="text-sm leading-none">&times;</span>
                </a>
            @endif

            @if ($search && $selectedCategory)
                <a href="{{ route('marketplace', ['sort' => $sort]) }}"
                    class="text-xs font-semibold text-[#43834D] hover:underline">
                    Hapus semua
                </a>
            @endif
        </div>
    @endif


    {{-- PRODUCT GRID --}}
    @if ($products->isNotEmpty())

        <div class="mt-6 grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 lg:grid-cols-4">

            @foreach ($products as $product)
                @php
                    $price = (float) $product->price;
                    $formattedPrice = floor($price) == $price
                        ? number_format($price, 0, ',', '.')
                        : number_format($price, 2, ',', '.');
                    $location = collect([$product->farmer?->city, $product->farmer?->province])->filter()->implode(', ');
                @endphp

                <article class="group flex min-w-0 flex-col">

                    <a href="{{ route('products.show', $product->id) }}"
                        class="relative block overflow-hidden rounded-xl bg-[#EDF1E9]">

                        @if ($product->primaryImage)
                            <img
                                src="{{ $product->primaryImage->url }}"
                                alt="{{ $product->name }}"
                                loading="lazy"
                                class="aspect-4/3 w-full object-cover transition duration-500 group-hover:scale-105"
                            >
                        @else
                            <div class="flex aspect-4/3 items-center justify-center text-[#89958A]">
                                <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.3" aria-hidden="true">
                                    <rect x="3" y="3" width="18" height="18" rx="2"/>
                                    <circle cx="8.5" cy="8.5" r="1.5"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 15-5-5L5 21"/>
                                </svg>
                                <span class="sr-only">Tidak ada gambar</span>
                            </div>
                        @endif

                        <span class="absolute left-3 top-3 rounded-md bg-white/95 px-2.5 py-1 text-[10px] font-semibold text-[#43834D]">
                            {{ $product->category->name ?? 'Produk' }}
                        </span>

                        @if ($product->stock <= 10)
                            <span class="absolute bottom-3 left-3 rounded-md bg-[#B86A1D] px-2.5 py-1 text-[10px] font-semibold text-white">
                                Sisa {{ $product->stock }} {{ $product->unit }}
                            </span>
                        @endif
                    </a>

                    <div class="flex flex-1 flex-col pt-3">
                        <a href="{{ route('products.show', $product->id) }}">
                            <h3 class="line-clamp-2 text-sm font-bold leading-snug text-[#29372D] transition group-hover:text-[#43834D]">
                                {{ $product->name }}
                            </h3>
                        </a>

                        <p class="mt-1.5 text-base font-extrabold text-brand">
                            Rp{{ $formattedPrice }}
                            <span class="text-xs font-medium text-[#6F7A70]">/ {{ $product->unit }}</span>
                        </p>

                        @if ($product->reviews_count > 0)
                            <p class="mt-1 text-xs">
                                <span class="font-semibold text-[#A17B37]">★ {{ number_format($product->reviews_avg_rating, 1) }}</span>
                                <span class="text-[#879087]">({{ $product->reviews_count }} ulasan)</span>
                            </p>
                        @endif

                        <div class="mt-auto pt-3">
                        <div class="space-y-1 border-t border-[#EDF0E9] pt-3 text-xs text-[#6F7A70]">
                            <p class="truncate font-medium text-[#48564A]">
                                {{ $product->farmer?->farm_name ?? $product->farmer?->user?->name ?? 'Petani lokal' }}
                            </p>

                            <div class="flex items-center justify-between gap-2">
                                <span class="flex min-w-0 items-center gap-1">
                                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/>
                                        <circle cx="12" cy="10" r="2.5"/>
                                    </svg>
                                    <span class="truncate">{{ $location !== '' ? $location : 'Lokasi belum diisi' }}</span>
                                </span>

                                @if ($product->stock > 10)
                                    <span class="shrink-0">Stok {{ $product->stock }} {{ $product->unit }}</span>
                                @endif
                            </div>
                        </div>
                        </div>
                    </div>
                </article>
            @endforeach

        </div>

        @if ($products->hasPages())
            <div class="mt-12">
                {{ $products->links() }}
            </div>
        @endif

    @else

        {{-- EMPTY STATE --}}
        <div class="mt-8 rounded-2xl border border-dashed border-[#DCE5D8] bg-white px-6 py-16 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#EDF4E9] text-[#43834D]">
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"/>
                    <path stroke-linecap="round" d="m16 16 4 4"/>
                </svg>
            </div>

            @if ($isFiltered)
                <h3 class="mt-5 text-lg font-bold text-[#29372D]">Produk tidak ditemukan</h3>
                <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-[#6F7A70]">
                    @if ($search)
                        Tidak ada produk yang cocok dengan “{{ $search }}”@if ($selectedCategoryName) di kategori {{ $selectedCategoryName }}@endif.
                        Coba kata kunci lain atau periksa ejaannya.
                    @else
                        Belum ada produk tersedia di kategori {{ $selectedCategoryName ?? $selectedCategory }}.
                    @endif
                </p>
                <a href="{{ route('marketplace', ['sort' => $sort]) }}" class="btn-primary mt-6">
                    Lihat semua produk
                </a>
            @else
                <h3 class="mt-5 text-lg font-bold text-[#29372D]">Belum ada produk</h3>
                <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-[#6F7A70]">
                    Produk dari petani terverifikasi akan tampil di sini setelah diterbitkan.
                </p>
            @endif
        </div>

    @endif

</section>

@endsection
