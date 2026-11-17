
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
@endphp

{{-- PAGE INTRO --}}
<section class="border-b border-[#E9EDE6] bg-[#F7F8F3]">
    <div class="container-main py-12 sm:py-16">

        <div class="max-w-2xl">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#43834D]">
                PANENHUB MARKETPLACE
            </p>

            <h1 class="mt-3 text-3xl font-extrabold leading-tight tracking-tight text-[#29372D] sm:text-4xl lg:text-5xl">
                Hasil panen pilihan,
                <span class="text-[#43834D]">langsung dari petani.</span>
            </h1>

            <p class="mt-4 max-w-xl text-sm leading-7 text-[#7D877D] sm:text-base">
                Temukan berbagai hasil pertanian lokal. Pilih produk yang kamu
                butuhkan dan terhubung langsung dengan petaninya.
            </p>
        </div>

        {{-- SEARCH --}}
        <form action="{{ route('marketplace') }}" method="GET"
            class="mt-8 flex max-w-3xl flex-col gap-2 rounded-xl border border-[#E5E9E2] bg-white p-2 sm:flex-row">

            <div class="flex min-w-0 flex-1 items-center gap-3 px-3">
                <svg class="h-5 w-5 shrink-0 text-[#89958A]"
                    fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="1.8">
                    <circle cx="11" cy="11" r="7"/>
                    <path stroke-linecap="round" d="m16 16 4 4"/>
                </svg>

                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari produk atau nama petani..."
                    class="w-full border-0 bg-transparent py-3 text-sm text-[#29372D] outline-none placeholder:text-[#A1AAA1] focus:ring-0"
                >
            </div>

            <input type="hidden" name="category" value="{{ $selectedCategory }}">
            <input type="hidden" name="sort" value="{{ $sort }}">

            <button type="submit"
                class="rounded-lg bg-[#245C3A] px-7 py-3 text-sm font-semibold text-white transition hover:bg-[#19482D]">
                Cari produk
            </button>
        </form>

    </div>
</section>


{{-- MARKETPLACE --}}
<section class="container-main py-10 sm:py-14">

    {{-- CATEGORY FILTER --}}
    <div>
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-[#29372D]">
                    Jelajahi kategori
                </h2>
                <p class="mt-1 text-xs text-[#899389]">
                    Pilih jenis hasil pertanian yang kamu cari.
                </p>
            </div>

            @if ($selectedCategory || $search)
                <a href="{{ route('marketplace', ['sort' => $sort]) }}"
                    class="text-xs font-semibold text-[#43834D] hover:underline">
                    Reset filter
                </a>
            @endif
        </div>

        <div class="mt-5 flex gap-3 overflow-x-auto pb-3">

            <a href="{{ route('marketplace', ['search' => $search, 'sort' => $sort]) }}"
                class="flex shrink-0 items-center gap-2 rounded-lg border px-4 py-3 text-sm font-semibold transition
                {{ !$selectedCategory
                    ? 'border-[#245C3A] bg-[#245C3A] text-white'
                    : 'border-[#E7EBE4] bg-white text-[#69766A] hover:border-[#AFC8A9]' }}">
                Semua produk
            </a>

            @foreach ($categories as $category)

                <a href="{{ route('marketplace', [
                    'search' => $search,
                    'category' => $category->slug,
                    'sort' => $sort,
                ]) }}"
                    class="flex shrink-0 items-center gap-3 rounded-lg border px-4 py-3 transition
                    {{ $selectedCategory === $category->slug
                        ? 'border-[#245C3A] bg-[#EDF4E9] text-[#245C3A]'
                        : 'border-[#E7EBE4] bg-white text-[#69766A] hover:border-[#AFC8A9]' }}">

                    <span class="flex h-8 w-8 items-center justify-center rounded-lg
                        {{ $selectedCategory === $category->slug ? 'bg-white' : 'bg-[#F0F4ED]' }}">

                        @switch($category->slug)

                            @case('sayuran')
                                <svg class="h-5 w-5 text-[#43834D]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 4C11 4 5 8 5 15a5 5 0 0 0 5 5c7 0 10-7 10-16Z"/>
                                    <path stroke-linecap="round" d="M3 22c4-6 8-10 14-14"/>
                                </svg>
                                @break

                            @case('buah-buahan')
                                <svg class="h-5 w-5 text-[#43834D]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7c-2-3 0-5 2-5m-2 5C7 4 3 8 3 13c0 5 3 9 7 9 1 0 2-.5 3-.5s2 .5 3 .5c4 0 7-4 7-9 0-5-4-9-9-6"/>
                                    <path stroke-linecap="round" d="M12 7c2-2 4-3 6-3"/>
                                </svg>
                                @break

                            @case('umbi-umbian')
                                <svg class="h-5 w-5 text-[#43834D]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 7c3-3 7-3 10 0l5 5-10 10L6 7Z"/>
                                    <path stroke-linecap="round" d="M6 7 3 3m3 4 1-5m-1 5-5-1"/>
                                </svg>
                                @break

                            @case('biji-bijian')
                                <svg class="h-5 w-5 text-[#43834D]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 22V3m0 7C8 10 6 7 6 5c4 0 6 2 6 5Zm0 5c-4 0-6-3-6-5 4 0 6 2 6 5Zm0-7c4 0 6-3 6-5-4 0-6 2-6 5Zm0 7c4 0 6-3 6-5-4 0-6 2-6 5Z"/>
                                </svg>
                                @break

                            @case('rempah')
                                <svg class="h-5 w-5 text-[#43834D]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 8c3-3 8-3 11 0 3 3 1 8-3 11-4 3-9 2-11-2-2-3 0-7 3-9Z"/>
                                    <path stroke-linecap="round" d="M7 8c0-3 2-5 5-5"/>
                                </svg>
                                @break

                            @default
                                <svg class="h-5 w-5 text-[#43834D]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21c-4-2-7-6-7-11 0-2 1-4 3-5 2 0 4 1 4 4 0-3 2-4 4-4 2 1 3 3 3 5 0 5-3 9-7 11Z"/>
                                </svg>

                        @endswitch
                    </span>

                    <span class="text-sm font-semibold">
                        {{ $category->name }}
                    </span>
                </a>

            @endforeach

        </div>
    </div>


    {{-- TOOLBAR --}}
    <div class="mt-10 flex flex-col justify-between gap-4 border-t border-[#E9EDE6] pt-7 sm:flex-row sm:items-center">

        <div>
            <h2 class="text-lg font-bold text-[#29372D]">
                Semua produk
            </h2>

            <p class="mt-1 text-sm text-[#899389]">
                Menampilkan {{ $products->total() }} produk

                @if ($selectedCategoryName)
                    dalam kategori {{ $selectedCategoryName }}
                @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">

            {{-- FILTER --}}
            <details class="group relative">
                <summary class="inline-flex cursor-pointer list-none items-center gap-2 rounded-lg border border-[#E5E9E2] bg-white px-4 py-3 text-sm font-semibold text-[#48564A] transition hover:border-[#AFC8A9]">

                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M7 12h10m-7 6h4"/>
                    </svg>

                    Filter kategori

                    <svg class="h-4 w-4 transition group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                    </svg>
                </summary>

                <div class="absolute right-0 z-30 mt-3 w-72 rounded-xl border border-[#E5E9E2] bg-white p-5 shadow-lg">

                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-[#29372D]">
                            Kategori
                        </h3>

                        <a href="{{ route('marketplace', ['search' => $search, 'sort' => $sort]) }}"
                            class="text-xs font-semibold text-[#43834D] hover:underline">
                            Reset
                        </a>
                    </div>

                    <form action="{{ route('marketplace') }}" method="GET">
                        <input type="hidden" name="search" value="{{ $search }}">
                        <input type="hidden" name="sort" value="{{ $sort }}">

                        <div class="mt-5 space-y-3">

                            <label class="flex cursor-pointer items-center gap-3 text-sm text-[#69766A]">
                                <input type="radio" name="category" value=""
                                    @checked($selectedCategory === '')
                                    class="accent-[#245C3A]">
                                Semua kategori
                            </label>

                            @foreach ($categories as $category)
                                <label class="flex cursor-pointer items-center gap-3 text-sm text-[#69766A]">
                                    <input type="radio" name="category"
                                        value="{{ $category->slug }}"
                                        @checked($selectedCategory === $category->slug)
                                        class="accent-[#245C3A]">
                                    {{ $category->name }}
                                </label>
                            @endforeach

                        </div>

                        <button type="submit"
                            class="mt-6 w-full rounded-lg bg-[#245C3A] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#19482D]">
                            Terapkan filter
                        </button>
                    </form>
                </div>
            </details>


            {{-- SORT --}}
            <form action="{{ route('marketplace') }}" method="GET">
                <input type="hidden" name="search" value="{{ $search }}">
                <input type="hidden" name="category" value="{{ $selectedCategory }}">

                <select name="sort"
                    onchange="this.form.submit()"
                    aria-label="Urutkan produk"
                    class="rounded-lg border border-[#E5E9E2] bg-white px-4 py-3 text-sm font-medium text-[#48564A] outline-none focus:border-[#43834D]">

                    <option value="latest" @selected($sort === 'latest')>
                        Terbaru
                    </option>

                    <option value="price_low" @selected($sort === 'price_low')>
                        Harga terendah
                    </option>

                    <option value="price_high" @selected($sort === 'price_high')>
                        Harga tertinggi
                    </option>
                </select>
            </form>

        </div>
    </div>


    {{-- ACTIVE FILTER --}}
    @if ($search || $selectedCategory)

        <div class="mt-5 flex flex-wrap items-center gap-2">
            <span class="text-xs text-[#899389]">
                Filter aktif:
            </span>

            @if ($search)
                <span class="rounded-md bg-[#EDF4E9] px-3 py-1.5 text-xs font-medium text-[#245C3A]">
                    Pencarian: {{ $search }}
                </span>
            @endif

            @if ($selectedCategory)
                <span class="rounded-md bg-[#EDF4E9] px-3 py-1.5 text-xs font-medium text-[#245C3A]">
                    {{ $selectedCategoryName ?? $selectedCategory }}
                </span>
            @endif

            <a href="{{ route('marketplace', ['sort' => $sort]) }}"
                class="text-xs font-semibold text-[#43834D] hover:underline">
                Hapus filter
            </a>
        </div>

    @endif


    {{-- PRODUCT GRID --}}
    @if ($products->isNotEmpty())

        <div class="mt-7 grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 lg:grid-cols-4">

            @foreach ($products as $product)

                <article class="group min-w-0">

                    {{-- IMAGE --}}
                    <a href="{{ route('products.show', $product->id) }}"
                        class="relative block overflow-hidden rounded-xl bg-[#EDF1E9]">

                        @if ($product->primaryImage)
                            <img
                                src="{{ asset('storage/' . $product->primaryImage->image_path) }}"
                                alt="{{ $product->name }}"
                                loading="lazy"
                                class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-105"
                            >
                        @else
                            <div class="flex aspect-[4/3] items-center justify-center text-sm text-[#89958A]">
                                Tidak ada gambar
                            </div>
                        @endif

                        <span class="absolute left-3 top-3 rounded-md bg-white px-2.5 py-1 text-[10px] font-semibold text-[#43834D]">
                            {{ $product->category->name ?? 'Produk' }}
                        </span>

                    </a>


                    {{-- PRODUCT INFO --}}
                    <div class="pt-3">

                        <p class="truncate text-xs text-[#899389]">
                            {{ $product->farmer?->farm_name ?? $product->farmer?->user?->name ?? 'Petani lokal' }}
                        </p>

                        <a href="{{ route('products.show', $product->id) }}"
                            class="mt-1 block">
                            <h3 class="line-clamp-1 text-sm font-bold text-[#29372D] transition group-hover:text-[#43834D]">
                                {{ $product->name }}
                            </h3>
                        </a>

                        {{-- RATING --}}
                        <div class="mt-1.5 flex flex-wrap items-center gap-1.5">
                            @if ($product->reviews_count > 0)
                                <span class="text-xs font-semibold text-[#A17B37]">
                                    ★ {{ number_format($product->reviews_avg_rating, 1) }}
                                </span>

                                <span class="text-xs text-[#A0A8A0]">
                                    ({{ $product->reviews_count }} ulasan)
                                </span>
                            @else
                                <span class="text-xs text-[#A0A8A0]">
                                    Belum ada ulasan
                                </span>
                            @endif
                        </div>

                        {{-- PRICE --}}
                        @php
                            $price = (float) $product->price;
                            $formattedPrice = floor($price) == $price
                                ? number_format($price, 0, ',', '.')
                                : number_format($price, 2, ',', '.');
                        @endphp

                        <p class="mt-2 text-base font-extrabold text-[#245C3A]">
                            Rp{{ $formattedPrice }}
                            <span class="text-xs font-medium text-[#929B92]">
                                / {{ $product->unit }}
                            </span>
                        </p>

                        {{-- DETAILS --}}
                        <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-[#EDF0E9] pt-3">

                            <div class="flex min-w-0 items-center gap-1.5 text-xs text-[#899389]">
                                <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/>
                                    <circle cx="12" cy="10" r="2.5"/>
                                </svg>

                                <span class="truncate">
                                    {{ $product->farmer?->city ?? 'Lokasi tidak tersedia' }}
                                    @if ($product->farmer?->province)
                                        , {{ $product->farmer->province }}
                                    @endif
                                </span>
                            </div>

                            <span class="shrink-0 text-[11px] text-[#899389]">
                                {{ $product->stock }} {{ $product->unit }}
                            </span>

                        </div>

                    </div>
                </article>

            @endforeach

        </div>


        {{-- PAGINATION --}}
        <div class="mt-12">
            {{ $products->links() }}
        </div>

    @else

        {{-- EMPTY STATE --}}
        <div class="mt-10 border-y border-[#E9EDE6] py-20 text-center">

            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#EDF4E9] text-[#43834D]">
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="1.6">
                    <circle cx="11" cy="11" r="7"/>
                    <path stroke-linecap="round" d="m16 16 4 4"/>
                </svg>
            </div>

            <h3 class="mt-5 text-lg font-bold text-[#29372D]">
                Produk tidak ditemukan
            </h3>

            <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-[#899389]">
                Coba gunakan kata kunci lain atau pilih kategori yang berbeda.
            </p>

            <a href="{{ route('marketplace') }}"
                class="mt-6 inline-flex rounded-lg bg-[#245C3A] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#19482D]">
                Lihat semua produk
            </a>

        </div>

    @endif

</section>

@endsection
