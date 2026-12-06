@extends('layouts.public')

@section('title', 'PanenHub — Hasil Pertanian Segar dari Petani Lokal')
@section('description', 'Temukan hasil pertanian segar langsung dari petani lokal melalui PanenHub.')

@section('content')

{{-- HERO --}}
<section class="overflow-hidden bg-[#F7F8F3]">
    <div class="container-main grid items-center gap-10 py-12 sm:py-16 lg:grid-cols-[minmax(0,1.1fr)_minmax(0,1fr)] lg:gap-14 lg:py-20">

        <div class="max-w-xl">
            <div class="inline-flex items-center gap-2 text-xs font-semibold tracking-wide text-[#477B4E]">
                <span class="h-2 w-2 rounded-full bg-[#6A9C65]"></span>
                MARKETPLACE PERTANIAN LOKAL
            </div>

            <h1 class="mt-6 text-4xl font-extrabold leading-[1.1] tracking-tight text-[#28382D] sm:text-5xl xl:text-[56px]">
                Hasil bumi segar,
                <span class="block text-[#43834D]">langsung dari petani.</span>
            </h1>

            <p class="mt-6 max-w-lg text-sm leading-7 text-[#778078] sm:text-base">
                Temukan hasil pertanian berkualitas dari petani lokal.
                Pilih produk, pesan kebutuhanmu, dan dukung pertanian Indonesia.
            </p>

            <form action="{{ route('marketplace') }}" method="GET"
                class="mt-8 flex flex-col gap-2 rounded-xl border border-[#E5E9E2] bg-white p-2 sm:flex-row">

                <div class="flex min-w-0 flex-1 items-center gap-3 px-3">
                    <svg class="h-5 w-5 shrink-0 text-[#89958A]" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <circle cx="11" cy="11" r="7"/>
                        <path stroke-linecap="round" d="m16 16 4 4"/>
                    </svg>

                    <input
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari sayuran, buah, atau hasil panen..."
                        class="w-full border-0 bg-transparent py-3 text-sm text-[#25352A] outline-none placeholder:text-[#A1AAA1] focus:ring-0"
                    >
                </div>

                <button type="submit"
                    class="rounded-lg bg-brand px-7 py-3 text-sm font-semibold text-white transition hover:bg-[#19482D]">
                    Cari produk
                </button>
            </form>

            @if ($categories->isNotEmpty())
                <div class="mt-5 flex flex-wrap items-center gap-2">
                    <span class="text-xs font-medium text-[#657366]">Populer:</span>

                    @foreach ($categories->take(4) as $category)
                        <a href="{{ route('marketplace', ['category' => $category->slug]) }}"
                            class="rounded-full border border-[#DCE5D8] bg-white px-3 py-1.5 text-xs font-semibold text-[#3F5A45] transition hover:border-brand hover:text-brand">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="relative">
            <div class="relative overflow-hidden rounded-2xl">
                <img
                    src="https://images.unsplash.com/photo-1488459716781-31db52582fe9?w=1200&q=80"
                    alt="Aneka sayur dan buah segar di lapak pasar"
                    fetchpriority="high"
                    class="h-72 w-full object-cover sm:h-104 lg:h-120"
                >

                <div class="absolute inset-0 bg-linear-to-t from-[#163D2B]/45 via-transparent to-transparent"></div>

                <div class="absolute bottom-5 left-5 right-5 sm:bottom-7 sm:left-7 sm:right-7">
                    <p class="text-xs font-medium text-white/80">
                        Mendukung hasil bumi lokal
                    </p>
                    <p class="mt-1 text-xl font-bold text-white sm:text-2xl">
                        Dari kebun, untuk kehidupan.
                    </p>
                </div>
            </div>
        </div>

    </div>
</section>


{{-- BENEFITS --}}
<section class="border-y border-[#EDF0E9] bg-white">
    <div class="container-main grid gap-6 py-7 sm:grid-cols-3 sm:gap-8">

        <div class="flex items-center gap-4">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#EDF4E9] text-[#43834D]">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m-7-7c0-5 3-9 7-9s7 4 7 9"/>
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-bold text-[#29372D]">Langsung dari Petani</h3>
                <p class="mt-1 text-xs text-[#879087]">Terhubung dengan pemilik hasil panen.</p>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#EDF4E9] text-[#43834D]">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/>
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-bold text-[#29372D]">Petani Terverifikasi</h3>
                <p class="mt-1 text-xs text-[#879087]">Informasi penjual lebih terpercaya.</p>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#EDF4E9] text-[#43834D]">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                    <path stroke-linecap="round" d="M3 10h18m-14 5h4"/>
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-bold text-[#29372D]">Transaksi Langsung</h3>
                <p class="mt-1 text-xs text-[#879087]">Pembayaran langsung kepada petani.</p>
            </div>
        </div>

    </div>
</section>


{{-- CATEGORIES --}}
<section class="container-main py-16 sm:py-20">

    <div class="flex items-end justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.15em] text-[#43834D]">
                Jelajahi produk
            </p>

            <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-[#29372D] sm:text-3xl">
                Belanja berdasarkan kategori
            </h2>

            <p class="mt-2 text-sm text-[#879087]">
                Temukan hasil pertanian sesuai kebutuhanmu.
            </p>
        </div>

        <a href="{{ route('marketplace') }}"
            class="hidden text-sm font-semibold text-[#43834D] transition hover:text-brand sm:inline-flex">
            Lihat semua →
        </a>
    </div>

    <div class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">

        @forelse ($categories as $category)

            <a href="{{ route('marketplace', ['category' => $category->slug]) }}"
                class="group flex flex-col gap-4 rounded-xl border border-[#E9EDE6] bg-white p-4 transition hover:border-[#A9C7A4] hover:bg-[#F8FAF6] sm:p-5">

                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#EDF4E9] text-[#43834D] transition group-hover:bg-brand group-hover:text-white">

                    <x-public.category-icon :slug="$category->slug" class="h-6 w-6" />

                </div>

                <div class="min-w-0">
                    <h3 class="text-sm font-bold leading-snug text-[#29372D] transition group-hover:text-[#43834D]">
                        {{ $category->name }}
                    </h3>

                    <p class="mt-1 text-xs text-[#6F7A70]">
                        {{ $category->products_count > 0 ? $category->products_count.' produk tersedia' : 'Segera hadir' }}
                    </p>
                </div>

            </a>

        @empty

            <div class="col-span-full rounded-xl border border-dashed border-[#DCE5D8] p-8 text-center">
                <p class="text-sm text-[#879087]">
                    Belum ada kategori tersedia.
                </p>
            </div>

        @endforelse

    </div>
</section>


{{-- FEATURED PRODUCTS --}}
<section class="bg-[#F7F8F3] py-16 sm:py-20">
    <div class="container-main">

        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.15em] text-[#43834D]">
                    Pilihan untukmu
                </p>

                <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-[#29372D] sm:text-3xl">
                    Hasil panen pilihan
                </h2>

                <p class="mt-2 text-sm text-[#879087]">
                    Produk yang tersedia dari petani lokal.
                </p>
            </div>

            <a href="{{ route('marketplace') }}"
                class="hidden text-sm font-semibold text-[#43834D] transition hover:text-brand sm:inline-flex">
                Lihat semua →
            </a>
        </div>

        <div class="mt-8 grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">

            @forelse ($products as $product)

                <article class="group overflow-hidden rounded-xl border border-[#E9EDE6] bg-white transition hover:border-[#C7D7C2]">

                    <a href="{{ route('products.show', $product->id) }}"
                        class="relative block overflow-hidden bg-[#EDF1E9]">

                        @if ($product->primaryImage)

                            <img
                                src="{{ $product->primaryImage->url }}"
                                alt="{{ $product->name }}"
                                loading="lazy"
                                class="h-40 w-full object-cover transition duration-500 group-hover:scale-105 sm:h-52"
                            >

                        @else

                            <div class="flex h-40 items-center justify-center text-[#89958A] sm:h-52">
                                <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.3">
                                    <rect x="3" y="3" width="18" height="18" rx="2"/>
                                    <circle cx="8.5" cy="8.5" r="1.5"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 15-5-5L5 21"/>
                                </svg>
                            </div>

                        @endif

                        <span class="absolute left-3 top-3 rounded-md bg-white px-2.5 py-1 text-[10px] font-semibold text-[#43834D]">
                            {{ $product->category->name ?? 'Produk' }}
                        </span>

                    </a>

                    <div class="p-3 sm:p-4">

                        <a href="{{ route('products.show', $product->id) }}">
                            <h3 class="line-clamp-1 text-sm font-bold text-[#29372D] transition group-hover:text-[#43834D]">
                                {{ $product->name }}
                            </h3>
                        </a>

                        <p class="mt-2 text-base font-extrabold text-brand">
                            Rp{{ number_format($product->price, 0, ',', '.') }}

                            <span class="text-xs font-medium text-[#929B92]">
                                / {{ $product->unit }}
                            </span>
                        </p>

                        <div class="mt-3 border-t border-[#F0F2ED] pt-3">
                            <div class="flex items-center justify-between gap-2">
                                <p class="truncate text-xs font-medium text-[#5F6B60]">
                                    {{ $product->farmer?->farm_name ?? $product->farmer?->user?->name ?? 'Petani lokal' }}
                                </p>

                                @if ($product->reviews_count > 0)
                                    <span class="shrink-0 text-xs font-semibold text-[#A17B37]">
                                        ★ {{ number_format($product->reviews_avg_rating, 1) }}
                                        <span class="font-normal text-[#879087]">({{ $product->reviews_count }})</span>
                                    </span>
                                @endif
                            </div>

                            <div class="mt-1 flex items-center justify-between gap-2 text-[11px]">
                                <span class="truncate text-[#879087]">
                                    {{ $product->farmer?->city ?? 'Indonesia' }}
                                </span>

                                @if ($product->stock <= 10)
                                    <span class="shrink-0 font-semibold text-[#B86A1D]">
                                        Sisa {{ $product->stock }} {{ $product->unit }}
                                    </span>
                                @else
                                    <span class="shrink-0 text-[#879087]">
                                        Stok {{ $product->stock }} {{ $product->unit }}
                                    </span>
                                @endif
                            </div>
                        </div>

                    </div>
                </article>

            @empty

                <div class="col-span-full rounded-xl border border-dashed border-[#DCE5D8] bg-white px-6 py-14 text-center">
                    <p class="font-semibold text-[#29372D]">
                        Belum ada produk tersedia
                    </p>
                    <p class="mt-2 text-sm text-[#879087]">
                        Produk dari petani akan tampil di sini setelah tersedia.
                    </p>
                </div>

            @endforelse

        </div>

        <div class="mt-8 text-center sm:hidden">
            <a href="{{ route('marketplace') }}"
                class="inline-flex rounded-lg bg-brand px-6 py-3 text-sm font-semibold text-white">
                Lihat semua produk
            </a>
        </div>

    </div>
</section>


{{-- FARMER CTA --}}
<section class="container-main py-16 sm:py-20">

    <div class="grid overflow-hidden rounded-2xl bg-brand lg:grid-cols-2">

        <div class="flex flex-col justify-center px-7 py-12 sm:px-12 sm:py-16">

            <span class="text-xs font-bold uppercase tracking-[0.15em] text-[#B9D4AD]">
                Untuk petani Indonesia
            </span>

            <h2 class="mt-4 max-w-lg text-3xl font-extrabold leading-tight tracking-tight text-white sm:text-4xl">
                Hasil panenmu layak dikenal lebih luas.
            </h2>

            <p class="mt-5 max-w-md text-sm leading-7 text-white/75">
                Bergabung dengan PanenHub dan tampilkan produk pertanianmu
                agar lebih mudah ditemukan oleh calon pembeli.
            </p>

            <div class="mt-8">
                <a href="{{ route('register') }}"
                    class="inline-flex items-center gap-2 rounded-lg bg-white px-6 py-3 text-sm font-bold text-brand transition hover:bg-[#EDF4E9]">
                    Mulai bergabung
                    <span>→</span>
                </a>
            </div>

        </div>

        <div class="relative min-h-65 lg:min-h-full">
            <img
                src="https://images.unsplash.com/photo-1592982537447-7440770cbfc9?w=1000&q=85"
                alt="Petani lokal di perkebunan"
                loading="lazy"
                class="absolute inset-0 h-full w-full object-cover"
            >
            <div class="absolute inset-0 bg-linear-to-r from-brand/40 to-transparent"></div>
        </div>

    </div>
</section>

@endsection