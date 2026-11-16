
@extends('layouts.public')

@section('title', 'Tentang Kami — PanenHub')
@section('description', 'Kenali PanenHub, platform yang menghubungkan petani lokal dengan pembeli.')

@section('content')

{{-- HERO --}}
<section class="border-b border-border bg-white">
    <div class="container-main py-16 text-center md:py-20">
        <p class="text-sm font-semibold text-brand">Tentang PanenHub</p>

        <h1 class="mx-auto mt-3 max-w-3xl text-3xl font-extrabold leading-tight tracking-tight text-text md:text-5xl">
            Menghubungkan Petani Lokal dengan Peluang yang Lebih Luas.
        </h1>

        <p class="mx-auto mt-5 max-w-2xl text-sm leading-7 text-muted md:text-base">
            Kami hadir untuk memudahkan petani memasarkan hasil panen
            dan membantu pembeli menemukan produk pertanian langsung
            dari sumbernya.
        </p>
    </div>
</section>

{{-- ABOUT INTRO --}}
<section class="container-main py-16 md:py-20">
    <div class="grid items-center gap-10 md:grid-cols-2 md:gap-16">

        <div>
            <p class="text-sm font-semibold text-brand">Siapa kami?</p>

            <h2 class="section-heading mt-2">
                Membuka akses pasar bagi hasil pertanian lokal.
            </h2>

            <div class="mt-5 space-y-4 text-sm leading-8 text-muted">
                <p>
                    PanenHub merupakan platform marketplace yang mempertemukan
                    petani lokal dengan pembeli dalam satu tempat. Melalui
                    platform ini, petani dapat menampilkan produk, mengelola
                    penawaran, dan menerima pesanan secara online.
                </p>

                <p>
                    Pembeli juga dapat menjelajahi berbagai hasil pertanian,
                    membandingkan produk, dan bertransaksi langsung dengan
                    petani tanpa harus melalui rantai perantara yang panjang.
                </p>

                <p>
                    PanenHub berperan sebagai penghubung antara petani dan
                    pembeli. Proses pembayaran serta pengaturan pengiriman
                    atau pengambilan dilakukan langsung oleh kedua pihak.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <img
                src="https://images.unsplash.com/photo-1592982537447-7440770cbfc9?w=700&q=85"
                alt="Petani merawat tanaman"
                loading="lazy"
                class="mt-10 h-56 w-full rounded-2xl object-cover sm:h-72"
            >

            <img
                src="https://images.unsplash.com/photo-1595855759920-86582396756a?w=700&q=85"
                alt="Hasil panen pertanian"
                loading="lazy"
                class="h-56 w-full rounded-2xl object-cover sm:h-72"
            >
        </div>

    </div>
</section>

{{-- VISION AND MISSION --}}
<section class="border-y border-border bg-white py-16 md:py-20">
    <div class="container-main">
        <div class="grid gap-12 md:grid-cols-2 md:gap-16">

            <div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-sage/30 text-brand">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </div>

                <h2 class="mt-5 text-2xl font-bold text-text">Visi Kami</h2>

                <p class="mt-3 text-sm leading-8 text-muted">
                    Menjadi platform yang mempermudah akses pasar hasil
                    pertanian lokal serta mendukung hubungan perdagangan
                    yang lebih terbuka antara petani dan pembeli.
                </p>
            </div>

            <div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-sage/30 text-brand">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 3v18m-7-7c0-5 3-9 7-9s7 4 7 9M5 14c2 0 4 1 7 4m7-4c-2 0-4 1-7 4"/>
                    </svg>
                </div>

                <h2 class="mt-5 text-2xl font-bold text-text">Misi Kami</h2>

                <ul class="mt-3 space-y-3 text-sm leading-7 text-muted">
                    <li class="flex gap-3">
                        <span class="font-bold text-brand">01.</span>
                        Membantu petani memasarkan hasil panen secara online.
                    </li>
                    <li class="flex gap-3">
                        <span class="font-bold text-brand">02.</span>
                        Memudahkan pembeli menemukan produk pertanian lokal.
                    </li>
                    <li class="flex gap-3">
                        <span class="font-bold text-brand">03.</span>
                        Menyediakan ruang transaksi yang lebih transparan.
                    </li>
                    <li class="flex gap-3">
                        <span class="font-bold text-brand">04.</span>
                        Mendukung pertumbuhan ekosistem pertanian lokal.
                    </li>
                </ul>
            </div>

        </div>
    </div>
</section>

{{-- VALUES --}}
<section class="container-main py-16 md:py-20">
    <div class="max-w-2xl">
        <p class="text-sm font-semibold text-brand">Nilai kami</p>
        <h2 class="section-heading mt-2">Prinsip yang kami bawa.</h2>
        <p class="mt-3 text-sm leading-7 text-muted">
            Kami ingin membangun pengalaman marketplace yang sederhana,
            terbuka, dan bermanfaat bagi kedua pihak.
        </p>
    </div>

    <div class="mt-10 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">

        <div>
            <h3 class="text-lg font-bold text-text">Mengutamakan Petani</h3>
            <p class="mt-2 text-sm leading-7 text-muted">
                Memberikan kesempatan kepada petani untuk menampilkan
                dan menawarkan hasil panen mereka secara langsung.
            </p>
        </div>

        <div>
            <h3 class="text-lg font-bold text-text">Transparansi</h3>
            <p class="mt-2 text-sm leading-7 text-muted">
                Informasi produk, harga, stok, dan asal produk ditampilkan
                agar pembeli dapat mengambil keputusan dengan jelas.
            </p>
        </div>

        <div>
            <h3 class="text-lg font-bold text-text">Kemudahan Akses</h3>
            <p class="mt-2 text-sm leading-7 text-muted">
                Membuat proses menemukan produk pertanian dan terhubung
                dengan petani menjadi lebih mudah.
            </p>
        </div>

    </div>
</section>

{{-- CTA --}}
<section class="container-main pb-16 md:pb-20">
    <div class="rounded-2xl bg-brand px-7 py-12 text-center md:px-14 md:py-14">
        <h2 class="text-2xl font-extrabold text-white md:text-3xl">
            Mari Tumbuh Bersama PanenHub.
        </h2>

        <p class="mx-auto mt-3 max-w-xl text-sm leading-7 text-white/80">
            Temukan hasil pertanian lokal atau mulai tawarkan produk
            panen Anda kepada lebih banyak pembeli.
        </p>

        <div class="mt-7 flex flex-col justify-center gap-3 sm:flex-row">
            <a href="{{ url('/marketplace') }}"
                class="inline-flex items-center justify-center rounded-xl bg-white px-6 py-3 text-sm font-bold text-brand transition hover:bg-[#F8F6EF]">
                Jelajahi Produk
            </a>

            <a href="{{ url('/register') }}"
                class="inline-flex items-center justify-center rounded-xl border border-white/40 px-6 py-3 text-sm font-bold text-white transition hover:bg-white/10">
                Bergabung sebagai Petani
            </a>
        </div>
    </div>
</section>

@endsection
