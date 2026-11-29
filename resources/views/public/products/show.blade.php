
@extends('layouts.public')

@section('title', $product->name . ' — PanenHub')
@section('description', Str::limit($product->description ?? 'Produk pertanian segar dari petani lokal.', 155))

@section('content')

@php
    $price = (float) $product->price;

    $formattedPrice = floor($price) == $price
        ? number_format($price, 0, ',', '.')
        : number_format($price, 2, ',', '.');

    $images = $product->images->sortByDesc('is_primary')->values();

    $reviews = $product->reviews;

    $reviewCount = (int) $product->reviews_count;
    $averageRating = (float) ($product->reviews_avg_rating ?? 0);

    $ratingCounts = [];

    for ($i = 5; $i >= 1; $i--) {
        $ratingCounts[$i] = $product->reviews()
            ->where('rating', $i)
            ->count();
    }

    $totalRatingCount = array_sum($ratingCounts);

    $farmerName = $product->farmer?->farm_name
        ?? $product->farmer?->user?->name
        ?? 'Petani PanenHub';

    $farmerCity = $product->farmer?->city;
    $farmerProvince = $product->farmer?->province;
@endphp

<section class="bg-[#F8F9F5] pb-20">

    <div class="container-main pt-7 md:pt-10">

        {{-- BREADCRUMB --}}
        <nav class="mb-8 flex flex-wrap items-center gap-2 text-xs text-[#899389] sm:text-sm">
            <a href="{{ route('home') }}" class="transition hover:text-[#245C3A]">
                Beranda
            </a>

            <span>/</span>

            <a href="{{ route('marketplace') }}" class="transition hover:text-[#245C3A]">
                Marketplace
            </a>

            <span>/</span>

            <a href="{{ route('marketplace', ['category' => $product->category->slug]) }}"
                class="transition hover:text-[#245C3A]">
                {{ $product->category->name }}
            </a>

            <span>/</span>

            <span class="font-semibold text-[#29372D]">
                {{ $product->name }}
            </span>
        </nav>

        {{-- PRODUCT DETAIL --}}
        <div class="grid items-start gap-10 lg:grid-cols-[1.05fr_0.95fr] lg:gap-14">

            {{-- LEFT: PRODUCT GALLERY --}}
            <div class="min-w-0">

                <div class="relative overflow-hidden rounded-2xl bg-[#EDF1E9]">
                    @if ($images->isNotEmpty())
                        <img
                            id="main-product-image"
                            src="{{ asset('storage/' . $images->first()->image_path) }}"
                            alt="{{ $product->name }}"
                            class="h-[340px] w-full object-cover sm:h-[480px] lg:h-[520px]"
                        >

                        <div class="absolute left-4 top-4">
                         
                        </div>
                    @else
                        <div class="flex h-[340px] items-center justify-center text-sm text-[#899389] sm:h-[480px]">
                            Belum ada gambar produk
                        </div>
                    @endif
                </div>

                {{-- THUMBNAILS --}}
                @if ($images->count() > 1)
                    <div class="mt-4 flex gap-3 overflow-x-auto pb-2">
                        @foreach ($images as $index => $image)
                            <button
                                type="button"
                                onclick="changeProductImage(this)"
                                data-image="{{ asset('storage/' . $image->image_path) }}"
                                class="product-thumbnail h-[76px] w-[76px] shrink-0 overflow-hidden rounded-xl border-2 {{ $index === 0 ? 'border-[#245C3A]' : 'border-transparent' }} bg-white transition hover:border-[#245C3A]"
                                aria-label="Lihat foto {{ $index + 1 }}"
                            >
                                <img
                                    src="{{ asset('storage/' . $image->image_path) }}"
                                    alt="Foto {{ $product->name }}"
                                    class="h-full w-full object-cover"
                                >
                            </button>
                        @endforeach
                    </div>
                @endif

                {{-- DESKTOP PRODUCT INFO HIGHLIGHTS --}}
                <div class="mt-7 hidden grid-cols-3 gap-3 sm:grid">

                    <div class="rounded-xl border border-[#E8EDE5] bg-white p-4">
                        <p class="text-xs text-[#899389]">Stok tersedia</p>
                        <p class="mt-2 font-bold text-[#29372D]">
                            {{ number_format($product->stock, 0, ',', '.') }}
                            <span class="text-xs font-medium text-[#899389]">{{ $product->unit }}</span>
                        </p>
                    </div>

                    <div class="rounded-xl border border-[#E8EDE5] bg-white p-4">
                        <p class="text-xs text-[#899389]">Kategori</p>
                        <p class="mt-2 truncate font-bold text-[#29372D]">
                            {{ $product->category->name }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-[#E8EDE5] bg-white p-4">
                        <p class="text-xs text-[#899389]">Rating produk</p>
                        <p class="mt-2 font-bold text-[#29372D]">
                            {{ $reviewCount > 0 ? number_format($averageRating, 1) . ' / 5' : 'Belum ada' }}
                        </p>
                    </div>

                </div>
            </div>

            {{-- RIGHT: PRODUCT INFORMATION --}}
            <div class="min-w-0">

                {{-- CATEGORY --}}
                <a href="{{ route('marketplace', ['category' => $product->category->slug]) }}"
                    class="inline-flex rounded-full bg-[#E8F0E5] px-3 py-1.5 text-xs font-bold text-[#245C3A] transition hover:bg-[#DCE9D7]">
                    {{ $product->category->name }}
                </a>

                {{-- TITLE --}}
                <h1 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight text-[#29372D] sm:text-4xl">
                    {{ $product->name }}
                </h1>

                {{-- RATING SUMMARY --}}
                <div class="mt-4 flex flex-wrap items-center gap-2">
                    @if ($reviewCount > 0)
                        <div class="flex items-center gap-1.5">
                            <svg class="h-4 w-4 text-[#E5A044]" fill="currentColor" viewBox="0 0 20 20">
                                <path d="m10 1.5 2.6 5.27 5.82.85-4.21 4.1 1 5.8L10 14.78l-5.21 2.74 1-5.8-4.21-4.1 5.82-.85L10 1.5Z"/>
                            </svg>

                            <span class="text-sm font-bold text-[#29372D]">
                                {{ number_format($averageRating, 1) }}
                            </span>
                        </div>

                        <span class="text-sm text-[#899389]">·</span>

                        <a href="#reviews" class="text-sm font-medium text-[#43834D] hover:underline">
                            {{ $reviewCount }} ulasan
                        </a>
                    @else
                        <span class="text-sm text-[#899389]">Belum ada ulasan untuk produk ini</span>
                    @endif
                </div>

                {{-- PRICE --}}
                <div class="mt-8 border-y border-[#E5EAE1] py-6">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#899389]">
                        Harga produk
                    </p>

                    <div class="mt-2 flex flex-wrap items-baseline gap-2">
                        <span class="text-3xl font-extrabold tracking-tight text-[#245C3A] sm:text-4xl">
                            Rp{{ $formattedPrice }}
                        </span>

                        <span class="text-sm font-medium text-[#899389]">
                            / {{ $product->unit }}
                        </span>
                    </div>
                </div>

                {{-- STOCK --}}
                <div class="mt-6 flex items-center justify-between rounded-xl border border-[#E8EDE5] bg-white p-4">
                    <div>
                        <p class="text-xs text-[#899389]">Ketersediaan stok</p>
                        <p class="mt-1 font-bold text-[#29372D]">
                            {{ number_format($product->stock, 0, ',', '.') }} {{ $product->unit }}
                        </p>
                    </div>

                    <span class="rounded-full bg-[#E8F3E8] px-3 py-1.5 text-xs font-semibold text-[#367B43]">
                        Tersedia
                    </span>
                </div>

                {{-- FARMER --}}
                <div class="mt-6 rounded-xl border border-[#E8EDE5] bg-white p-5">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#899389]">
                        Produk dari petani
                    </p>

                    <div class="mt-4 flex items-center gap-4">

                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#E8F0E5] text-lg font-bold text-[#245C3A]">
                            {{ strtoupper(substr($farmerName, 0, 1)) }}
                        </div>

                        <div class="min-w-0 flex-1">
                            <h2 class="truncate font-bold text-[#29372D]">
                                {{ $farmerName }}
                            </h2>

                            <p class="mt-1 text-xs text-[#899389]">
                                {{ $farmerCity ?: 'Lokasi tidak tersedia' }}

                                @if ($farmerProvince)
                                    , {{ $farmerProvince }}
                                @endif
                            </p>
                        </div>

                        <div class="shrink-0">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#E8F3E8] px-2.5 py-1.5 text-[10px] font-bold text-[#367B43]">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#438F50]"></span>
                                Terverifikasi
                            </span>
                        </div>

                    </div>
                </div>

                {{-- DESCRIPTION --}}
                <div class="mt-8">
                    <h2 class="text-base font-bold text-[#29372D]">
                        Tentang produk
                    </h2>

                    <div class="mt-3 text-sm leading-7 text-[#727E72]">
                        @if ($product->description)
                            {!! nl2br(e($product->description)) !!}
                        @else
                            Belum ada deskripsi untuk produk ini.
                        @endif
                    </div>
                </div>

                {{-- PURCHASE ACTION --}}
                <div class="mt-8 rounded-2xl border border-[#E4EAE1] bg-white p-5 sm:p-6">

                    @guest
                        <a href="{{ route('login') }}"
                            class="flex w-full items-center justify-center rounded-xl bg-[#245C3A] px-5 py-3.5 text-sm font-bold text-white transition hover:bg-[#19482D]">
                            Masuk untuk membeli
                        </a>

                        <p class="mt-3 text-center text-xs text-[#899389]">
                            Belum punya akun?
                            <a href="{{ route('register') }}" class="font-semibold text-[#43834D] hover:underline">
                                Daftar sekarang
                            </a>
                        </p>
                    @else
                        @if (auth()->user()->role === 'buyer')

                            <form action="{{ route('buyer.cart.store') }}" method="POST">
                                @csrf

                                <input type="hidden" name="product_id" value="{{ $product->id }}">

                                <label for="quantity" class="mb-2 block text-sm font-semibold text-[#29372D]">
                                    Jumlah pembelian
                                </label>

                                <div class="flex items-center gap-3">
                                    <input
                                        id="quantity"
                                        type="number"
                                        name="quantity"
                                        min="1"
                                        max="{{ $product->stock }}"
                                        value="1"
                                        required
                                        class="w-28 rounded-xl border border-[#E1E8DE] px-4 py-3 text-sm font-semibold text-[#29372D] outline-none focus:border-[#43834D] focus:ring-2 focus:ring-[#43834D]/10"
                                    >

                                    <button type="submit"
                                        class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-[#245C3A] px-4 py-3.5 text-sm font-bold text-white transition hover:bg-[#19482D]">

                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3 3h2l2.2 11.2a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 2-1.6L22 7H6"/>
                                            <circle cx="10" cy="20" r="1"/>
                                            <circle cx="18" cy="20" r="1"/>
                                        </svg>

                                        Tambahkan ke keranjang
                                    </button>
                                </div>
                            </form>

                            @if ($errors->any())
                                <div class="mt-4 rounded-xl border border-red-100 bg-red-50 p-3 text-sm text-red-600">
                                    @foreach ($errors->all() as $error)
                                        <p>{{ $error }}</p>
                                    @endforeach
                                </div>
                            @endif

                        @else
                            <p class="text-center text-sm leading-6 text-[#899389]">
                                Kamu masuk sebagai {{ auth()->user()->role }}.
                                Hanya akun buyer yang dapat membeli produk.
                            </p>
                        @endif
                    @endguest

                </div>

            </div>
        </div>

        {{-- REVIEWS SECTION --}}
        <section id="reviews" class="mt-16 border-t border-[#E5EAE1] pt-12 md:mt-20 md:pt-16">

            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#43834D]">
                        CUSTOMER FEEDBACK
                    </p>

                    <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-[#29372D] sm:text-3xl">
                        Ulasan pembeli
                    </h2>

                    <p class="mt-2 text-sm text-[#899389]">
                        Pengalaman pembeli yang sudah menyelesaikan pesanan produk ini.
                    </p>
                </div>

                <span class="text-sm font-medium text-[#899389]">
                    {{ $reviewCount }} ulasan
                </span>
            </div>

            @if ($reviewCount > 0)

                <div class="mt-8 grid gap-6 lg:grid-cols-[300px_1fr]">

                    {{-- RATING OVERVIEW --}}
                    <div class="h-fit rounded-2xl border border-[#E8EDE5] bg-white p-6">

                        <div class="text-center">
                            <p class="text-5xl font-extrabold tracking-tight text-[#29372D]">
                                {{ number_format($averageRating, 1) }}
                            </p>

                            <div class="mt-3 flex justify-center gap-1">
                                @for ($i = 1; $i <= 5; $i++)
                                    <svg class="h-5 w-5 {{ $i <= round($averageRating) ? 'text-[#E5A044]' : 'text-[#E7EAE4]' }}"
                                        fill="currentColor" viewBox="0 0 20 20">
                                        <path d="m10 1.5 2.6 5.27 5.82.85-4.21 4.1 1 5.8L10 14.78l-5.21 2.74 1-5.8-4.21-4.1 5.82-.85L10 1.5Z"/>
                                    </svg>
                                @endfor
                            </div>

                            <p class="mt-2 text-xs text-[#899389]">
                                Berdasarkan {{ $reviewCount }} ulasan
                            </p>
                        </div>

                        <div class="mt-7 space-y-3">
                            @foreach ($ratingCounts as $rating => $count)
                                @php
                                    $percentage = $totalRatingCount > 0
                                        ? ($count / $totalRatingCount) * 100
                                        : 0;
                                @endphp

                                <div class="flex items-center gap-3">
                                    <span class="w-8 shrink-0 text-xs font-semibold text-[#59665A]">
                                        {{ $rating }} ★
                                    </span>

                                    <div class="h-2 flex-1 overflow-hidden rounded-full bg-[#EDF0E9]">
                                        <div
                                            class="h-full rounded-full bg-[#E5A044]"
                                            style="width: {{ $percentage }}%">
                                        </div>
                                    </div>

                                    <span class="w-7 text-right text-xs text-[#899389]">
                                        {{ $count }}
                                    </span>
                                </div>
                            @endforeach
                        </div>

                    </div>

                    {{-- REVIEW LIST --}}
                    <div class="space-y-4">

                        @forelse ($reviews as $review)
                            <article class="rounded-2xl border border-[#E8EDE5] bg-white p-5 sm:p-6">

                                <div class="flex items-start justify-between gap-4">

                                    <div class="flex min-w-0 items-center gap-3">

                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#E8F0E5] font-bold text-[#245C3A]">
                                            {{ strtoupper(substr($review->buyer?->name ?? 'P', 0, 1)) }}
                                        </div>

                                        <div class="min-w-0">
                                            <h3 class="truncate text-sm font-bold text-[#29372D]">
                                                {{ $review->buyer?->name ?? 'Pembeli PanenHub' }}
                                            </h3>

                                            <p class="mt-1 text-xs text-[#899389]">
                                                {{ $review->created_at?->translatedFormat('d F Y') }}
                                            </p>
                                        </div>

                                    </div>

                                    <div class="flex shrink-0 items-center gap-1 rounded-lg bg-[#FFF7E9] px-2.5 py-1.5">
                                        <svg class="h-3.5 w-3.5 text-[#E5A044]" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="m10 1.5 2.6 5.27 5.82.85-4.21 4.1 1 5.8L10 14.78l-5.21 2.74 1-5.8-4.21-4.1 5.82-.85L10 1.5Z"/>
                                        </svg>

                                        <span class="text-xs font-bold text-[#8E6428]">
                                            {{ $review->rating }}.0
                                        </span>
                                    </div>

                                </div>

                                @if ($review->comment)
                                    <p class="mt-5 whitespace-pre-line text-sm leading-7 text-[#69766A]">
                                        {{ $review->comment }}
                                    </p>
                                @else
                                    <p class="mt-5 text-sm italic text-[#A0A99F]">
                                        Pembeli memberikan rating tanpa komentar.
                                    </p>
                                @endif

                            </article>
                        @empty
                            <div class="rounded-2xl border border-[#E8EDE5] bg-white p-8 text-center">
                                Belum ada ulasan yang ditampilkan.
                            </div>
                        @endforelse

                    </div>
                </div>

            @else

                {{-- EMPTY REVIEWS --}}
                <div class="mt-8 rounded-2xl border border-dashed border-[#DCE5D8] bg-white px-6 py-16 text-center">

                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#EDF4E9]">
                        <svg class="h-7 w-7 text-[#43834D]" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 10h8M8 14h5m-8 6 3.5-3H18a3 3 0 0 0 3-3V6a3 3 0 0 0-3-3H6a3 3 0 0 0-3 3v11a3 3 0 0 0 2 2Z"/>
                        </svg>
                    </div>

                    <h3 class="mt-5 text-lg font-bold text-[#29372D]">
                        Belum ada ulasan
                    </h3>

                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-[#899389]">
                        Jadilah pembeli pertama yang memberikan ulasan setelah menyelesaikan pesanan produk ini.
                    </p>

                </div>

            @endif

        </section>

        {{-- BACK TO MARKETPLACE --}}
        <div class="mt-12 flex justify-center">
            <a href="{{ route('marketplace') }}"
                class="inline-flex items-center gap-2 rounded-xl border border-[#DDE5D9] bg-white px-5 py-3 text-sm font-semibold text-[#245C3A] transition hover:border-[#245C3A] hover:bg-[#F3F7F0]">

                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19 12H5m7 7-7-7 7-7"/>
                </svg>

                Kembali ke marketplace
            </a>
        </div>

    </div>
</section>

{{-- GALLERY SCRIPT --}}
<script>
    function changeProductImage(button) {
        const image = button.dataset.image;
        const mainImage = document.getElementById('main-product-image');

        if (!mainImage || !image) return;

        mainImage.src = image;

        document.querySelectorAll('.product-thumbnail').forEach((thumbnail) => {
            thumbnail.classList.remove('border-[#245C3A]');
            thumbnail.classList.add('border-transparent');
        });

        button.classList.remove('border-transparent');
        button.classList.add('border-[#245C3A]');
    }
</script>

@endsection
