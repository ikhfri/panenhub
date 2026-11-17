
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
@endphp

<section class="container-main py-8 md:py-12">

    {{-- BREADCRUMB --}}
    <div class="mb-8 flex flex-wrap items-center gap-2 text-sm text-muted">
        <a href="{{ route('home') }}" class="hover:text-brand">
            Beranda
        </a>

        <span>/</span>

        <a href="{{ route('marketplace') }}" class="hover:text-brand">
            Marketplace
        </a>

        <span>/</span>

        <span class="font-medium text-text">
            {{ $product->name }}
        </span>
    </div>


    {{-- PRODUCT DETAIL --}}
    <div class="grid gap-10 lg:grid-cols-2">

        {{-- IMAGE GALLERY --}}
        <div>
            <div class="overflow-hidden rounded-2xl bg-[#F3F5F1]">
                @if ($images->isNotEmpty())
                    <img
                        id="main-product-image"
                        src="{{ asset('storage/' . $images->first()->image_path) }}"
                        alt="{{ $product->name }}"
                        class="h-[320px] w-full object-cover sm:h-[450px]"
                    >
                @else
                    <div class="flex h-[320px] items-center justify-center text-muted sm:h-[450px]">
                        Belum ada gambar produk
                    </div>
                @endif
            </div>

            @if ($images->count() > 1)
                <div class="mt-4 flex gap-3 overflow-x-auto pb-2">
                    @foreach ($images as $image)
                        <button
                            type="button"
                            onclick="changeProductImage('{{ asset('storage/' . $image->image_path) }}', this)"
                            class="h-20 w-20 shrink-0 overflow-hidden rounded-xl border-2 border-transparent transition hover:border-brand"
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
        </div>


        {{-- PRODUCT INFORMATION --}}
        <div>

            <a href="{{ route('marketplace', ['category' => $product->category->slug]) }}"
                class="inline-flex rounded-full bg-sage/30 px-3 py-1.5 text-xs font-semibold text-brand">
                {{ $product->category->name }}
            </a>

            <h1 class="mt-4 text-2xl font-extrabold leading-tight text-text md:text-3xl">
                {{ $product->name }}
            </h1>
            {{-- PRODUCT RATING --}}
<div class="mt-3 flex flex-wrap items-center gap-2">
    @if ($product->reviews_count > 0)
        <span class="font-semibold text-[#E99A45]">
            ★ {{ number_format($product->reviews_avg_rating, 1) }}
        </span>

        <span class="text-sm text-muted">
            ({{ $product->reviews_count }} ulasan)
        </span>
    @else
        <span class="text-sm text-muted">
            Belum ada ulasan
        </span>
    @endif
</div>

            <div class="mt-5">
                <p class="text-3xl font-extrabold text-brand">
                    Rp{{ $formattedPrice }}

                    <span class="text-base font-medium text-muted">
                        / {{ $product->unit }}
                    </span>
                </p>
            </div>

            <div class="mt-6 grid grid-cols-2 gap-3">

                <div class="rounded-xl bg-white p-4 border border-border">
                    <p class="text-xs text-muted">Stok tersedia</p>
                    <p class="mt-1 font-bold text-text">
                        {{ $product->stock }} {{ $product->unit }}
                    </p>
                </div>

                <div class="rounded-xl bg-white p-4 border border-border">
                    <p class="text-xs text-muted">Status produk</p>
                    <p class="mt-1 font-bold text-brand">
                        Tersedia
                    </p>
                </div>

            </div>


            {{-- FARMER INFORMATION --}}
            <div class="mt-8 rounded-2xl border border-border bg-white p-5">

                <p class="text-xs font-semibold uppercase tracking-wide text-muted">
                    Dijual oleh
                </p>

                <div class="mt-3 flex items-start justify-between gap-4">

                    <div>
                        <h2 class="font-bold text-text">
                            {{ $product->farmer->farm_name }}
                        </h2>

                        <p class="mt-1 text-sm text-muted">
                            {{ $product->farmer->city ?? 'Lokasi tidak tersedia' }}

                            @if ($product->farmer->province)
                                , {{ $product->farmer->province }}
                            @endif
                        </p>

                        <span class="mt-3 inline-flex items-center gap-1.5 text-xs font-medium text-green-700">
                            <span class="h-2 w-2 rounded-full bg-green-600"></span>
                            Petani terverifikasi
                        </span>
                    </div>

                </div>

            </div>


            {{-- DESCRIPTION --}}
            <div class="mt-8">
                <h2 class="text-lg font-bold text-text">
                    Deskripsi Produk
                </h2>

                <div class="mt-3 text-sm leading-7 text-muted">
                    @if ($product->description)
                        {!! nl2br(e($product->description)) !!}
                    @else
                        Belum ada deskripsi untuk produk ini.
                    @endif
                </div>
            </div>


          
{{-- ACTION --}}
<div class="mt-8 border-t border-border pt-6">

    @guest
        <a href="{{ route('login') }}"
            class="btn-primary flex w-full justify-center">
            Masuk untuk Membeli
        </a>

        <p class="mt-3 text-center text-xs text-muted">
            Belum memiliki akun?
            <a href="{{ route('register') }}"
                class="font-semibold text-brand hover:underline">
                Daftar sekarang
            </a>
        </p>
    @else
        @if (auth()->user()->role === 'buyer')

            <form action="{{ route('buyer.cart.store') }}" method="POST">
                @csrf

                <input type="hidden" name="product_id" value="{{ $product->id }}">

                <label class="mb-2 block text-sm font-semibold text-text">
                    Jumlah pembelian
                </label>

                <input
                    type="number"
                    name="quantity"
                    min="1"
                    max="{{ $product->stock }}"
                    value="1"
                    required
                    class="input-field mb-4"
                >

                <button type="submit" class="btn-primary w-full">
                    Tambahkan ke Keranjang
                </button>
            </form>

            @if ($errors->any())
                <div class="mt-3 rounded-xl bg-red-50 p-3 text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

        @else
            <p class="text-sm text-muted">
                Kamu sedang masuk sebagai {{ auth()->user()->role }}.
                Hanya akun buyer yang dapat membeli produk.
            </p>
        @endif
    @endguest

</div>


</section>

<script>
    function changeProductImage(src, button) {
        document.getElementById('main-product-image').src = src;

        document.querySelectorAll('[onclick^="changeProductImage"]')
            .forEach((item) => {
                item.classList.remove('border-brand');
                item.classList.add('border-transparent');
            });

        button.classList.remove('border-transparent');
        button.classList.add('border-brand');
    }
</script>

@endsection
