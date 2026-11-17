
@extends('layouts.public')

@section('content')
<div class="min-h-screen bg-[#F8F6EF]">
    <div class="container-main py-10">

        {{-- Header --}}
        <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-sm font-medium text-[#245C3A]">
                    Farmer Dashboard
                </p>

                <h1 class="mt-1 text-2xl font-bold text-[#292F2B]">
                    Halo, {{ auth()->user()->name }}!
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    Kelola produk dan pantau aktivitas tokomu di PanenHub.
                </p>
            </div>

            <a href="{{ route('farmer.products.create') }}"
                class="inline-flex items-center justify-center rounded-xl bg-[#245C3A] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#1d4b30]">
                + Tambah Produk
            </a>
        </div>

        {{-- Verification Status --}}
        @if ($farmer->verification_status !== 'verified')
            <div class="mb-8 rounded-2xl border border-[#E99A45]/30 bg-[#E99A45]/10 p-5">
                <h2 class="font-semibold text-[#292F2B]">
                    Status verifikasi:
                    {{ ucfirst($farmer->verification_status) }}
                </h2>

                <p class="mt-1 text-sm text-gray-600">
                    @if ($farmer->verification_status === 'pending')
                        Akun tokomu sedang menunggu verifikasi admin.
                    @elseif ($farmer->verification_status === 'rejected')
                        Pengajuan verifikasi ditolak.
                        {{ $farmer->rejection_reason }}
                    @else
                        Lengkapi proses verifikasi tokomu.
                    @endif
                </p>
            </div>
        @endif

        {{-- Statistics --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">

            @php
                $cards = [
                    [
                        'label' => 'Total Produk',
                        'value' => $stats['total_products'],
                    ],
                    [
                        'label' => 'Produk Aktif',
                        'value' => $stats['active_products'],
                    ],
                    [
                        'label' => 'Produk Draft',
                        'value' => $stats['draft_products'],
                    ],
                    [
                        'label' => 'Total Pesanan',
                        'value' => $stats['total_orders'],
                    ],
                    [
                        'label' => 'Pesanan Pending',
                        'value' => $stats['pending_orders'],
                    ],
                ];
            @endphp

            @foreach ($cards as $card)
                <div class="rounded-2xl border border-gray-100 bg-white p-5">
                    <p class="text-sm text-gray-500">
                        {{ $card['label'] }}
                    </p>

                    <p class="mt-3 text-3xl font-bold text-[#292F2B]">
                        {{ $card['value'] }}
                    </p>
                </div>
            @endforeach

        </div>

        {{-- Recent Products --}}
        <div class="mt-10 overflow-hidden rounded-2xl border border-gray-100 bg-white">

            <div class="flex items-center justify-between border-b border-gray-100 p-5">
                <div>
                    <h2 class="font-bold text-[#292F2B]">
                        Produk Terbaru
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Produk yang baru kamu tambahkan.
                    </p>
                </div>

                <a href="{{ route('farmer.products.index') }}"
                    class="text-sm font-semibold text-[#245C3A] hover:underline">
                    Lihat Semua
                </a>
                <a
    href="{{ route('farmer.orders.index') }}"
    class="rounded-xl bg-[#245C3A] px-5 py-3 text-sm font-semibold text-white hover:bg-[#1d4b30]"
>
    Kelola Pesanan
</a>    
            </div>

            @forelse ($recentProducts as $product)
                <div class="flex items-center gap-4 border-b border-gray-100 p-5 last:border-0">

                    <div class="h-16 w-16 shrink-0 overflow-hidden rounded-xl bg-[#F8F6EF]">
                        @if ($product->primaryImage)
                            <img
                                src="{{ asset('storage/' . $product->primaryImage->image_path) }}"
                                alt="{{ $product->name }}"
                                class="h-full w-full object-cover"
                            >
                        @else
                            <div class="flex h-full items-center justify-center text-xs text-gray-400">
                                No Image
                            </div>
                        @endif
                    </div>

                    <div class="min-w-0 flex-1">
                        <h3 class="truncate font-semibold text-[#292F2B]">
                            {{ $product->name }}
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Rp{{ number_format($product->price, 0, ',', '.') }}
                            / {{ $product->unit }}
                        </p>
                    </div>

                    <div class="text-right">
                        <span class="rounded-full bg-[#F8F6EF] px-3 py-1 text-xs font-medium text-[#245C3A]">
                            {{ ucfirst($product->status) }}
                        </span>

                        <p class="mt-2 text-xs text-gray-500">
                            Stok: {{ $product->stock }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="p-10 text-center">
                    <p class="font-medium text-[#292F2B]">
                        Belum ada produk
                    </p>
                    <p class="mt-1 text-sm text-gray-500">
                        Mulai tambahkan produk hasil pertanianmu.
                    </p>
                </div>
            @endforelse

        </div>

    </div>
</div>
@endsection
