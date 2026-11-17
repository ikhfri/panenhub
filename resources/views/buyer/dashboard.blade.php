
@extends('layouts.public')

@section('title', 'Dashboard Buyer - PanenHub')

@section('content')
<div class="min-h-screen bg-[#F8F6EF] py-8 md:py-10">
    <div class="container-main mx-auto px-4">

        {{-- NOTIFICATIONS --}}
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- HEADER --}}
        <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-sm font-medium text-[#245C3A]">
                    Dashboard Buyer
                </p>

                <h1 class="mt-2 text-2xl font-bold text-[#292F2B] md:text-3xl">
                    Halo, {{ $user->name }}!
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    Pantau pesanan dan temukan hasil panen segar dari petani.
                </p>
            </div>

            <a
                href="{{ route('marketplace') }}"
                class="inline-flex items-center justify-center rounded-xl bg-[#245C3A] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#1d4b30]"
            >
                Jelajahi Marketplace
            </a>
        </div>

        {{-- STATISTICS --}}
        <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- TOTAL ORDERS --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-gray-500">Total Pesanan</p>

                    <span class="rounded-lg bg-[#A8C5A0]/30 p-2 text-[#245C3A]">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5" fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </span>
                </div>

                <p class="mt-4 text-3xl font-bold text-[#292F2B]">
                    {{ number_format($totalOrders) }}
                </p>
            </div>

            {{-- PENDING ORDERS --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-gray-500">Menunggu Konfirmasi</p>

                    <span class="rounded-lg bg-[#E99A45]/15 p-2 text-[#C77A27]">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5" fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 7v5l3 2" />
                        </svg>
                    </span>
                </div>

                <p class="mt-4 text-3xl font-bold text-[#292F2B]">
                    {{ number_format($pendingOrders) }}
                </p>
            </div>

            {{-- ACTIVE ORDERS --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-gray-500">Pesanan Diterima Petani</p>

                    <span class="rounded-lg bg-blue-50 p-2 text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5" fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M5 12l4 4L19 6" />
                        </svg>
                    </span>
                </div>

                <p class="mt-4 text-3xl font-bold text-[#292F2B]">
                    {{ number_format($activeOrders) }}
                </p>
            </div>

            {{-- COMPLETED ORDERS --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-gray-500">Pesanan Selesai</p>

                    <span class="rounded-lg bg-[#A8C5A0]/30 p-2 text-[#245C3A]">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5" fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M5 13l4 4L19 7" />
                        </svg>
                    </span>
                </div>

                <p class="mt-4 text-3xl font-bold text-[#292F2B]">
                    {{ number_format($completedOrders) }}
                </p>
            </div>

        </div>

        <div class="grid gap-8 lg:grid-cols-3">

            {{-- RECENT ORDERS --}}
            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white lg:col-span-2">

                <div class="flex items-center justify-between border-b border-gray-100 px-5 py-5 md:px-6">
                    <div>
                        <h2 class="font-bold text-[#292F2B]">
                            Pesanan Terbaru
                        </h2>

                        <p class="mt-1 text-xs text-gray-500">
                            Aktivitas transaksi terakhir kamu.
                        </p>
                    </div>

                    <a
                        href="{{ route('buyer.orders.index') }}"
                        class="text-sm font-semibold text-[#245C3A] hover:underline"
                    >
                        Lihat Semua
                    </a>
                </div>

                @forelse ($recentOrders as $order)
                    @php
                        $statusStyles = [
                            'pending' => 'bg-[#E99A45]/15 text-[#A9651F]',
                            'accepted' => 'bg-blue-50 text-blue-700',
                            'completed' => 'bg-[#A8C5A0]/30 text-[#245C3A]',
                            'cancelled' => 'bg-red-50 text-red-700',
                            'rejected' => 'bg-red-50 text-red-700',
                        ];

                        $statusLabels = [
                            'pending' => 'Menunggu',
                            'accepted' => 'Diterima',
                            'completed' => 'Selesai',
                            'cancelled' => 'Dibatalkan',
                            'rejected' => 'Ditolak',
                        ];
                    @endphp

                    <div class="flex flex-col gap-3 border-b border-gray-100 px-5 py-5 last:border-0 md:flex-row md:items-center md:justify-between md:px-6">

                        <div>
                            <p class="text-sm font-semibold text-[#292F2B]">
                                {{ $order->order_number }}
                            </p>

                            <p class="mt-1 text-sm text-gray-500">
                                {{ $order->farmer?->farm_name ?? 'Petani' }}
                            </p>

                            <p class="mt-1 text-xs text-gray-400">
                                {{ $order->created_at->format('d M Y, H:i') }}
                                · {{ $order->items->count() }} jenis produk
                            </p>
                        </div>

                        <div class="flex items-center justify-between gap-4 md:flex-col md:items-end">

                            <p class="text-sm font-bold text-[#245C3A]">
                                Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                            </p>

                            <div class="flex items-center gap-3">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusStyles[$order->status] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                                </span>

                                <a
                                    href="{{ route('buyer.orders.show', $order->id) }}"
                                    class="text-xs font-semibold text-[#245C3A] hover:underline"
                                >
                                    Detail
                                </a>
                            </div>

                        </div>
                    </div>

                @empty
                    <div class="px-6 py-14 text-center">

                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#A8C5A0]/25 text-[#245C3A]">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-7 w-7" fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 3h2l2.4 12.2a2 2 0 002 1.6h8.8a2 2 0 002-1.6L22 7H6" />
                                <circle cx="10" cy="21" r="1" />
                                <circle cx="18" cy="21" r="1" />
                            </svg>
                        </div>

                        <h3 class="mt-4 font-semibold text-[#292F2B]">
                            Belum Ada Pesanan
                        </h3>

                        <p class="mt-2 text-sm text-gray-500">
                            Yuk, temukan produk segar dari petani lokal.
                        </p>

                        <a
                            href="{{ route('marketplace') }}"
                            class="mt-5 inline-flex rounded-xl bg-[#245C3A] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#1d4b30]"
                        >
                            Mulai Belanja
                        </a>

                    </div>
                @endforelse

            </section>

            {{-- SIDEBAR --}}
            <aside class="space-y-6">

                {{-- CART --}}
                <div class="rounded-2xl border border-gray-200 bg-white p-5">
                    <h2 class="font-bold text-[#292F2B]">
                        Keranjang Saya
                    </h2>

                    <p class="mt-2 text-sm text-gray-500">
                        Ada {{ $cartCount }} jenis produk di keranjang kamu.
                    </p>

                    <a
                        href="{{ route('buyer.cart.index') }}"
                        class="mt-4 block w-full rounded-xl border border-[#245C3A] px-4 py-3 text-center text-sm font-semibold text-[#245C3A] transition hover:bg-[#245C3A] hover:text-white"
                    >
                        Buka Keranjang
                    </a>
                </div>

                {{-- ACCOUNT --}}
                <div class="rounded-2xl border border-gray-200 bg-white p-5">
                    <h2 class="font-bold text-[#292F2B]">
                        Informasi Akun
                    </h2>

                    <div class="mt-4 space-y-3 text-sm">

                        <div>
                            <p class="text-xs text-gray-400">Nama</p>
                            <p class="mt-1 font-medium text-[#292F2B]">
                                {{ $user->name }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400">Email</p>
                            <p class="mt-1 break-all font-medium text-[#292F2B]">
                                {{ $user->email }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400">Nomor Telepon</p>
                            <p class="mt-1 font-medium text-[#292F2B]">
                                {{ $user->phone ?: 'Belum ditambahkan' }}
                            </p>
                        </div>

                    </div>
                </div>

                {{-- MARKETPLACE --}}
                <div class="rounded-2xl bg-[#245C3A] p-5 text-white">

                    <p class="text-sm font-semibold text-white/80">
                        Produk Segar dari Petani
                    </p>

                    <h3 class="mt-2 text-xl font-bold">
                        Belanja Lebih Dekat dengan Petani Lokal.
                    </h3>

                    <p class="mt-2 text-sm leading-relaxed text-white/75">
                        Temukan berbagai hasil pertanian langsung dari petani.
                    </p>

                    <a
                        href="{{ route('marketplace') }}"
                        class="mt-5 inline-flex rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-[#245C3A] hover:bg-[#F8F6EF]"
                    >
                        Lihat Produk
                    </a>

                </div>

            </aside>

        </div>
    </div>
</div>
@endsection
