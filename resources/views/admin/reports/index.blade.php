
@extends('layouts.public')

@section('content')
<div class="min-h-screen bg-[#F8F6EF] px-4 py-8 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl">

        <div class="mb-8">
            <h1 class="text-2xl font-bold text-[#292F2B]">
                Laporan dan Pengaduan
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Kelola laporan yang dikirimkan oleh pengguna PanenHub.
            </p>
        </div>

        @if (session('success'))
            <div class="mb-5 rounded-xl bg-green-100 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 rounded-xl bg-red-100 px-4 py-3 text-sm text-red-800">
                {{ session('error') }}
            </div>
        @endif

        {{-- STATISTIK --}}
        <div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-5">
            @foreach ([
                ['Total Laporan', $stats['total'], 'text-[#292F2B]'],
                ['Menunggu', $stats['pending'], 'text-orange-600'],
                ['Diproses', $stats['reviewing'], 'text-blue-600'],
                ['Selesai', $stats['resolved'], 'text-green-700'],
                ['Ditolak', $stats['rejected'], 'text-red-600'],
            ] as [$label, $value, $color])
                <div class="rounded-2xl border border-gray-200 bg-white p-5">
                    <p class="text-sm text-gray-500">{{ $label }}</p>
                    <p class="mt-2 text-2xl font-bold {{ $color }}">
                        {{ $value }}
                    </p>
                </div>
            @endforeach
        </div>

        {{-- FILTER --}}
        <form method="GET"
              action="{{ route('admin.reports.index') }}"
              class="mb-6 rounded-2xl border border-gray-200 bg-white p-5">

            <div class="grid gap-4 md:grid-cols-4">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari pelapor atau alasan..."
                    class="rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-[#245C3A]"
                >

                <select name="status"
                        class="rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-[#245C3A]">
                    <option value="">Semua Status</option>
                    <option value="pending" @selected(request('status') === 'pending')>Menunggu</option>
                    <option value="reviewing" @selected(request('status') === 'reviewing')>Diproses</option>
                    <option value="resolved" @selected(request('status') === 'resolved')>Selesai</option>
                    <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
                </select>

                <select name="target_type"
                        class="rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-[#245C3A]">
                    <option value="">Semua Objek</option>
                    <option value="product" @selected(request('target_type') === 'product')>Produk</option>
                    <option value="user" @selected(request('target_type') === 'user')>Pengguna</option>
                    <option value="order" @selected(request('target_type') === 'order')>Pesanan</option>
                </select>

                <div class="flex gap-2">
                    <button type="submit"
                            class="flex-1 rounded-xl bg-[#245C3A] px-4 py-3 text-sm font-semibold text-white hover:bg-[#19482C]">
                        Filter
                    </button>

                    <a href="{{ route('admin.reports.index') }}"
                       class="rounded-xl border border-gray-300 px-4 py-3 text-sm font-semibold text-gray-600 hover:bg-gray-50">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        {{-- DAFTAR LAPORAN --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Pelapor</th>
                            <th class="px-6 py-4 font-semibold">Objek</th>
                            <th class="px-6 py-4 font-semibold">Alasan</th>
                            <th class="px-6 py-4 font-semibold">Tanggal</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                            <th class="px-6 py-4 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($reports as $report)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-[#292F2B]">
                                        {{ $report->reporter?->name ?? 'Pengguna tidak tersedia' }}
                                    </p>
                                    <p class="mt-1 text-xs text-gray-500">
                                        {{ $report->reporter?->email ?? '-' }}
                                    </p>
                                </td>

                                <td class="px-6 py-4 text-gray-700">
                                    {{ ucfirst($report->target_type) }}
                                    <p class="mt-1 text-xs text-gray-400">
                                        ID: {{ $report->target_id }}
                                    </p>
                                </td>

                                <td class="px-6 py-4 text-gray-700">
                                    {{ $report->reason }}
                                </td>

                                <td class="px-6 py-4 text-gray-500">
                                    {{ $report->created_at->format('d M Y, H:i') }}
                                </td>

                                <td class="px-6 py-4">
                                    @php
                                        $statusColors = [
                                            'pending' => 'bg-orange-100 text-orange-700',
                                            'reviewing' => 'bg-blue-100 text-blue-700',
                                            'resolved' => 'bg-green-100 text-green-700',
                                            'rejected' => 'bg-red-100 text-red-700',
                                        ];

                                        $statusLabels = [
                                            'pending' => 'Menunggu',
                                            'reviewing' => 'Diproses',
                                            'resolved' => 'Selesai',
                                            'rejected' => 'Ditolak',
                                        ];
                                    @endphp

                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusColors[$report->status] ?? 'bg-gray-100 text-gray-600' }}">
                                        {{ $statusLabels[$report->status] ?? ucfirst($report->status) }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.reports.show', $report) }}"
                                       class="font-semibold text-[#245C3A] hover:underline">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    Belum ada laporan yang masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-100 px-6 py-4">
                {{ $reports->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
