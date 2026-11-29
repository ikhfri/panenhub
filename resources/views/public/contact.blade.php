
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

                {{-- EMAIL --}}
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

                {{-- PHONE --}}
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

                {{-- LOCATION --}}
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

            {{-- INFORMATION BOX --}}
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

            {{-- SUCCESS MESSAGE --}}
            @if (session('success'))
                <div class="mt-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- VALIDATION ERRORS --}}
            @if ($errors->any())
                <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="font-semibold">Pesan belum dapat dikirim.</p>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            
<form action="{{ route('contact.store') }}" method="POST" class="mt-7 space-y-5">
    @csrf

    @guest
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
            Silakan login terlebih dahulu untuk mengirim laporan pengaduan.
            <a href="{{ route('login') }}" class="font-bold underline">
                Login sekarang
            </a>
        </div>
    @endguest

    @auth
        <div class="rounded-xl bg-[#F8F6EF] p-4">
            <p class="text-sm font-semibold text-text">
                {{ auth()->user()->name }}
            </p>
            <p class="mt-1 text-sm text-muted">
                {{ auth()->user()->email }}
            </p>
        </div>
    @endauth

    <div>
        <label for="name" class="mb-2 block text-sm font-semibold text-text">
            Nama Lengkap
        </label>

        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', auth()->user()?->name) }}"
            placeholder="Masukkan nama Anda"
            class="input-field"
            maxlength="100"
            required
        >
        @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="email" class="mb-2 block text-sm font-semibold text-text">
            Email
        </label>

        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email', auth()->user()?->email) }}"
            placeholder="nama@email.com"
            class="input-field"
            maxlength="150"
            required
        >
        @error('email')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="subject" class="mb-2 block text-sm font-semibold text-text">
            Subjek Pengaduan
        </label>

        <select
            id="subject"
            name="subject"
            class="input-field"
            required
        >
            <option value="" disabled {{ old('subject') ? '' : 'selected' }}>
                Pilih topik pengaduan
            </option>

            @foreach ([
                'Informasi Umum',
                'Bantuan Akun',
                'Pendaftaran Petani',
                'Saran dan Masukan',
                'Laporan',
                'Lainnya'
            ] as $subject)
                <option
                    value="{{ $subject }}"
                    {{ old('subject') === $subject ? 'selected' : '' }}
                >
                    {{ $subject }}
                </option>
            @endforeach
        </select>

        @error('subject')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="message" class="mb-2 block text-sm font-semibold text-text">
            Detail Pengaduan
        </label>

        <textarea
            id="message"
            name="message"
            rows="5"
            maxlength="3000"
            placeholder="Jelaskan pertanyaan, kendala, atau pengaduan Anda..."
            class="input-field resize-y"
            required
        >{{ old('message') }}</textarea>

        @error('message')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <button
        type="submit"
        class="btn-primary w-full"
        @guest disabled @endguest
    >
        Kirim Pengaduan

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
