
@extends('layouts.public')

@section('title', 'Detail Petani — PanenHub')
@section('description', 'Detail pengajuan verifikasi petani PanenHub.')

@section('content')

<section class="container-main py-8 md:py-12">

    {{-- HEADER --}}
    <div class="mb-8">
        <a
            href="{{ route('admin.farmers.index') }}"
            class="text-sm font-medium text-brand hover:underline"
        >
            ← Kembali ke Daftar Petani
        </a>

        <h1 class="mt-4 text-2xl font-extrabold text-text md:text-3xl">
            Detail Pengajuan Petani
        </h1>

        <p class="mt-2 text-sm text-muted">
            Periksa informasi petani sebelum mengambil keputusan verifikasi.
        </p>
    </div>

    {{-- NOTIFICATIONS --}}
    @if (session('success'))
        <div class="mb-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="mb-2 font-semibold">
                Terdapat kesalahan:
            </p>

            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">

        {{-- FARMER INFORMATION --}}
        <div class="space-y-6 lg:col-span-2">

            {{-- FARM PROFILE --}}
            <div class="rounded-2xl border border-border bg-white p-6">

                <h2 class="text-lg font-bold text-text">
                    Informasi Usaha Tani
                </h2>

                <div class="mt-6 grid gap-5 sm:grid-cols-2">

                    <div>
                        <p class="text-xs text-muted">
                            Nama usaha tani
                        </p>

                        <p class="mt-1 font-semibold text-text">
                            {{ $farmer->farm_name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-muted">
                            Nama pemilik akun
                        </p>

                        <p class="mt-1 font-semibold text-text">
                            {{ $farmer->user->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-muted">
                            Email
                        </p>

                        <p class="mt-1 font-semibold text-text">
                            {{ $farmer->user->email ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-muted">
                            Nomor telepon
                        </p>

                        <p class="mt-1 font-semibold text-text">
                            {{ $farmer->user->phone ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-muted">
                            Kota / Kabupaten
                        </p>

                        <p class="mt-1 font-semibold text-text">
                            {{ $farmer->city ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-muted">
                            Provinsi
                        </p>

                        <p class="mt-1 font-semibold text-text">
                            {{ $farmer->province ?? '-' }}
                        </p>
                    </div>

                </div>

            </div>

            {{-- VERIFICATION INFORMATION --}}
            <div class="rounded-2xl border border-border bg-white p-6">

                <h2 class="text-lg font-bold text-text">
                    Informasi Pengajuan
                </h2>

                <div class="mt-5 space-y-5">

                    <div>
                        <p class="text-xs text-muted">
                            Tanggal pendaftaran
                        </p>

                        <p class="mt-1 text-sm font-semibold text-text">
                            {{ $farmer->created_at?->format('d F Y, H:i') ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-muted">
                            Status verifikasi
                        </p>

                        <div class="mt-2">
                            @if ($farmer->verification_status === 'verified')
                                <span class="inline-flex rounded-full bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700">
                                    Terverifikasi
                                </span>

                            @elseif ($farmer->verification_status === 'rejected')
                                <span class="inline-flex rounded-full bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700">
                                    Ditolak
                                </span>

                            @else
                                <span class="inline-flex rounded-full bg-orange-50 px-3 py-1.5 text-xs font-semibold text-orange-700">
                                    Menunggu Verifikasi
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- REJECTION REASON --}}
                    @if ($farmer->verification_status === 'rejected')
                        <div class="rounded-xl border border-red-200 bg-red-50 p-4">

                            <p class="text-sm font-bold text-red-700">
                                Alasan Penolakan
                            </p>

                            <p class="mt-2 whitespace-pre-line text-sm leading-6 text-red-700">
                                {{ $farmer->rejection_reason ?: 'Tidak ada alasan penolakan yang dicatat.' }}
                            </p>

                        </div>
                    @endif

                </div>

            </div>

        </div>

        {{-- VERIFICATION ACTION --}}
        <div>

            <div class="rounded-2xl border border-border bg-white p-6">

                <h2 class="font-bold text-text">
                    Keputusan Verifikasi
                </h2>

                <p class="mt-2 text-sm leading-6 text-muted">
                    Pastikan informasi petani sudah diperiksa sebelum memberikan keputusan.
                </p>

                @if ($farmer->verification_status === 'pending')

                    {{-- APPROVE --}}
                    <form
                        action="{{ route('admin.farmers.approve', $farmer->id) }}"
                        method="POST"
                        class="mt-6"
                        onsubmit="return confirm('Yakin ingin menyetujui petani ini?')"
                    >
                        @csrf

                        <button
                            type="submit"
                            class="btn-primary w-full"
                        >
                            Verifikasi Petani
                        </button>
                    </form>

                    {{-- REJECT --}}
                    <div class="mt-6 border-t border-border pt-6">

                        <form
                            action="{{ route('admin.farmers.reject', $farmer->id) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menolak pengajuan petani ini?')"
                        >
                            @csrf

                            <label
                                for="rejection_reason"
                                class="mb-2 block text-sm font-semibold text-text"
                            >
                                Alasan Penolakan
                            </label>

                            <textarea
                                id="rejection_reason"
                                name="rejection_reason"
                                rows="4"
                                required
                                maxlength="1000"
                                placeholder="Tuliskan alasan penolakan..."
                                class="input-field w-full"
                            >{{ old('rejection_reason') }}</textarea>

                            <p class="mt-2 text-xs text-muted">
                                Maksimal 1000 karakter.
                            </p>

                            <button
                                type="submit"
                                class="mt-4 w-full rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700 transition hover:bg-red-100"
                            >
                                Tolak Pengajuan
                            </button>

                        </form>

                    </div>

                @elseif ($farmer->verification_status === 'verified')

                    <div class="mt-6 rounded-xl border border-green-200 bg-green-50 p-4">

                        <p class="font-semibold text-green-700">
                            Petani Sudah Terverifikasi
                        </p>

                        <p class="mt-2 text-sm leading-6 text-green-700">
                            Pengajuan telah disetujui. Petani dapat menggunakan fitur yang membutuhkan verifikasi.
                        </p>

                    </div>

                @elseif ($farmer->verification_status === 'rejected')

                    <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4">

                        <p class="font-semibold text-red-700">
                            Pengajuan Ditolak
                        </p>

                        <p class="mt-2 text-sm leading-6 text-red-700">
                            Pengajuan petani ini telah ditolak dan tidak dapat diproses kembali melalui halaman ini.
                        </p>

                    </div>

                @endif

            </div>

        </div>

    </div>

</section>

@endsection
