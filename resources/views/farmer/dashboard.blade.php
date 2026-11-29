
@extends('layouts.public')

@section('title', 'Dashboard Farmer — PanenHub')

@section('content')
<div class="min-h-screen bg-[#F8F7F2] py-8 md:py-12">
    <div class="container-main mx-auto px-4">

        {{-- FLASH MESSAGE --}}
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- HEADER --}}
        <header class="mb-9 flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <div>
                <div class="mb-3 inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.16em] text-[#527B5C]">
                    <span class="h-2 w-2 rounded-full bg-[#6D9B70]"></span>
                    Farmer Dashboard
                </div>

                <h1 class="text-3xl font-bold tracking-tight text-[#26352A] md:text-4xl">
                    Halo, {{ auth()->user()->name }}.
                </h1>

                <p class="mt-3 max-w-xl text-sm leading-6 text-[#7B837A] md:text-base">
                    Kelola produk, pantau pesanan, dan kembangkan tokomu
                    bersama PanenHub.
                </p>

                <div class="mt-4 flex flex-wrap items-center gap-2">
                    <span class="rounded-full bg-[#EDF3E9] px-3 py-1.5 text-xs font-semibold text-[#356342]">
                        {{ $farmer->farm_name }}
                    </span>

                    @if ($farmer->verification_status === 'verified')
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700">
                            <span class="h-1.5 w-1.5 rounded-full bg-green-600"></span>
                            Terverifikasi
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700">
                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                            {{ ucfirst($farmer->verification_status) }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('farmer.orders.index') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#DCE5D9] bg-white px-5 py-3 text-sm font-semibold text-[#356342] transition hover:bg-[#F3F7F0]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1Z"/>
                    </svg>
                    Kelola Pesanan
                </a>

                <a href="{{ route('farmer.products.create') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#245C3A] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#1C492E]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 5v14m-7-7h14"/>
                    </svg>
                    Tambah Produk
                </a>
            </div>
        </header>

        {{-- VERIFICATION NOTICE --}}
        @if ($farmer->verification_status !== 'verified')
            <section class="mb-8 overflow-hidden rounded-2xl border border-[#E8D9B9] bg-[#FFF9EC]">
                <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-start">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#F8E9C9] text-[#A66C27]">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 9v4m0 4h.01M10.3 3.86 2.8 17a2 2 0 001.74 3h14.92a2 2 0 001.74-3l-7.46-13.14a2 2 0 00-3.44 0Z"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="font-bold text-[#76501E]">
                            Status verifikasi:
                            {{ ucfirst($farmer->verification_status) }}
                        </h2>

                        <p class="mt-1 text-sm leading-6 text-[#856D48]">
                            @if ($farmer->verification_status === 'pending')
                                Akun tokomu sedang menunggu verifikasi admin.
                                Kami akan memperbarui status setelah proses pemeriksaan selesai.
                            @elseif ($farmer->verification_status === 'rejected')
                                Pengajuan verifikasi tokomu ditolak.
                                {{ $farmer->rejection_reason }}
                            @else
                                Lengkapi proses verifikasi agar tokomu dapat menggunakan fitur yang tersedia.
                            @endif
                        </p>
                    </div>
                </div>
            </section>
        @endif

        {{-- STATISTICS --}}
        <section class="mb-9">
            <div class="mb-4">
                <h2 class="text-sm font-bold text-[#344337]">
                    Ringkasan Toko
                </h2>
                <p class="mt-1 text-xs text-[#92998F]">
                    Gambaran aktivitas toko dan transaksi kamu.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-5 xl:gap-4">

                {{-- TOTAL PRODUCTS --}}
                <div class="rounded-2xl border border-[#E9E9E0] bg-white p-5">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-xs font-medium text-[#858D83]">Total Produk</p>
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#EDF3E9] text-[#356342]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 3 3 8l9 5 9-5-9-5Zm-9 5v10l9 5 9-5V8M12 13v10"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-5 text-3xl font-bold tracking-tight text-[#29372D]">
                        {{ number_format($stats['total_products']) }}
                    </p>
                    <p class="mt-1 text-xs text-[#969D94]">Produk terdaftar</p>
                </div>

                {{-- ACTIVE PRODUCTS --}}
                <div class="rounded-2xl border border-[#E9E9E0] bg-white p-5">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-xs font-medium text-[#858D83]">Produk Aktif</p>
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-green-50 text-green-700">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M5 13l4 4L19 7"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-5 text-3xl font-bold tracking-tight text-[#29372D]">
                        {{ number_format($stats['active_products']) }}
                    </p>
                    <p class="mt-1 text-xs text-[#969D94]">Tampil di marketplace</p>
                </div>

                {{-- DRAFT PRODUCTS --}}
                <div class="rounded-2xl border border-[#E9E9E0] bg-white p-5">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-xs font-medium text-[#858D83]">Produk Draft</p>
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#F1F1EB] text-[#727C70]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16 4 4 4L9 19H5v-4L16 4Z"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-5 text-3xl font-bold tracking-tight text-[#29372D]">
                        {{ number_format($stats['draft_products']) }}
                    </p>
                    <p class="mt-1 text-xs text-[#969D94]">Belum dipublikasikan</p>
                </div>

                {{-- TOTAL ORDERS --}}
                <div class="rounded-2xl border border-[#E9E9E0] bg-white p-5">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-xs font-medium text-[#858D83]">Total Pesanan</p>
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#EDF2FA] text-[#5275A8]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8 5H6a2 2 0 00-2 2v12h16V7a2 2 0 00-2-2h-2M8 5a2 2 0 002 2h4a2 2 0 002-2M8 5a2 2 0 012-2h4a2 2 0 012 2"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-5 text-3xl font-bold tracking-tight text-[#29372D]">
                        {{ number_format($stats['total_orders']) }}
                    </p>
                    <p class="mt-1 text-xs text-[#969D94]">Seluruh transaksi</p>
                </div>

                {{-- PENDING ORDERS --}}
                <div class="col-span-2 rounded-2xl border border-[#E9E9E0] bg-white p-5 sm:col-span-1">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-xs font-medium text-[#858D83]">Pesanan Pending</p>
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#FFF4E6] text-[#B17A37]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.7">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 7v5l3 2"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-5 text-3xl font-bold tracking-tight text-[#29372D]">
                        {{ number_format($stats['pending_orders']) }}
                    </p>
                    <p class="mt-1 text-xs text-[#969D94]">Perlu dikonfirmasi</p>
                </div>

            </div>
        </section>

        {{-- MAIN CONTENT --}}
        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_320px]">

            {{-- LEFT COLUMN --}}
            <div class="min-w-0 space-y-6">

                {{-- RECENT PRODUCTS --}}
                <section class="overflow-hidden rounded-2xl border border-[#E9E9E0] bg-white">

                    <div class="flex flex-col justify-between gap-3 border-b border-[#EEEEEA] px-5 py-5 sm:flex-row sm:items-center md:px-6">
                        <div>
                            <h2 class="font-bold text-[#29372D]">
                                Produk Terbaru
                            </h2>
                            <p class="mt-1 text-xs text-[#92998F]">
                                Kelola produk yang baru ditambahkan ke tokomu.
                            </p>
                        </div>

                        <a href="{{ route('farmer.products.index') }}"
                            class="text-xs font-semibold text-[#527B5C] hover:text-[#245C3A]">
                            Kelola semua produk →
                        </a>
                    </div>

                    @forelse ($recentProducts as $product)
                        @php
                            $productStatuses = [
                                'active' => 'bg-green-50 text-green-700',
                                'draft' => 'bg-gray-100 text-gray-600',
                            ];

                            $productStatus = $productStatuses[$product->status]
                                ?? 'bg-gray-100 text-gray-600';
                        @endphp

                        <div class="flex items-center gap-4 border-b border-[#F0F0EB] px-5 py-4 last:border-0 md:px-6">

                            {{-- IMAGE --}}
                            <div class="h-[68px] w-[68px] shrink-0 overflow-hidden rounded-xl bg-[#F3F3EC]">
                                @if ($product->primaryImage)
                                    <img
                                        src="{{ asset('storage/' . $product->primaryImage->image_path) }}"
                                        alt="{{ $product->name }}"
                                        class="h-full w-full object-cover"
                                    >
                                @else
                                    <div class="flex h-full items-center justify-center text-[#A0A59E]">
                                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="1.5">
                                            <rect x="3" y="3" width="18" height="18" rx="2"/>
                                            <circle cx="8.5" cy="8.5" r="1.5"/>
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m21 15-5-5L5 21"/>
                                        </svg>
                                    </div>
                                @endif
                            </div>

                            {{-- PRODUCT INFO --}}
                            <div class="min-w-0 flex-1">
                                <h3 class="truncate text-sm font-bold text-[#29372D]">
                                    {{ $product->name }}
                                </h3>

                                <p class="mt-1 text-sm font-semibold text-[#356342]">
                                    Rp{{ number_format($product->price, 0, ',', '.') }}
                                    <span class="font-normal text-[#92998F]">
                                        / {{ $product->unit }}
                                    </span>
                                </p>

                                <p class="mt-1 text-xs text-[#92998F]">
                                    Stok: {{ number_format($product->stock) }}
                                </p>
                            </div>

                            {{-- STATUS --}}
                            <span class="shrink-0 rounded-full px-3 py-1.5 text-[11px] font-semibold {{ $productStatus }}">
                                {{ ucfirst($product->status) }}
                            </span>
                        </div>

                    @empty
                        <div class="px-6 py-14 text-center">
                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#EDF3E9] text-[#527B5C]">
                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 3 3 8l9 5 9-5-9-5Zm-9 5v10l9 5 9-5V8"/>
                                </svg>
                            </div>

                            <h3 class="mt-4 text-sm font-bold text-[#29372D]">
                                Belum Ada Produk
                            </h3>

                            <p class="mt-2 text-sm text-[#92998F]">
                                Mulai tambahkan hasil pertanianmu ke marketplace.
                            </p>

                            <a href="{{ route('farmer.products.create') }}"
                                class="mt-5 inline-flex rounded-xl bg-[#245C3A] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1C492E]">
                                Tambah Produk
                            </a>
                        </div>
                    @endforelse

                </section>

                {{-- MY REPORTS --}}
                <section class="overflow-hidden rounded-2xl border border-[#E9E9E0] bg-white">

                    <div class="flex flex-col justify-between gap-4 border-b border-[#EEEEEA] px-5 py-5 sm:flex-row sm:items-center md:px-6">
                        <div>
                            <div class="flex items-center gap-2">
                                <h2 class="font-bold text-[#29372D]">
                                    Pengaduan Saya
                                </h2>

                                <span class="rounded-full bg-[#EDF3E9] px-2.5 py-1 text-xs font-bold text-[#356342]">
                                    {{ $reportStats['total'] }}
                                </span>
                            </div>

                            <p class="mt-1 text-xs text-[#92998F]">
                                Pantau laporan dan tanggapan dari tim PanenHub.
                            </p>
                        </div>

                        <a href="{{ route('contact') }}"
                            class="inline-flex w-fit items-center gap-2 rounded-xl border border-[#DCE5D9] px-4 py-2.5 text-xs font-semibold text-[#356342] transition hover:bg-[#F5F8F2]">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 5v14m-7-7h14"/>
                            </svg>
                            Buat Pengaduan
                        </a>
                    </div>

                    {{-- REPORT STATISTICS --}}
                    <div class="grid grid-cols-2 gap-3 border-b border-[#EEEEEA] bg-[#FCFCF9] px-5 py-4 sm:grid-cols-4 md:px-6">
                        <div>
                            <p class="text-xs text-[#92998F]">Menunggu</p>
                            <p class="mt-1 text-xl font-bold text-[#B17A37]">
                                {{ $reportStats['pending'] }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-[#92998F]">Ditinjau</p>
                            <p class="mt-1 text-xl font-bold text-[#5275A8]">
                                {{ $reportStats['reviewing'] }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-[#92998F]">Selesai</p>
                            <p class="mt-1 text-xl font-bold text-[#356342]">
                                {{ $reportStats['resolved'] }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-[#92998F]">Ditolak</p>
                            <p class="mt-1 text-xl font-bold text-[#B65B55]">
                                {{ $reportStats['rejected'] }}
                            </p>
                        </div>
                    </div>

                    {{-- REPORT LIST --}}
                    @forelse ($recentReports as $report)
                        @php
                            $reportStatuses = [
                                'pending' => [
                                    'label' => 'Menunggu Ditinjau',
                                    'class' => 'bg-[#FFF4E6] text-[#A66C27]',
                                    'dot' => 'bg-[#D49A4A]',
                                ],
                                'reviewing' => [
                                    'label' => 'Sedang Ditinjau',
                                    'class' => 'bg-[#EDF2FA] text-[#5275A8]',
                                    'dot' => 'bg-[#6488BC]',
                                ],
                                'resolved' => [
                                    'label' => 'Selesai',
                                    'class' => 'bg-[#EDF3E9] text-[#356342]',
                                    'dot' => 'bg-[#5E9365]',
                                ],
                                'rejected' => [
                                    'label' => 'Ditolak',
                                    'class' => 'bg-[#FCEDEC] text-[#B65B55]',
                                    'dot' => 'bg-[#C76C64]',
                                ],
                            ];

                            $reportStatus = $reportStatuses[$report->status] ?? [
                                'label' => ucfirst($report->status),
                                'class' => 'bg-gray-100 text-gray-600',
                                'dot' => 'bg-gray-400',
                            ];
                        @endphp

                        <article class="border-b border-[#F0F0EB] px-5 py-5 last:border-0 md:px-6">
                            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="h-2 w-2 rounded-full {{ $reportStatus['dot'] }}"></span>

                                        <h3 class="text-sm font-bold text-[#29372D]">
                                            {{ $report->reason }}
                                        </h3>
                                    </div>

                                    <p class="mt-2 text-sm leading-6 text-[#737D73]">
                                        {{ \Illuminate\Support\Str::limit($report->description, 180) }}
                                    </p>

                                    <p class="mt-2 text-xs text-[#A0A59E]">
                                        Dikirim {{ $report->created_at->format('d M Y, H:i') }}
                                    </p>
                                </div>

                                <span class="w-fit shrink-0 rounded-full px-3 py-1.5 text-[11px] font-semibold {{ $reportStatus['class'] }}">
                                    {{ $reportStatus['label'] }}
                                </span>
                            </div>

                            @if ($report->resolution_note)
                                <div class="mt-4 rounded-xl border border-[#E8EDE4] bg-[#F7F9F4] p-4">
                                    <p class="text-xs font-bold text-[#356342]">
                                        Tanggapan Admin
                                    </p>

                                    <p class="mt-2 text-sm leading-6 text-[#59675A]">
                                        {{ $report->resolution_note }}
                                    </p>

                                    @if ($report->resolved_at)
                                        <p class="mt-2 text-xs text-[#92998F]">
                                            Diperbarui {{ $report->resolved_at->format('d M Y, H:i') }}
                                        </p>
                                    @endif
                                </div>
                            @else
                                <p class="mt-3 text-xs text-[#92998F]">
                                    @if ($report->status === 'pending')
                                        Pengaduan kamu menunggu peninjauan admin.
                                    @elseif ($report->status === 'reviewing')
                                        Admin sedang memeriksa pengaduan kamu.
                                    @elseif ($report->status === 'rejected')
                                        Pengaduan telah ditolak oleh admin.
                                    @else
                                        Belum ada tanggapan dari admin.
                                    @endif
                                </p>
                            @endif
                        </article>

                    @empty
                        <div class="px-6 py-12 text-center">
                            <h3 class="text-sm font-bold text-[#29372D]">
                                Belum Ada Pengaduan
                            </h3>

                            <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-[#92998F]">
                                Jika mengalami kendala, kamu bisa mengirim pengaduan kepada tim PanenHub.
                            </p>

                            <a href="{{ route('contact') }}"
                                class="mt-5 inline-flex rounded-xl bg-[#245C3A] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1C492E]">
                                Kirim Pengaduan
                            </a>
                        </div>
                    @endforelse

                </section>

            </div>

            {{-- RIGHT SIDEBAR --}}
            <aside class="space-y-5">

                {{-- STORE INFORMATION --}}
                <section class="rounded-2xl border border-[#E9E9E0] bg-white p-5">
                    <div class="flex items-center justify-between">
                        <h2 class="text-sm font-bold text-[#29372D]">
                            Informasi Toko
                        </h2>

                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#EDF3E9] text-[#356342]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 10h18M5 10V6l2-3h10l2 3v4m-14 0v10h14V10M9 20v-6h6v6"/>
                            </svg>
                        </span>
                    </div>

                    <div class="mt-5 space-y-4">
                        <div>
                            <p class="text-[11px] font-medium uppercase tracking-wider text-[#A0A59E]">
                                Nama Toko
                            </p>
                            <p class="mt-1 text-sm font-semibold text-[#344337]">
                                {{ $farmer->farm_name }}
                            </p>
                        </div>

                        <div>
                            <p class="text-[11px] font-medium uppercase tracking-wider text-[#A0A59E]">
                                Status Verifikasi
                            </p>
                            <p class="mt-1 text-sm font-semibold text-[#344337]">
                                {{ ucfirst($farmer->verification_status) }}
                            </p>
                        </div>
                    </div>
                </section>

                {{-- QUICK ACTIONS --}}
                <section class="rounded-2xl border border-[#E9E9E0] bg-white p-5">
                    <h2 class="text-sm font-bold text-[#29372D]">
                        Akses Cepat
                    </h2>

                    <div class="mt-4 space-y-2">
                        <a href="{{ route('farmer.products.index') }}"
                            class="flex items-center justify-between rounded-xl px-3 py-3 text-sm font-medium text-[#59675A] transition hover:bg-[#F5F8F2] hover:text-[#245C3A]">
                            <span class="flex items-center gap-3">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 3 3 8l9 5 9-5-9-5Zm-9 5v10l9 5 9-5V8"/>
                                </svg>
                                Kelola Produk
                            </span>
                            <span>→</span>
                        </a>

                        <a href="{{ route('farmer.orders.index') }}"
                            class="flex items-center justify-between rounded-xl px-3 py-3 text-sm font-medium text-[#59675A] transition hover:bg-[#F5F8F2] hover:text-[#245C3A]">
                            <span class="flex items-center gap-3">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8 5H6a2 2 0 00-2 2v12h16V7a2 2 0 00-2-2h-2M8 5a2 2 0 002 2h4a2 2 0 002-2"/>
                                </svg>
                                Kelola Pesanan
                            </span>
                            <span>→</span>
                        </a>

                        <a href="{{ route('contact') }}"
                            class="flex items-center justify-between rounded-xl px-3 py-3 text-sm font-medium text-[#59675A] transition hover:bg-[#F5F8F2] hover:text-[#245C3A]">
                            <span class="flex items-center gap-3">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8 10h8M8 14h5m-8 7h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2Z"/>
                                </svg>
                                Hubungi PanenHub
                            </span>
                            <span>→</span>
                        </a>
                    </div>
                </section>

                {{-- MARKETPLACE PROMOTION --}}
                <section class="overflow-hidden rounded-2xl bg-[#245C3A] p-6 text-white">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-white/65">
                        Tumbuh Bersama
                    </p>

                    <h2 class="mt-4 text-2xl font-bold leading-snug tracking-tight">
                        Hasil panenmu punya pasar yang lebih luas.
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-white/75">
                        Kelola produk dengan baik dan jangkau lebih banyak pembeli melalui PanenHub.
                    </p>

                    <a href="{{ route('farmer.products.create') }}"
                        class="mt-6 inline-flex items-center gap-2 rounded-xl bg-[#F8F7F2] px-4 py-3 text-xs font-bold text-[#245C3A] transition hover:bg-white">
                        Tambah Produk
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M5 12h14m-6-6 6 6-6 6"/>
                        </svg>
                    </a>
                </section>

            </aside>
        </div>

        {{-- FOOTER --}}
        <div class="mt-8 border-t border-[#E5E6DC] pt-5">
            <p class="text-center text-xs text-[#A0A59E]">
                PanenHub · Menghubungkan petani lokal dengan pembeli.
            </p>
        </div>

    </div>
</div>
@endsection
