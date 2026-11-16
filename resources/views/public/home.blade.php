
@extends('layouts.public')

@section('title', 'PanenHub — Hasil Pertanian Lokal, Langsung dari Petani')
@section('description', 'Temukan hasil pertanian segar dan berkualitas langsung dari petani lokal melalui PanenHub.')

@section('content')

@php
    $categories = [
        ['name' => 'Sayuran', 'icon' => '🥬', 'count' => '120+ produk'],
        ['name' => 'Buah-buahan', 'icon' => '🍌', 'count' => '85+ produk'],
        ['name' => 'Umbi-umbian', 'icon' => '🥔', 'count' => '45+ produk'],
        ['name' => 'Biji-bijian', 'icon' => '🌽', 'count' => '60+ produk'],
        ['name' => 'Rempah', 'icon' => '🌶️', 'count' => '35+ produk'],
    ];

    $products = [
        [
            'name' => 'Tomat Segar',
            'category' => 'Sayuran',
            'price' => 12000,
            'unit' => 'kg',
            'stock' => '50 kg',
            'location' => 'Bogor, Jawa Barat',
            'image' => 'https://images.unsplash.com/photo-1546094096-0df4bcaaa337?w=700&q=85',
        ],
        [
            'name' => 'Cabai Merah',
            'category' => 'Sayuran',
            'price' => 28000,
            'unit' => 'kg',
            'stock' => '20 kg',
            'location' => 'Cianjur, Jawa Barat',
            'image' => 'https://images.unsplash.com/photo-1588252303782-cb80119abd6d?w=700&q=85',
        ],
        [
            'name' => 'Wortel Segar',
            'category' => 'Sayuran',
            'price' => 14000,
            'unit' => 'kg',
            'stock' => '60 kg',
            'location' => 'Bandung, Jawa Barat',
            'image' => 'https://images.unsplash.com/photo-1445282768818-728615cc910a?w=700&q=85',
        ],
        [
            'name' => 'Kentang Lokal',
            'category' => 'Umbi-umbian',
            'price' => 15000,
            'unit' => 'kg',
            'stock' => '80 kg',
            'location' => 'Garut, Jawa Barat',
            'image' => 'https://images.unsplash.com/photo-1518977676601-b53f82aba655?w=700&q=85',
        ],
    ];

    $formatPrice = fn ($price) => 'Rp' . number_format($price, 0, ',', '.');
@endphp

{{-- HERO SECTION --}}
<section class="relative isolate flex min-h-[620px] items-center overflow-hidden">

    {{-- Background Image --}}
    <div class="absolute inset-0 -z-20">
        <img
            src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=2000&q=90"
            alt="Perkebunan hijau"
            class="h-full w-full object-cover"
        >
    </div>

    {{-- Overlay --}}
    <div class="absolute inset-0 -z-10 bg-[#163D2B]/65"></div>
    <div class="absolute inset-0 -z-10 bg-gradient-to-b from-[#163D2B]/30 via-[#163D2B]/40 to-[#163D2B]/75"></div>

    <div class="container-main w-full py-20 md:py-28">

        <div class="mx-auto max-w-4xl text-center">

         

            {{-- Heading --}}
            <h1 class="mx-auto mt-7 max-w-3xl text-4xl font-extrabold leading-[1.15] tracking-tight text-white sm:text-5xl lg:text-6xl">
                Panen Segar Langsung dari Petani
                <span class="text-[#C5DDB5]">Desa ke Meja Anda.</span>
            </h1>

            {{-- Description --}}
            <p class="mx-auto mt-5 max-w-2xl text-sm leading-7 text-white/80 sm:text-base">
                Belanja hasil bumi pilihan langsung dari tangan pertama.
                Temukan berbagai produk pertanian lokal dengan harga
                terbaik dan kualitas terjaga.
            </p>

            {{-- Search Container --}}
            <div class="mx-auto mt-9 max-w-3xl rounded-2xl bg-white p-2 shadow-2xl shadow-black/20">

                <form action="{{ url('/marketplace') }}" method="GET"
                    class="flex flex-col gap-2 sm:flex-row">

                    <div class="flex min-w-0 flex-1 items-center gap-3 px-3">

                        <svg class="h-5 w-5 shrink-0 text-[#849084]"
                            fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path stroke-linecap="round" d="m16 16 4 4"></path>
                        </svg>

                        <input
                            type="search"
                            name="search"
                            placeholder="Cari komoditas, varietas sayur, atau nama petani..."
                            class="w-full border-0 bg-transparent py-3 text-sm text-[#234B3C] outline-none placeholder:text-[#9CA69C] focus:ring-0"
                        >

                    </div>

                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#234B3C] px-7 py-3 text-sm font-semibold text-white transition hover:bg-[#193A2D]">
                        Cari Panen
                        <span>→</span>
                    </button>

                </form>

                {{-- Popular Searches --}}
                <div class="flex flex-wrap items-center gap-2 px-3 pb-2 pt-3">

                    <span class="mr-1 text-[10px] font-bold uppercase tracking-wider text-[#9CA69C]">
                        Pencarian populer:
                    </span>

                    @foreach (['Beras Premium', 'Cabai Rawit', 'Alpukat Mentega', 'Bayam Organik'] as $keyword)
                        <a href="{{ url('/marketplace') }}?search={{ urlencode($keyword) }}"
                            class="rounded-full bg-[#F0F4ED] px-3 py-1.5 text-[11px] font-medium text-[#45634E] transition hover:bg-[#DCE9D6]">
                            {{ $keyword }}
                        </a>
                    @endforeach

                </div>

            </div>

            {{-- Trust Indicators --}}
            <div class="mt-8 flex flex-wrap items-center justify-center gap-x-7 gap-y-4">

                <div class="flex items-center gap-2 text-xs text-white/90">
                    <span class="text-[#C5DDB5]">✓</span>
                    100% Petani Terverifikasi
                </div>

                <span class="hidden h-1 w-1 rounded-full bg-white/40 sm:block"></span>

                <div class="flex items-center gap-2 text-xs text-white/90">
                    <span class="text-[#C5DDB5]">↗</span>
                    Transfer Langsung ke Petani
                </div>

                <span class="hidden h-1 w-1 rounded-full bg-white/40 sm:block"></span>

                <div class="flex items-center gap-2 text-xs text-white/90">
                    <span class="text-[#C5DDB5]">✓</span>
                    Bisa COD / Ambil di Kebun
                </div>

            </div>

        </div>

    </div>
</section>




{{-- BENEFITS --}}
<section class="border-y border-border bg-surface">
    <div class="container-main grid gap-8 py-8 sm:grid-cols-3">

        <div class="flex items-center gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-sage/30 text-brand">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m-7-7c0-5 3-9 7-9s7 4 7 9M5 14c2 0 4 1 7 4m7-4c-2 0-4 1-7 4"/>
                </svg>
            </div>

            <div>
                <h3 class="font-bold text-text">Langsung dari Petani</h3>
                <p class="mt-1 text-sm text-muted">Produk berasal dari petani lokal.</p>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-sage/30 text-brand">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3 4 7v5c0 5 3.5 8 8 9 4.5-1 8-4 8-9V7l-8-4Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/>
                </svg>
            </div>

            <div>
                <h3 class="font-bold text-text">Petani Terverifikasi</h3>
                <p class="mt-1 text-sm text-muted">Informasi petani lebih terpercaya.</p>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-sage/30 text-brand">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 0 0-5-3.87M17 20H7m10 0v-2c0-.7-.15-1.37-.42-1.96M7 20H2v-2a4 4 0 0 1 5-3.87M7 20v-2c0-.7.15-1.37.42-1.96m0 0a5 5 0 0 1 9.16 0M15 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                </svg>
            </div>

            <div>
                <h3 class="font-bold text-text">Dukung Petani Lokal</h3>
                <p class="mt-1 text-sm text-muted">Bantu ekonomi pertanian lokal.</p>
            </div>
        </div>

    </div>
</section>


{{-- CATEGORIES --}}
<section class="container-main py-20">

    <div class="flex items-end justify-between gap-4">
        <div>
            <p class="text-sm font-semibold text-brand">Jelajahi produk</p>

            <h2 class="section-heading mt-2">
                Kategori Pilihan
            </h2>

            <p class="mt-3 text-sm text-muted">
                Temukan berbagai hasil pertanian sesuai kebutuhan Anda.
            </p>
        </div>

        <a href="{{ url('/marketplace') }}"
            class="hidden items-center gap-2 text-sm font-bold text-brand hover:text-accent sm:inline-flex">
            Semua kategori
            <span aria-hidden="true">→</span>
        </a>
    </div>

    <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">

        @foreach ($categories as $category)
            <a
                href="{{ url('/marketplace') }}?category={{ urlencode($category['name']) }}"
                class="group rounded-2xl border border-border bg-surface p-6 text-center transition duration-200 hover:-translate-y-1 hover:border-sage hover:shadow-md"
            >
                <span class="text-4xl">{{ $category['icon'] }}</span>

                <h3 class="mt-4 font-bold text-text transition group-hover:text-brand">
                    {{ $category['name'] }}
                </h3>

                <p class="mt-1 text-xs text-muted">
                    {{ $category['count'] }}
                </p>
            </a>
        @endforeach

    </div>
</section>


{{-- FEATURED PRODUCTS --}}
<section class="bg-surface py-20">
    <div class="container-main">

        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-brand">Pilihan untuk Anda</p>

                <h2 class="section-heading mt-2">
                    Produk Pilihan
                </h2>

                <p class="mt-3 text-sm text-muted">
                    Hasil panen pilihan dari petani lokal.
                </p>
            </div>

            <a href="{{ url('/marketplace') }}"
                class="hidden items-center gap-2 text-sm font-bold text-brand hover:text-accent sm:inline-flex">
                Lihat semua
                <span aria-hidden="true">→</span>
            </a>
        </div>

        <div class="mt-8 grid grid-cols-2 gap-4 md:grid-cols-4">

            @foreach ($products as $product)
                <article class="product-card group">

                    <a href="{{ url('/products/tomat-segar') }}" class="block overflow-hidden">
                        <img
                            src="{{ $product['image'] }}"
                            alt="{{ $product['name'] }}"
                            loading="lazy"
                            class="h-40 w-full object-cover transition duration-500 group-hover:scale-105 sm:h-52"
                        >
                    </a>

                    <div class="p-4">

                        <p class="text-xs text-muted">
                            {{ $product['category'] }}
                        </p>

                        <h3 class="mt-1 font-bold text-text">
                            {{ $product['name'] }}
                        </h3>

                        <p class="mt-2 text-base font-extrabold text-accent">
                            {{ $formatPrice($product['price']) }}

                            <span class="text-xs font-medium text-muted">
                                / {{ $product['unit'] }}
                            </span>
                        </p>

                        <div class="mt-3 flex flex-col gap-1 text-xs text-muted">
                            <span>Stok: {{ $product['stock'] }}</span>
                            <span>{{ $product['location'] }}</span>
                        </div>

                    </div>
                </article>
            @endforeach

        </div>

        <div class="mt-8 text-center sm:hidden">
            <a href="{{ url('/marketplace') }}" class="btn-secondary">
                Lihat Semua Produk
            </a>
        </div>

    </div>
</section>


{{-- HOW IT WORKS --}}
<section class="container-main py-20">

    <div class="mx-auto max-w-2xl text-center">
        <p class="text-sm font-semibold text-brand">Mudah dan praktis</p>

        <h2 class="section-heading mt-2">
            Cara Kerja PanenHub
        </h2>

        <p class="mt-3 text-sm leading-7 text-muted">
            Belanja hasil pertanian langsung dari petani dengan proses yang sederhana.
        </p>
    </div>

    <div class="mt-14 grid gap-10 md:grid-cols-3">

        <div class="text-center">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-sage/30 text-brand">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                    <circle cx="10.5" cy="10.5" r="6.5"/>
                    <path stroke-linecap="round" d="m16 16 5 5"/>
                </svg>
            </div>

            <span class="mt-5 inline-block text-xs font-bold tracking-wider text-accent">
                LANGKAH 01
            </span>

            <h3 class="mt-2 text-lg font-bold text-text">
                Cari Produk
            </h3>

            <p class="mx-auto mt-2 max-w-xs text-sm leading-7 text-muted">
                Jelajahi berbagai hasil pertanian dan pilih produk yang Anda butuhkan.
            </p>
        </div>

        <div class="text-center">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-sage/30 text-brand">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                    <path stroke-linecap="round" d="M3 10h18m-14 5h4"/>
                </svg>
            </div>

            <span class="mt-5 inline-block text-xs font-bold tracking-wider text-accent">
                LANGKAH 02
            </span>

            <h3 class="mt-2 text-lg font-bold text-text">
                Pesan dan Bayar
            </h3>

            <p class="mx-auto mt-2 max-w-xs text-sm leading-7 text-muted">
                Buat pesanan dan lakukan pembayaran langsung kepada petani.
            </p>
        </div>

        <div class="text-center">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-sage/30 text-brand">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h11v11H3zM14 11h4l3 3v4h-7z"/>
                    <circle cx="7.5" cy="19" r="2"/>
                    <circle cx="17.5" cy="19" r="2"/>
                </svg>
            </div>

            <span class="mt-5 inline-block text-xs font-bold tracking-wider text-accent">
                LANGKAH 03
            </span>

            <h3 class="mt-2 text-lg font-bold text-text">
                Atur Pengiriman
            </h3>

            <p class="mx-auto mt-2 max-w-xs text-sm leading-7 text-muted">
                Koordinasikan pengiriman atau pengambilan langsung bersama petani.
            </p>
        </div>

    </div>
</section>


{{-- WHY PANENHUB --}}
<section class="border-y border-border bg-surface py-20">
    <div class="container-main grid items-center gap-12 md:grid-cols-2">

        <div>
            <p class="text-sm font-semibold text-brand">
                Mengapa PanenHub?
            </p>

            <h2 class="section-heading mt-2 max-w-lg">
                Menghubungkan hasil panen dengan lebih mudah.
            </h2>

            <p class="mt-4 max-w-lg text-sm leading-8 text-muted">
                PanenHub hadir sebagai tempat bertemunya petani dan pembeli.
                Kami membantu memperluas akses pasar bagi petani lokal sekaligus
                memudahkan pembeli menemukan produk pertanian.
            </p>

            <div class="mt-8 space-y-6">

                <div class="flex gap-4">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sage/30 text-brand">
                        ✓
                    </span>

                    <div>
                        <h3 class="font-bold text-text">
                            Akses langsung ke petani
                        </h3>

                        <p class="mt-1 text-sm text-muted">
                            Temukan produk dan informasi dari pemilik hasil panen.
                        </p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sage/30 text-brand">
                        ✓
                    </span>

                    <div>
                        <h3 class="font-bold text-text">
                            Pilihan produk beragam
                        </h3>

                        <p class="mt-1 text-sm text-muted">
                            Jelajahi hasil pertanian dari berbagai kategori.
                        </p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sage/30 text-brand">
                        ✓
                    </span>

                    <div>
                        <h3 class="font-bold text-text">
                            Dukung ekonomi lokal
                        </h3>

                        <p class="mt-1 text-sm text-muted">
                            Bantu petani memperluas jangkauan pasar mereka.
                        </p>
                    </div>
                </div>

            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <img
                src="https://images.unsplash.com/photo-1592982537447-7440770cbfc9?w=700&q=85"
                alt="Petani merawat tanaman"
                loading="lazy"
                class="mt-10 h-64 w-full rounded-2xl object-cover"
            >

            <img
                src="https://images.unsplash.com/photo-1595855759920-86582396756a?w=700&q=85"
                alt="Hasil panen sayuran"
                loading="lazy"
                class="h-64 w-full rounded-2xl object-cover"
            >
        </div>

    </div>
</section>


{{-- FARMER CTA --}}
<section class="container-main py-20">
    <div class="relative overflow-hidden rounded-[2rem] bg-brand px-7 py-12 md:px-14 md:py-16">

        <div class="absolute -right-20 -top-20 h-72 w-72 rounded-full border-[40px] border-white/10"></div>

        <div class="absolute -bottom-32 right-40 h-64 w-64 rounded-full bg-sage/10 blur-3xl"></div>

        <div class="relative z-10 max-w-2xl">
            <p class="text-sm font-semibold text-sage">
                Untuk petani lokal
            </p>

            <h2 class="mt-3 text-3xl font-extrabold leading-tight text-white md:text-4xl">
                Perluas Pasar Hasil Panen Anda Bersama PanenHub.
            </h2>

            <p class="mt-4 max-w-xl text-sm leading-7 text-white/80">
                Tampilkan produk pertanian Anda secara online dan jangkau
                lebih banyak calon pembeli melalui satu platform.
            </p>

            <a
                href="{{ url('/register') }}"
                class="mt-8 inline-flex items-center justify-center rounded-xl bg-accent px-6 py-3 font-bold text-text transition hover:bg-[#D98935]"
            >
                Daftar sebagai Petani
                <span class="ml-2" aria-hidden="true">→</span>
            </a>
        </div>

    </div>
</section>

@endsection
