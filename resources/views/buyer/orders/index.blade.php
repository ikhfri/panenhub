
@extends('layouts.public')

@section('title', 'Pesanan Saya - PanenHub')

@section('content')
<div class="min-h-screen bg-[#F8F6EF] py-10">
    <div class="container-main mx-auto px-4">

        <div class="mb-8">
            <a href="{{ route('buyer.dashboard') }}"
               class="text-sm text-[#245C3A] hover:underline">
                ← Kembali ke Dashboard
            </a>

            <h1 class="mt-3 text-2xl font-bold text-[#292F2B]">
                Pesanan Saya
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Pantau seluruh transaksi belanja kamu di PanenHub.
            </p>
        </div>

        @php
            $filters = [
                '' => 'Semua',
                'pending' => 'Menunggu',
                'accepted' => 'Diterima',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan',
                'rejected' => 'Ditolak',
            ];
        @endphp

        <div class="mb-6 flex gap-2 overflow-x-auto pb-2">
            @foreach ($filters as $value => $label)
                <a
                    href="{{ route('buyer.orders.index', $value ? ['status' => $value] : []) }}"
                    class="whitespace-nowrap rounded-full border px-4 py-2 text-sm font-medium transition
                    {{ request('status', '') === $value
                        ? 'border-[#245C3A] bg-[#245C3A] text-white'
                        : 'border-gray-200 bg-white text-gray-600 hover:border-[#245C3A] hover:text-[#245C3A]' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <div class="space-y-4">
            @forelse ($orders as $order)
                @php
                    $statusStyles = [
                        'pending' => 'bg-[#E99A45]/15 text-[#A9651F]',
                        'accepted' => 'bg-blue-50 text-blue-700',
                        'completed' => 'bg-[#A8C5A0]/30 text-[#245C3A]',
                        'cancelled' => 'bg-red-50 text-red-700',
                        'rejected' => 'bg-red-50 text-red-700',
                    ];

                    $statusLabels = [
                        'pending' => 'Menunggu Konfirmasi',
                        'accepted' => 'Diterima Petani',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                        'rejected' => 'Ditolak',
                    ];

                    $paymentLabels = [
                        'pending' => 'Menunggu Pembayaran',
                        'paid' => 'Sudah Dibayar',
                        'rejected' => 'Pembayaran Ditolak',
                        'failed' => 'Pembayaran Gagal',
                    ];
                @endphp

                <article class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6">
                    <div class="flex flex-col justify-between gap-3 border-b border-gray-100 pb-4 sm:flex-row sm:items-center">
                        <div>
                            <p class="text-xs text-gray-400">Nomor Pesanan</p>
                            <p class="mt-1 font-semibold text-[#292F2B]">
                                {{ $order->order_number }}
                            </p>
                        </div>

                        <span class="w-fit rounded-full px-3 py-1.5 text-xs font-semibold {{ $statusStyles[$order->status] ?? 'bg-gray-100 text-gray-600' }}">
                            {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                        </span>
                    </div>

                    <div class="flex flex-col justify-between gap-4 py-4 sm:flex-row sm:items-center">
                        <div>
                            <p class="text-sm font-semibold text-[#292F2B]">
                                {{ $order->farmer?->farm_name ?? 'Petani' }}
                            </p>

                            <p class="mt-1 text-xs text-gray-500">
                                {{ $order->items->count() }} jenis produk
                                · {{ $order->created_at->format('d M Y, H:i') }}
                            </p>

                            <p class="mt-2 text-xs text-gray-500">
                                Pembayaran:
                                {{ $paymentLabels[$order->payment?->status] ?? 'Belum tersedia' }}
                            </p>
                        </div>

                        <div class="flex items-center justify-between gap-4 sm:flex-col sm:items-end">
                            <div>
                                <p class="text-xs text-gray-400">Total Pesanan</p>
                                <p class="mt-1 font-bold text-[#245C3A]">
                                    Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                                </p>
                            </div>

                            <a
                                href="{{ route('buyer.orders.show', $order->id) }}"
                                class="rounded-xl border border-[#245C3A] px-4 py-2 text-sm font-semibold text-[#245C3A] transition hover:bg-[#245C3A] hover:text-white"
                            >
                                Detail Pesanan
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-gray-200 bg-white px-6 py-16 text-center">
                    <h3 class="font-semibold text-[#292F2B]">
                        Belum Ada Pesanan
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Pesanan yang kamu buat akan muncul di halaman ini.
                    </p>

                    <a
                        href="{{ route('marketplace') }}"
                        class="mt-5 inline-flex rounded-xl bg-[#245C3A] px-5 py-3 text-sm font-semibold text-white hover:bg-[#1d4b30]"
                    >
                        Mulai Belanja
                    </a>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection
