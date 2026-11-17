
@extends('layouts.public')

@section('title', 'Admin Dashboard — PanenHub')
@section('description', 'Dashboard administrasi PanenHub.')

@section('content')

<section class="container-main py-8 md:py-12">

    {{-- HEADER --}}
    <div class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-start">
        <div>
            <p class="text-sm font-semibold text-brand">
                Administration
            </p>

            <h1 class="mt-2 text-2xl font-extrabold text-text md:text-3xl">
                Dashboard Admin
            </h1>

            <p class="mt-2 text-sm text-muted">
                Pantau aktivitas dan perkembangan marketplace PanenHub.
            </p>

            {{-- ADMIN NAVIGATION --}}
            <div class="mt-5 flex flex-wrap gap-3">

                <a
                    href="{{ route('admin.farmers.index') }}"
                    class="btn-primary inline-flex items-center justify-center"
                >
                    Kelola Verifikasi Petani
                </a>

                <a
                    href="{{ route('admin.users.index') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-border bg-white px-5 py-3 text-sm font-semibold text-text transition hover:border-brand hover:text-brand"
                >
                    Manajemen Pengguna
                </a>
                <a href="{{ route('admin.products.index') }}"
   class="rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm font-semibold text-[#245C3A] hover:bg-gray-50">
    Moderasi Produk
</a>
<a href="{{ route('admin.audit-logs.index') }}"
   class="rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm font-semibold text-[#245C3A] hover:bg-gray-50">
    Audit Log
</a>
<a href="{{ route('admin.reports.index') }}"
   class="rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm font-semibold text-[#245C3A] hover:bg-gray-50">
    Laporan dan Pengaduan
</a>

            </div>
        </div>

        <div class="rounded-xl border border-border bg-white px-4 py-3 sm:min-w-48">
            <p class="text-xs text-muted">
                Login sebagai
            </p>

            <p class="mt-1 font-bold text-text">
                {{ auth()->user()->name }}
            </p>

            <p class="text-xs font-medium text-brand">
                Administrator
            </p>
        </div>
    </div>

    {{-- STATISTICS --}}
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">

        @php
            $cards = [
                [
                    'label' => 'Total Pengguna',
                    'value' => $stats['total_users'],
                    'description' => 'Semua akun terdaftar',
                ],
                [
                    'label' => 'Total Pembeli',
                    'value' => $stats['total_buyers'],
                    'description' => 'Akun buyer',
                ],
                [
                    'label' => 'Total Petani',
                    'value' => $stats['total_farmers'],
                    'description' => 'Akun farmer',
                ],
                [
                    'label' => 'Petani Terverifikasi',
                    'value' => $stats['verified_farmers'],
                    'description' => 'Petani yang disetujui',
                ],
                [
                    'label' => 'Menunggu Verifikasi',
                    'value' => $stats['pending_farmers'],
                    'description' => 'Pengajuan petani',
                ],
                [
                    'label' => 'Produk Aktif',
                    'value' => $stats['active_products'],
                    'description' => 'Produk tersedia',
                ],
                [
                    'label' => 'Total Pesanan',
                    'value' => $stats['total_orders'],
                    'description' => 'Semua transaksi pesanan',
                ],
                [
                    'label' => 'Pesanan Pending',
                    'value' => $stats['pending_orders'],
                    'description' => 'Menunggu respons petani',
                ],
            ];
        @endphp

        @foreach ($cards as $card)
            <div class="rounded-2xl border border-border bg-white p-5">
                <p class="text-sm font-medium text-muted">
                    {{ $card['label'] }}
                </p>

                <p class="mt-3 text-2xl font-extrabold text-text md:text-3xl">
                    {{ number_format($card['value'], 0, ',', '.') }}
                </p>

                <p class="mt-2 text-xs text-muted">
                    {{ $card['description'] }}
                </p>
            </div>
        @endforeach

    </div>

    {{-- MAIN CONTENT --}}
    <div class="mt-10 grid gap-8 lg:grid-cols-2">

        {{-- RECENT ORDERS --}}
        <div class="overflow-hidden rounded-2xl border border-border bg-white">

            <div class="border-b border-border p-5">
                <h2 class="font-bold text-text">
                    Pesanan Terbaru
                </h2>

                <p class="mt-1 text-xs text-muted">
                    Aktivitas pesanan marketplace
                </p>
            </div>

            <div class="divide-y divide-border">

                @forelse ($recentOrders as $order)
                    <div class="flex items-center justify-between gap-4 p-5">

                        <div class="min-w-0">
                            <p class="truncate font-semibold text-text">
                                #{{ $order->id }}
                            </p>

                            <p class="mt-1 text-sm text-muted">
                                {{ $order->buyer->name ?? 'Pembeli' }}
                            </p>

                            <p class="mt-1 text-xs text-muted">
                                {{ $order->farmer->farm_name ?? 'Petani' }}
                            </p>
                        </div>

                        <div class="shrink-0 text-right">

                            @php
                                $orderStatusStyles = [
                                    'pending' => 'bg-orange-50 text-orange-700',
                                    'accepted' => 'bg-blue-50 text-blue-700',
                                    'completed' => 'bg-green-50 text-green-700',
                                    'cancelled' => 'bg-gray-100 text-gray-600',
                                    'rejected' => 'bg-red-50 text-red-700',
                                ];
                            @endphp

                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $orderStatusStyles[$order->status] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ ucfirst($order->status) }}
                            </span>

                            <p class="mt-2 text-xs text-muted">
                                {{ $order->created_at->format('d M Y') }}
                            </p>
                        </div>

                    </div>
                @empty
                    <div class="p-8 text-center">
                        <p class="text-sm text-muted">
                            Belum ada pesanan.
                        </p>
                    </div>
                @endforelse

            </div>
        </div>

        {{-- PENDING FARMERS --}}
        <div class="overflow-hidden rounded-2xl border border-border bg-white">

            <div class="flex items-center justify-between border-b border-border p-5">

                <div>
                    <h2 class="font-bold text-text">
                        Pengajuan Verifikasi Petani
                    </h2>

                    <p class="mt-1 text-xs text-muted">
                        Petani yang menunggu pemeriksaan admin
                    </p>
                </div>

                <span class="rounded-full bg-orange-50 px-3 py-1 text-xs font-semibold text-orange-700">
                    {{ $stats['pending_farmers'] }} Pending
                </span>

            </div>

            <div class="divide-y divide-border">

                @forelse ($pendingFarmers as $farmer)
                    <div class="flex items-center justify-between gap-4 p-5">

                        <div class="min-w-0">
                            <p class="truncate font-semibold text-text">
                                {{ $farmer->farm_name }}
                            </p>

                            <p class="mt-1 text-sm text-muted">
                                {{ $farmer->user->name ?? 'Pengguna' }}
                            </p>

                            <p class="mt-1 text-xs text-muted">
                                {{ $farmer->city ?? 'Lokasi tidak tersedia' }}
                            </p>
                        </div>

                        <div class="shrink-0 text-right">
                            <span class="inline-flex rounded-full bg-orange-50 px-3 py-1 text-xs font-semibold text-orange-700">
                                Menunggu
                            </span>

                            <a
                                href="{{ route('admin.farmers.show', $farmer->id) }}"
                                class="mt-2 block text-xs font-semibold text-brand hover:underline"
                            >
                                Periksa Pengajuan →
                            </a>
                        </div>

                    </div>
                @empty
                    <div class="p-8 text-center">
                        <p class="font-semibold text-text">
                            Tidak ada pengajuan baru
                        </p>

                        <p class="mt-1 text-sm text-muted">
                            Semua pengajuan verifikasi sudah diproses.
                        </p>
                    </div>
                @endforelse

            </div>

            <div class="border-t border-border p-5">
                <a
                    href="{{ route('admin.farmers.index') }}"
                    class="btn-primary flex w-full items-center justify-center"
                >
                    Kelola Semua Petani
                </a>
            </div>

        </div>

    </div>

</section>

@endsection
