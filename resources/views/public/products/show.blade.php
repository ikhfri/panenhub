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
    $totalRatingCount = array_sum($ratingCounts);

    $farmerName = $product->farmer?->farm_name
        ?? $product->farmer?->user?->name
        ?? 'Petani PanenHub';

    $farmerLocation = collect([$product->farmer?->city, $product->farmer?->province])->filter()->implode(', ');

    $isLowStock = $product->stock <= 10;

    $roleLabels = ['farmer' => 'petani', 'admin' => 'admin'];
@endphp

<section class="bg-[#F8F9F5] pb-16 sm:pb-20">
    <div class="container-main pt-6 md:pt-8">

        {{-- BREADCRUMB --}}
        <nav aria-label="Breadcrumb" class="mb-6 flex min-w-0 items-center gap-2 text-xs text-[#6F7A70] sm:text-sm">
            <a href="{{ route('marketplace') }}" class="shrink-0 transition hover:text-brand">Marketplace</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('marketplace', ['category' => $product->category->slug]) }}" class="shrink-0 transition hover:text-brand">
                {{ $product->category->name }}
            </a>
            <span aria-hidden="true">/</span>
            <span class="truncate font-semibold text-[#29372D]" aria-current="page">{{ $product->name }}</span>
        </nav>

        <div class="grid items-start gap-8 lg:grid-cols-[minmax(0,1.1fr)_minmax(0,1fr)] lg:gap-12">

            {{-- GALLERY --}}
            <div class="min-w-0">
                <div class="overflow-hidden rounded-2xl bg-[#EDF1E9]">
                    @if ($images->isNotEmpty())
                        <img
                            id="main-product-image"
                            src="{{ $images->first()->url }}"
                            alt="{{ $product->name }}"
                            fetchpriority="high"
                            class="aspect-square w-full object-cover sm:aspect-4/3 lg:aspect-square"
                        >
                    @else
                        <div class="flex aspect-square flex-col items-center justify-center gap-2 text-[#89958A] sm:aspect-4/3 lg:aspect-square">
                            <svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.3" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="2"/>
                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 15-5-5L5 21"/>
                            </svg>
                            <span class="text-sm">Petani belum menambahkan foto</span>
                        </div>
                    @endif
                </div>

                @if ($images->count() > 1)
                    <div class="mt-3 flex gap-3 overflow-x-auto pb-1" role="group" aria-label="Foto produk">
                        @foreach ($images as $index => $image)
                            <button
                                type="button"
                                data-image="{{ $image->url }}"
                                aria-label="Lihat foto {{ $index + 1 }} dari {{ $images->count() }}"
                                aria-pressed="{{ $index === 0 ? 'true' : 'false' }}"
                                class="product-thumbnail h-18 w-18 shrink-0 overflow-hidden rounded-xl border-2 bg-white transition hover:border-brand/60 aria-pressed:border-brand border-transparent"
                            >
                                <img src="{{ $image->url }}" alt="" loading="lazy" class="h-full w-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- INFO + PURCHASE --}}
            <div class="min-w-0 lg:sticky lg:top-24">

                <h1 class="text-2xl font-extrabold leading-tight tracking-tight text-[#29372D] sm:text-3xl">
                    {{ $product->name }}
                </h1>

                <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm">
                    @if ($reviewCount > 0)
                        <a href="#reviews" class="inline-flex items-center gap-1.5 hover:underline">
                            <svg class="h-4 w-4 text-[#E5A044]" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path d="m10 1.5 2.6 5.27 5.82.85-4.21 4.1 1 5.8L10 14.78l-5.21 2.74 1-5.8-4.21-4.1 5.82-.85L10 1.5Z"/>
                            </svg>
                            <span class="font-bold text-[#29372D]">{{ number_format($averageRating, 1) }}</span>
                            <span class="text-[#6F7A70]">({{ $reviewCount }} ulasan)</span>
                        </a>
                    @else
                        <span class="text-[#6F7A70]">Belum ada ulasan</span>
                    @endif

                    <span class="text-[#C5CCC4]" aria-hidden="true">•</span>

                    <a href="{{ route('marketplace', ['category' => $product->category->slug]) }}" class="font-semibold text-[#43834D] hover:underline">
                        {{ $product->category->name }}
                    </a>
                </div>

                <p class="mt-5 flex flex-wrap items-baseline gap-1.5">
                    <span class="text-3xl font-extrabold tracking-tight text-brand sm:text-4xl">Rp{{ $formattedPrice }}</span>
                    <span class="text-sm font-medium text-[#6F7A70]">/ {{ $product->unit }}</span>
                </p>

                {{-- PURCHASE --}}
                <div class="mt-6 rounded-2xl border border-[#E4EAE1] bg-white p-5">

                    <div class="flex items-center justify-between gap-3 text-sm">
                        <span class="text-[#6F7A70]">Stok tersedia</span>
                        <span @class([
                            'font-semibold',
                            'text-[#B86A1D]' => $isLowStock,
                            'text-[#29372D]' => ! $isLowStock,
                        ])>
                            {{ $isLowStock ? 'Sisa ' : '' }}{{ number_format($product->stock, 0, ',', '.') }} {{ $product->unit }}
                        </span>
                    </div>

                    <div class="mt-4 border-t border-[#EDF0E9] pt-4">
                        @guest
                            <a href="{{ route('login') }}" class="btn-primary w-full py-3.5">
                                Masuk untuk membeli
                            </a>
                            <p class="mt-3 text-center text-xs text-[#6F7A70]">
                                Belum punya akun?
                                <a href="{{ route('register') }}" class="font-semibold text-[#43834D] hover:underline">Daftar sebagai pembeli</a>
                            </p>
                        @else
                            @if (auth()->user()->role === 'buyer')
                                <form action="{{ route('buyer.cart.store') }}" method="POST" id="add-to-cart-form"
                                    data-price="{{ $price }}" data-stock="{{ $product->stock }}">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                                    <div class="flex items-center justify-between gap-4">
                                        <label for="quantity" class="text-sm font-semibold text-[#29372D]">
                                            Jumlah ({{ $product->unit }})
                                        </label>

                                        <div class="flex items-center rounded-xl border border-[#E1E8DE]">
                                            <button type="button" data-quantity-step="-1" aria-label="Kurangi jumlah"
                                                class="h-11 w-11 text-lg font-semibold text-[#48564A] transition hover:text-brand disabled:cursor-not-allowed disabled:text-[#C5CCC4]">&minus;</button>
                                            <input
                                                id="quantity"
                                                type="number"
                                                name="quantity"
                                                inputmode="numeric"
                                                min="1"
                                                max="{{ $product->stock }}"
                                                value="{{ old('quantity', 1) }}"
                                                required
                                                class="h-11 w-14 border-x border-[#E1E8DE] text-center text-sm font-semibold text-[#29372D] outline-none [appearance:textfield] focus:bg-[#F7F8F3] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none"
                                            >
                                            <button type="button" data-quantity-step="1" aria-label="Tambah jumlah"
                                                class="h-11 w-11 text-lg font-semibold text-[#48564A] transition hover:text-brand disabled:cursor-not-allowed disabled:text-[#C5CCC4]">+</button>
                                        </div>
                                    </div>

                                    @error('quantity')
                                        <p class="mt-2 text-sm text-red-600" role="alert">{{ $message }}</p>
                                    @enderror
                                    @error('product_id')
                                        <p class="mt-2 text-sm text-red-600" role="alert">{{ $message }}</p>
                                    @enderror

                                    <div class="mt-4 flex items-center justify-between text-sm">
                                        <span class="text-[#6F7A70]">Subtotal</span>
                                        <span id="subtotal" class="text-lg font-extrabold text-[#29372D]" aria-live="polite">
                                            Rp{{ $formattedPrice }}
                                        </span>
                                    </div>

                                    <button type="submit" class="btn-primary mt-4 w-full py-3.5 disabled:cursor-wait disabled:opacity-70">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l2.2 11.2a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 2-1.6L22 7H6"/>
                                            <circle cx="10" cy="20" r="1"/>
                                            <circle cx="18" cy="20" r="1"/>
                                        </svg>
                                        <span>Tambah ke keranjang</span>
                                    </button>
                                </form>
                            @else
                                <p class="rounded-xl bg-[#F7F8F3] px-4 py-3 text-sm leading-6 text-[#5F6B60]">
                                    Kamu masuk sebagai {{ $roleLabels[auth()->user()->role] ?? auth()->user()->role }}.
                                    Pembelian hanya bisa dilakukan dari akun pembeli.
                                </p>
                            @endif
                        @endguest
                    </div>
                </div>

                {{-- SELLER --}}
                <div class="mt-4 flex items-center gap-4 rounded-2xl border border-[#E4EAE1] bg-white p-4">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#E8F0E5] font-bold text-brand" aria-hidden="true">
                        {{ strtoupper(mb_substr($farmerName, 0, 1)) }}
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="flex items-center gap-1.5">
                            <span class="truncate font-bold text-[#29372D]">{{ $farmerName }}</span>
                            <svg class="h-4 w-4 shrink-0 text-[#438F50]" viewBox="0 0 20 20" fill="currentColor" aria-label="Petani terverifikasi" role="img">
                                <path fill-rule="evenodd" d="M10 1.5 3.5 4v5c0 4.2 2.8 7.7 6.5 9 3.7-1.3 6.5-4.8 6.5-9V4L10 1.5Zm3.2 6.3a.75.75 0 0 0-1.1-1L9 10.1 7.9 8.9a.75.75 0 1 0-1.1 1l1.6 1.8a.75.75 0 0 0 1.1 0l3.7-3.9Z" clip-rule="evenodd"/>
                            </svg>
                        </p>
                        <p class="mt-0.5 truncate text-xs text-[#6F7A70]">
                            {{ $farmerLocation !== '' ? $farmerLocation : 'Lokasi belum diisi' }} · Petani terverifikasi
                        </p>
                    </div>
                </div>

                {{-- DESCRIPTION --}}
                <div class="mt-8">
                    <h2 class="text-base font-bold text-[#29372D]">Tentang produk</h2>
                    @if ($product->description)
                        <p class="mt-2 text-sm leading-7 text-[#5F6B60]">{!! nl2br(e($product->description)) !!}</p>
                    @else
                        <p class="mt-2 text-sm text-[#879087]">Petani belum menambahkan deskripsi.</p>
                    @endif
                </div>

            </div>
        </div>

        {{-- REVIEWS --}}
        <section id="reviews" class="mt-14 scroll-mt-24 border-t border-[#E5EAE1] pt-10 md:mt-16 md:pt-12">

            <div class="flex items-baseline justify-between gap-4">
                <h2 class="text-xl font-extrabold tracking-tight text-[#29372D] sm:text-2xl">Ulasan pembeli</h2>
                @if ($reviewCount > count($reviews))
                    <span class="text-sm text-[#6F7A70]">{{ count($reviews) }} terbaru dari {{ $reviewCount }}</span>
                @endif
            </div>
            <p class="mt-1 text-sm text-[#6F7A70]">Hanya pembeli yang menyelesaikan pesanan yang bisa memberi ulasan.</p>

            @if ($reviewCount > 0)
                <div class="mt-6 grid gap-6 lg:grid-cols-[280px_minmax(0,1fr)]">

                    <div class="h-fit rounded-2xl border border-[#E8EDE5] bg-white p-6">
                        <div class="flex items-center gap-4 lg:flex-col lg:text-center">
                            <p class="text-5xl font-extrabold tracking-tight text-[#29372D]">{{ number_format($averageRating, 1) }}</p>
                            <div>
                                <div class="flex gap-0.5 lg:justify-center" role="img" aria-label="Rating {{ number_format($averageRating, 1) }} dari 5">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <svg class="h-5 w-5 {{ $i <= round($averageRating) ? 'text-[#E5A044]' : 'text-[#E7EAE4]' }}" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                            <path d="m10 1.5 2.6 5.27 5.82.85-4.21 4.1 1 5.8L10 14.78l-5.21 2.74 1-5.8-4.21-4.1 5.82-.85L10 1.5Z"/>
                                        </svg>
                                    @endfor
                                </div>
                                <p class="mt-1 text-xs text-[#6F7A70]">{{ $reviewCount }} ulasan</p>
                            </div>
                        </div>

                        <dl class="mt-6 space-y-2.5">
                            @foreach ($ratingCounts as $rating => $count)
                                <div class="flex items-center gap-3">
                                    <dt class="w-8 shrink-0 text-xs font-semibold text-[#59665A]">{{ $rating }} ★</dt>
                                    <dd class="h-2 flex-1 overflow-hidden rounded-full bg-[#EDF0E9]">
                                        <div class="h-full rounded-full bg-[#E5A044]" style="width: {{ $totalRatingCount > 0 ? ($count / $totalRatingCount) * 100 : 0 }}%"></div>
                                    </dd>
                                    <dd class="w-6 text-right text-xs text-[#6F7A70]">{{ $count }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>

                    <div class="divide-y divide-[#EDF0E9] rounded-2xl border border-[#E8EDE5] bg-white px-5 sm:px-6">
                        @foreach ($reviews as $review)
                            <article class="py-5">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="min-w-0">
                                        <h3 class="truncate text-sm font-bold text-[#29372D]">{{ $review->buyer?->name ?? 'Pembeli PanenHub' }}</h3>
                                        <p class="mt-0.5 text-xs text-[#6F7A70]">{{ $review->created_at?->translatedFormat('d F Y') }}</p>
                                    </div>
                                    <div class="flex shrink-0 gap-0.5" role="img" aria-label="Rating {{ $review->rating }} dari 5">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <svg class="h-3.5 w-3.5 {{ $i <= $review->rating ? 'text-[#E5A044]' : 'text-[#E7EAE4]' }}" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                                <path d="m10 1.5 2.6 5.27 5.82.85-4.21 4.1 1 5.8L10 14.78l-5.21 2.74 1-5.8-4.21-4.1 5.82-.85L10 1.5Z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                </div>

                                @if ($review->comment)
                                    <p class="mt-3 whitespace-pre-line text-sm leading-7 text-[#5F6B60]">{{ $review->comment }}</p>
                                @else
                                    <p class="mt-3 text-sm italic text-[#879087]">Memberi rating tanpa komentar.</p>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="mt-6 rounded-2xl border border-dashed border-[#DCE5D8] bg-white px-6 py-10 text-center">
                    <h3 class="font-bold text-[#29372D]">Belum ada ulasan</h3>
                    <p class="mx-auto mt-1 max-w-md text-sm leading-6 text-[#6F7A70]">
                        Ulasan akan muncul setelah pembeli menyelesaikan pesanan produk ini.
                    </p>
                </div>
            @endif
        </section>

    </div>
</section>

<script>
    (() => {
        const mainImage = document.getElementById('main-product-image');

        document.querySelectorAll('.product-thumbnail').forEach((button, _, thumbnails) => {
            button.addEventListener('click', () => {
                if (! mainImage) {
                    return;
                }

                mainImage.src = button.dataset.image;
                thumbnails.forEach((thumbnail) => thumbnail.setAttribute('aria-pressed', String(thumbnail === button)));
            });
        });

        const form = document.getElementById('add-to-cart-form');

        if (! form) {
            return;
        }

        const input = form.querySelector('#quantity');
        const subtotal = document.getElementById('subtotal');
        const decrease = form.querySelector('[data-quantity-step="-1"]');
        const increase = form.querySelector('[data-quantity-step="1"]');
        const price = Number(form.dataset.price);
        const stock = Number(form.dataset.stock);
        const rupiah = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 });

        function clampQuantity(value) {
            const quantity = Math.floor(Number(value)) || 1;

            return Math.min(Math.max(quantity, 1), stock);
        }

        function render() {
            const quantity = clampQuantity(input.value);

            decrease.disabled = quantity <= 1;
            increase.disabled = quantity >= stock;
            subtotal.textContent = 'Rp' + rupiah.format(price * quantity);
        }

        form.querySelectorAll('[data-quantity-step]').forEach((button) => {
            button.addEventListener('click', () => {
                input.value = clampQuantity(Number(input.value) + Number(button.dataset.quantityStep));
                render();
            });
        });

        input.addEventListener('input', render);
        input.addEventListener('change', () => {
            input.value = clampQuantity(input.value);
            render();
        });

        form.addEventListener('submit', () => {
            form.querySelector('button[type="submit"]').disabled = true;
        });

        render();
    })();
</script>

@endsection
