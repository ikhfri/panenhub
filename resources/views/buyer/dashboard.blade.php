
@extends('layouts.public')

@section('title', 'Dashboard Buyer — PanenHub')

@section('content')
<div class="min-h-screen bg-[#F8F7F2] py-8 md:py-12">
    <div class="container-main mx-auto px-4">

        {{-- NOTIFICATIONS --}}
        @if (session('success'))
            <div class="mb-6 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-4 text-sm text-green-800">
                <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M5 13l4 4L19 7"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-4 text-sm text-red-700">
                <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="9"/>
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 8v4m0 4h.01"/>
                </svg>
                {{ session('error') }}
            </div>
        @endif

        {{-- HEADER --}}
        <header class="mb-9 flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <div>
                <div class="mb-3 inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.16em] text-[#527B5C]">
                    <span class="h-2 w-2 rounded-full bg-[#6D9B70]"></span>
                    Buyer Dashboard
                </div>

                <h1 class="text-3xl font-bold tracking-tight text-[#26352A] md:text-4xl">
                    Selamat datang, {{ $user->name }}.
                </h1>

                <p class="mt-3 max-w-xl text-sm leading-6 text-[#7B837A] md:text-base">
                    Kelola pesanan, pantau pengaduan, dan temukan hasil panen
                    segar dari petani lokal.
                </p>
            </div>

            <a
                href="{{ route('marketplace') }}"
                class="inline-flex w-fit items-center gap-3 rounded-xl bg-[#245C3A] px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-[#1C492E]"
            >
                Jelajahi Marketplace
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M5 12h14m-6-6 6 6-6 6"/>
                </svg>
            </a>
        </header>

        {{-- ORDER STATISTICS --}}
        <section class="mb-9">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-sm font-bold text-[#344337]">
                    Ringkasan Pesanan
                </h2>
                <a href="{{ route('buyer.orders.index') }}"
                    class="text-xs font-semibold text-[#527B5C] hover:text-[#245C3A]">
                    Semua pesanan →
                </a>
            </div>

            <div class="grid grid-cols-2 gap-3 lg:grid-cols-4 lg:gap-4">

                {{-- TOTAL --}}
                <div class="rounded-2xl border border-[#E9E9E0] bg-white p-5">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-medium text-[#858D83]">
                            Total Pesanan
                        </p>
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#EDF3E9] text-[#356342]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V7a2 2 0 00-2-2h-2M8 5a2 2 0 002 2h4a2 2 0 002-2M8 5a2 2 0 012-2h4a2 2 0 012 2M8 12h8M8 16h5"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-5 text-3xl font-bold tracking-tight text-[#29372D]">
                        {{ number_format($totalOrders) }}
                    </p>
                    <p class="mt-1 text-xs text-[#969D94]">Seluruh transaksi</p>
                </div>

                {{-- PENDING --}}
                <div class="rounded-2xl border border-[#E9E9E0] bg-white p-5">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-medium text-[#858D83]">
                            Menunggu Konfirmasi
                        </p>
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#FFF4E6] text-[#C18436]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.7">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 7v5l3 2"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-5 text-3xl font-bold tracking-tight text-[#29372D]">
                        {{ number_format($pendingOrders) }}
                    </p>
                    <p class="mt-1 text-xs text-[#969D94]">Menunggu respons petani</p>
                </div>

                {{-- ACTIVE --}}
                <div class="rounded-2xl border border-[#E9E9E0] bg-white p-5">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-medium text-[#858D83]">
                            Pesanan Aktif
                        </p>
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#EDF2FA] text-[#5275A8]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M5 12l4 4L19 6"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-5 text-3xl font-bold tracking-tight text-[#29372D]">
                        {{ number_format($activeOrders) }}
                    </p>
                    <p class="mt-1 text-xs text-[#969D94]">Diterima oleh petani</p>
                </div>

                {{-- COMPLETED --}}
                <div class="rounded-2xl border border-[#E9E9E0] bg-white p-5">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-medium text-[#858D83]">
                            Pesanan Selesai
                        </p>
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#EDF3E9] text-[#356342]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M5 13l4 4L19 7"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-5 text-3xl font-bold tracking-tight text-[#29372D]">
                        {{ number_format($completedOrders) }}
                    </p>
                    <p class="mt-1 text-xs text-[#969D94]">Transaksi berhasil</p>
                </div>

            </div>
        </section>

        {{-- MAIN CONTENT --}}
        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_320px]">

            {{-- LEFT COLUMN --}}
            <div class="min-w-0 space-y-6">

                {{-- RECENT ORDERS --}}
                <section class="overflow-hidden rounded-2xl border border-[#E9E9E0] bg-white">

                    <div class="flex items-center justify-between gap-4 border-b border-[#EEEEEA] px-5 py-5 md:px-6">
                        <div>
                            <h2 class="font-bold text-[#29372D]">
                                Pesanan Terbaru
                            </h2>
                            <p class="mt-1 text-xs text-[#92998F]">
                                Pantau aktivitas transaksi terakhir.
                            </p>
                        </div>

                        <a href="{{ route('buyer.orders.index') }}"
                            class="shrink-0 text-xs font-semibold text-[#527B5C] transition hover:text-[#245C3A]">
                            Lihat semua →
                        </a>
                    </div>

                    @forelse ($recentOrders as $order)
                        @php
                            $orderStatuses = [
                                'pending' => [
                                    'label' => 'Menunggu',
                                    'class' => 'bg-[#FFF4E6] text-[#A66C27]',
                                ],
                                'accepted' => [
                                    'label' => 'Diterima',
                                    'class' => 'bg-[#EDF2FA] text-[#5275A8]',
                                ],
                                'completed' => [
                                    'label' => 'Selesai',
                                    'class' => 'bg-[#EDF3E9] text-[#356342]',
                                ],
                                'cancelled' => [
                                    'label' => 'Dibatalkan',
                                    'class' => 'bg-[#FCEDEC] text-[#B65B55]',
                                ],
                                'rejected' => [
                                    'label' => 'Ditolak',
                                    'class' => 'bg-[#FCEDEC] text-[#B65B55]',
                                ],
                            ];

                            $orderStatus = $orderStatuses[$order->status] ?? [
                                'label' => ucfirst($order->status),
                                'class' => 'bg-gray-100 text-gray-600',
                            ];
                        @endphp

                        <div class="flex flex-col gap-4 border-b border-[#F0F0EB] px-5 py-5 last:border-0 md:flex-row md:items-center md:justify-between md:px-6">

                            <div class="min-w-0">
                                <p class="text-sm font-bold text-[#29372D]">
                                    {{ $order->order_number }}
                                </p>

                                <p class="mt-1 text-sm text-[#707B70]">
                                    {{ $order->farmer?->farm_name ?? 'Petani' }}
                                </p>

                                <p class="mt-1 text-xs text-[#A0A59E]">
                                    {{ $order->created_at->format('d M Y, H:i') }}
                                    <span class="mx-1">·</span>
                                    {{ $order->items->count() }} jenis produk
                                </p>
                            </div>

                            <div class="flex items-center justify-between gap-4 md:flex-col md:items-end">
                                <p class="text-sm font-bold text-[#245C3A]">
                                    Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                                </p>

                                <div class="flex items-center gap-3">
                                    <span class="rounded-full px-3 py-1.5 text-[11px] font-semibold {{ $orderStatus['class'] }}">
                                        {{ $orderStatus['label'] }}
                                    </span>

                                    <a href="{{ route('buyer.orders.show', $order->id) }}"
                                        class="text-xs font-semibold text-[#527B5C] hover:underline">
                                        Detail
                                    </a>
                                </div>
                            </div>
                        </div>

                    @empty
                        <div class="px-6 py-14 text-center">
                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#EDF3E9] text-[#527B5C]">
                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 3h2l2.4 12.2a2 2 0 002 1.6h8.8a2 2 0 002-1.6L22 7H6"/>
                                    <circle cx="10" cy="21" r="1"/>
                                    <circle cx="18" cy="21" r="1"/>
                                </svg>
                            </div>

                            <h3 class="mt-4 text-sm font-bold text-[#29372D]">
                                Belum Ada Pesanan
                            </h3>

                            <p class="mt-2 text-sm text-[#92998F]">
                                Mulai temukan hasil panen segar dari petani lokal.
                            </p>

                            <a href="{{ route('marketplace') }}"
                                class="mt-5 inline-flex rounded-xl bg-[#245C3A] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1C492E]">
                                Mulai Belanja
                            </a>
                        </div>
                    @endforelse

                </section>

                {{-- REPORTS --}}
                <section class="overflow-hidden rounded-2xl border border-[#E9E9E0] bg-white">

                    {{-- REPORT HEADER --}}
                    <div class="flex flex-col justify-between gap-4 border-b border-[#EEEEEA] px-5 py-5 sm:flex-row sm:items-center md:px-6">
                        <div>
                            <div class="flex items-center gap-2">
                                <h2 class="font-bold text-[#29372D]">
                                    Pengaduan Saya
                                </h2>

                                <span class="rounded-full bg-[#EDF3E9] px-2.5 py-1 text-xs font-bold text-[#356342]">
                                    {{ $totalReports }}
                                </span>
                            </div>

                            <p class="mt-1 text-xs text-[#92998F]">
                                Pantau perkembangan laporan yang kamu kirim.
                            </p>
                        </div>

                        <a href="{{ route('contact') }}"
                            class="inline-flex w-fit items-center gap-2 rounded-xl border border-[#DCE5D9] px-4 py-2.5 text-xs font-semibold text-[#356342] transition hover:border-[#245C3A] hover:bg-[#F5F8F2]">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 5v14m-7-7h14"/>
                            </svg>
                            Buat Pengaduan
                        </a>
                    </div>

                    {{-- REPORT SUMMARY --}}
                    <div class="grid grid-cols-2 gap-3 border-b border-[#EEEEEA] bg-[#FCFCF9] px-5 py-4 md:px-6">
                        <div>
                            <p class="text-xs text-[#92998F]">
                                Perlu ditangani
                            </p>
                            <p class="mt-1 text-xl font-bold text-[#B17A37]">
                                {{ $pendingReports }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-[#92998F]">
                                Telah diselesaikan
                            </p>
                            <p class="mt-1 text-xl font-bold text-[#356342]">
                                {{ $resolvedReports }}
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

                            {{-- ADMIN RESOLUTION --}}
                            @if ($report->resolution_note)
                                <div class="mt-4 rounded-xl border border-[#E8EDE4] bg-[#F7F9F4] p-4">
                                    <div class="flex items-center gap-2">
                                        <svg class="h-4 w-4 text-[#527B5C]" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M8 10h8M8 14h5m-8 7h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2Z"/>
                                        </svg>

                                        <p class="text-xs font-bold text-[#356342]">
                                            Tanggapan Admin
                                        </p>
                                    </div>

                                    <p class="mt-2 text-sm leading-6 text-[#59675A]">
                                        {{ $report->resolution_note }}
                                    </p>

                                    @if ($report->resolved_at)
                                        <p class="mt-2 text-[11px] text-[#92998F]">
                                            Diperbarui {{ $report->resolved_at->format('d M Y, H:i') }}
                                        </p>
                                    @endif
                                </div>
                            @else
                                <p class="mt-3 flex items-center gap-2 text-xs text-[#92998F]">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="1.8">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 7v5l3 2"/>
                                    </svg>

                                    @if ($report->status === 'pending')
                                        Pengaduan kamu sedang menunggu peninjauan admin.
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
                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#EDF3E9] text-[#527B5C]">
                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8 10h8M8 14h5m-8 7h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2Z"/>
                                </svg>
                            </div>

                            <h3 class="mt-4 text-sm font-bold text-[#29372D]">
                                Belum Ada Pengaduan
                            </h3>

                            <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-[#92998F]">
                                Jika kamu mengalami kendala, kirimkan pengaduan
                                agar tim PanenHub dapat membantu.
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

                {{-- CART --}}
                <section class="rounded-2xl border border-[#E9E9E0] bg-white p-5">
                    <div class="flex items-center justify-between">
                        <h2 class="text-sm font-bold text-[#29372D]">
                            Keranjang Saya
                        </h2>

                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#EDF3E9] text-[#356342]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 3h2l2.4 12.2a2 2 0 002 1.6h8.8a2 2 0 002-1.6L22 7H6"/>
                                <circle cx="10" cy="21" r="1"/>
                                <circle cx="18" cy="21" r="1"/>
                            </svg>
                        </span>
                    </div>

                    <p class="mt-4 text-3xl font-bold text-[#29372D]">
                        {{ $cartCount }}
                    </p>

                    <p class="mt-1 text-xs text-[#92998F]">
                        Jenis produk di keranjang kamu.
                    </p>

                    <a href="{{ route('buyer.cart.index') }}"
                        class="mt-5 flex w-full items-center justify-center rounded-xl border border-[#DCE5D9] px-4 py-3 text-xs font-semibold text-[#356342] transition hover:bg-[#F5F8F2]">
                        Buka Keranjang
                    </a>
                </section>

                {{-- ACCOUNT --}}
                <section class="rounded-2xl border border-[#E9E9E0] bg-white p-5">
                    <div class="flex items-center justify-between">
                        <h2 class="text-sm font-bold text-[#29372D]">
                            Informasi Akun
                        </h2>

                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#F1F1EB] text-[#6E786C]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="8" r="4"/>
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M5 21v-2a7 7 0 0114 0v2"/>
                            </svg>
                        </span>
                    </div>

                    <div class="mt-5 space-y-4">
                        <div>
                            <p class="text-[11px] font-medium uppercase tracking-wider text-[#A0A59E]">
                                Nama
                            </p>
                            <p class="mt-1 text-sm font-semibold text-[#344337]">
                                {{ $user->name }}
                            </p>
                        </div>

                        <div>
                            <p class="text-[11px] font-medium uppercase tracking-wider text-[#A0A59E]">
                                Email
                            </p>
                            <p class="mt-1 break-all text-sm font-medium text-[#59675A]">
                                {{ $user->email }}
                            </p>
                        </div>

                        <div>
                            <p class="text-[11px] font-medium uppercase tracking-wider text-[#A0A59E]">
                                Nomor Telepon
                            </p>
                            <p class="mt-1 text-sm font-medium text-[#59675A]">
                                {{ $user->phone ?: 'Belum ditambahkan' }}
                            </p>
                        </div>
                    </div>
                </section>

                {{-- MARKETPLACE PROMOTION --}}
                <section class="overflow-hidden rounded-2xl bg-[#245C3A] p-6 text-white">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-white/65">
                        PanenHub Marketplace
                    </p>

                    <h2 class="mt-4 text-2xl font-bold leading-snug tracking-tight">
                        Hasil panen segar, langsung dari petani.
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-white/75">
                        Temukan beragam produk pertanian dan dukung petani lokal.
                    </p>

                    <a href="{{ route('marketplace') }}"
                        class="mt-6 inline-flex items-center gap-2 rounded-xl bg-[#F8F7F2] px-4 py-3 text-xs font-bold text-[#245C3A] transition hover:bg-white">
                        Temukan Produk
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M5 12h14m-6-6 6 6-6 6"/>
                        </svg>
                    </a>
                </section>

            </aside>
        </div>

        {{-- FOOTER NOTE --}}
        <div class="mt-8 border-t border-[#E5E6DC] pt-5">
            <p class="text-center text-xs text-[#A0A59E]">
                PanenHub · Menghubungkan petani lokal dengan pembeli.
            </p>
        </div>

    </div>
</div>
@endsection
