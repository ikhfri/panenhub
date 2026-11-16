
@extends('layouts.public')

@section('title', 'Kontak — PanenHub')
@section('description', 'Hubungi tim PanenHub untuk pertanyaan, bantuan, atau informasi lebih lanjut.')

@section('content')

{{-- PAGE HEADER --}}
<section class="border-b border-border bg-white">
    <div class="container-main py-14 md:py-16">
        <p class="text-sm font-semibold text-brand">Hubungi Kami</p>

        <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-text md:text-5xl">
            Ada yang ingin ditanyakan?
        </h1>

        <p class="mt-4 max-w-2xl text-sm leading-7 text-muted md:text-base">
            Kami terbuka untuk pertanyaan, saran, maupun masukan.
            Sampaikan pesan Anda melalui halaman ini.
        </p>
    </div>
</section>

{{-- CONTACT CONTENT --}}
<section class="container-main py-14 md:py-20">
    <div class="grid gap-12 lg:grid-cols-[0.8fr_1.2fr] lg:gap-20">

        {{-- CONTACT INFORMATION --}}
        <div>
            <p class="text-sm font-semibold text-brand">Informasi Kontak</p>

            <h2 class="mt-2 text-2xl font-bold text-text">
                Mari terhubung dengan PanenHub.
            </h2>

            <p class="mt-4 text-sm leading-7 text-muted">
                Punya pertanyaan seputar penggunaan platform, pendaftaran
                petani, atau ingin memberikan masukan? Kami siap mendengarkan.
            </p>

            <div class="mt-9 space-y-7">

                <div class="flex gap-4">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-sage/30 text-brand">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 8l9 6 9-6M5 5h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="font-bold text-text">Email</h3>
                        <p class="mt-1 text-sm text-muted">
                            Informasi email resmi akan tersedia di sini.
                        </p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-sage/30 text-brand">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M22 16.92v3a2 2 0 0 1-2.18 2A19.8 19.8 0 0 1 3.09 5.18 2 2 0 0 1 5.08 3h3a2 2 0 0 1 2 1.72c.12.96.35 1.9.69 2.8a2 2 0 0 1-.45 2.11L9.05 10.9a16 16 0 0 0 4.05 4.05l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.84.57 2.8.69A2 2 0 0 1 22 16.92Z"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="font-bold text-text">Telepon / WhatsApp</h3>
                        <p class="mt-1 text-sm text-muted">
                            Kanal komunikasi resmi akan tersedia di sini.
                        </p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-sage/30 text-brand">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 21s8-5.5 8-12a8 8 0 1 0-16 0c0 6.5 8 12 8 12Z"/>
                            <circle cx="12" cy="9" r="2.5"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="font-bold text-text">Lokasi</h3>
                        <p class="mt-1 text-sm text-muted">
                            Informasi lokasi operasional akan tersedia di sini.
                        </p>
                    </div>
                </div>

            </div>

            <div class="mt-10 rounded-2xl bg-[#F8F6EF] p-5">
                <h3 class="font-bold text-text">Butuh bantuan transaksi?</h3>
                <p class="mt-2 text-sm leading-6 text-muted">
                    Untuk pembayaran, stok, atau pengiriman pesanan,
                    pembeli dapat menghubungi petani secara langsung
                    melalui informasi kontak yang tersedia setelah
                    pesanan diterima petani.
                </p>
            </div>
        </div>

        {{-- CONTACT FORM --}}
        <div class="rounded-2xl border border-border bg-white p-6 md:p-8">
            <h2 class="text-xl font-bold text-text">
                Kirim Pesan
            </h2>

            <p class="mt-2 text-sm text-muted">
                Isi formulir berikut untuk menyampaikan pertanyaan atau masukan.
            </p>

            {{-- UI form; sambungkan ke backend contact handler sebelum digunakan --}}
            <form action="#" method="POST" class="mt-7 space-y-5">
                @csrf

                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-text">
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Masukkan nama Anda"
                        class="input-field"
                        required
                    >
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-text">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="nama@email.com"
                        class="input-field"
                        required
                    >
                </div>

                <div>
                    <label for="subject" class="mb-2 block text-sm font-semibold text-text">
                        Subjek
                    </label>

                    <select
                        id="subject"
                        name="subject"
                        class="input-field"
                        required
                    >
                        <option value="" disabled selected>
                            Pilih topik pesan
                        </option>
                        <option value="Informasi Umum">Informasi Umum</option>
                        <option value="Bantuan Akun">Bantuan Akun</option>
                        <option value="Pendaftaran Petani">Pendaftaran Petani</option>
                        <option value="Saran dan Masukan">Saran dan Masukan</option>
                        <option value="Laporan">Laporan</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <div>
                    <label for="message" class="mb-2 block text-sm font-semibold text-text">
                        Pesan
                    </label>

                    <textarea
                        id="message"
                        name="message"
                        rows="5"
                        placeholder="Tuliskan pesan Anda..."
                        class="input-field resize-y"
                        required
                    ></textarea>
                </div>

                <button
                    type="submit"
                    class="btn-primary w-full"
                >
                    Kirim Pesan
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M22 2 11 13M22 2l-7 20-4-9-9-4 20-7Z"/>
                    </svg>
                </button>
            </form>
        </div>

    </div>
</section>

@endsection
