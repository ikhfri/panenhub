
@extends('layouts.public')

@section('title', 'Verifikasi Petani — PanenHub')

@section('content')
<section class="container-main py-8 md:py-12">

    <div class="mb-8">
        <a href="{{ route('admin.dashboard') }}"
            class="text-sm font-medium text-brand hover:underline">
            ← Kembali ke Dashboard
        </a>

        <h1 class="mt-4 text-2xl font-extrabold text-text md:text-3xl">
            Verifikasi Petani
        </h1>

        <p class="mt-2 text-sm text-muted">
            Periksa dan kelola pengajuan verifikasi petani PanenHub.
        </p>
    </div>

    @if (session('success'))
        <div class="mb-5 rounded-xl bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-5 rounded-xl bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="mb-6 flex flex-wrap gap-2">
        @foreach ([
            'pending' => 'Menunggu',
            'verified' => 'Terverifikasi',
            'rejected' => 'Ditolak',
        ] as $key => $label)
            <a
                href="{{ route('admin.farmers.index', ['status' => $key]) }}"
                class="rounded-xl border px-4 py-2.5 text-sm font-semibold transition
                    {{ $status === $key
                        ? 'border-brand bg-brand text-white'
                        : 'border-border bg-white text-muted hover:border-brand hover:text-brand' }}"
            >
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="overflow-hidden rounded-2xl border border-border bg-white">

        <div class="overflow-x-auto">
            <table class="w-full min-w-[650px] text-left text-sm">
                <thead class="border-b border-border bg-[#F8F6EF]">
                    <tr>
                        <th class="px-5 py-4 font-semibold text-text">Petani</th>
                        <th class="px-5 py-4 font-semibold text-text">Lokasi</th>
                        <th class="px-5 py-4 font-semibold text-text">Tanggal Daftar</th>
                        <th class="px-5 py-4 font-semibold text-text">Status</th>
                        <th class="px-5 py-4 text-right font-semibold text-text">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-border">
                    @forelse ($farmers as $farmer)
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-bold text-text">
                                    {{ $farmer->farm_name }}
                                </p>
                                <p class="mt-1 text-xs text-muted">
                                    {{ $farmer->user->name ?? 'Pengguna' }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-muted">
                                {{ $farmer->city ?? '-' }}
                                @if ($farmer->province)
                                    , {{ $farmer->province }}
                                @endif
                            </td>

                            <td class="px-5 py-4 text-muted">
                                {{ $farmer->created_at->format('d M Y') }}
                            </td>

                            <td class="px-5 py-4">
                                @php
                                    $statusStyles = [
                                        'pending' => 'bg-orange-50 text-orange-700',
                                        'verified' => 'bg-green-50 text-green-700',
                                        'rejected' => 'bg-red-50 text-red-700',
                                    ];
                                @endphp

                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusStyles[$farmer->verification_status] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ ucfirst($farmer->verification_status) }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-right">
                                <a
                                    href="{{ route('admin.farmers.show', $farmer->id) }}"
                                    class="font-semibold text-brand hover:underline"
                                >
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center">
                                <p class="font-semibold text-text">
                                    Tidak ada data petani
                                </p>
                                <p class="mt-1 text-sm text-muted">
                                    Belum ada pengajuan pada kategori ini.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-border p-5">
            {{ $farmers->links() }}
        </div>
    </div>

</section>
@endsection
