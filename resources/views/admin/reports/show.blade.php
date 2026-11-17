
@extends('layouts.public')

@section('content')
<div class="min-h-screen bg-[#F8F6EF] px-4 py-8 sm:px-6">
    <div class="mx-auto max-w-5xl">

        <a href="{{ route('admin.reports.index') }}"
           class="text-sm font-medium text-[#245C3A] hover:underline">
            ← Kembali ke daftar laporan
        </a>

        <div class="mb-6 mt-5">
            <h1 class="text-2xl font-bold text-[#292F2B]">
                Detail Laporan
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Periksa laporan dan tentukan tindak lanjutnya.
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

        @if ($errors->any())
            <div class="mb-5 rounded-xl bg-red-100 px-4 py-3 text-sm text-red-800">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-3">

            <div class="space-y-6 lg:col-span-2">

                {{-- INFORMASI LAPORAN --}}
                <div class="rounded-2xl border border-gray-200 bg-white p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="text-sm text-gray-500">Nomor Laporan</p>
                            <h2 class="mt-1 text-xl font-bold text-[#292F2B]">
                                #{{ $report->id }}
                            </h2>
                        </div>

                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">
                            {{ ucfirst($report->status) }}
                        </span>
                    </div>

                    <div class="mt-6 space-y-5">
                        <div>
                            <p class="text-xs font-medium text-gray-500">Alasan Laporan</p>
                            <p class="mt-1 font-semibold text-[#292F2B]">
                                {{ $report->reason }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-gray-500">Deskripsi</p>
                            <p class="mt-2 whitespace-pre-line text-sm leading-7 text-gray-700">
                                {{ $report->description ?: 'Tidak ada deskripsi tambahan.' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-gray-500">Objek yang Dilaporkan</p>
                            <p class="mt-1 font-semibold text-[#292F2B]">
                                {{ ucfirst($report->target_type) }}
                                #{{ $report->target_id }}
                            </p>

                            @if ($report->target)
                                <p class="mt-1 text-sm text-gray-600">
                                    @if ($report->target_type === 'product')
                                        {{ $report->target->name ?? 'Produk tidak tersedia' }}
                                    @elseif ($report->target_type === 'user')
                                        {{ $report->target->name ?? 'Pengguna tidak tersedia' }}
                                    @elseif ($report->target_type === 'order')
                                        Pesanan #{{ $report->target->id }}
                                    @endif
                                </p>
                            @else
                                <p class="mt-1 text-sm text-gray-500">
                                    Objek sudah tidak tersedia.
                                </p>
                            @endif
                        </div>

                        @if ($report->order_id)
                            <div>
                                <p class="text-xs font-medium text-gray-500">Pesanan Terkait</p>
                                <p class="mt-1 text-sm font-semibold text-[#292F2B]">
                                    #{{ $report->order_id }}
                                </p>
                            </div>
                        @endif

                        <div>
                            <p class="text-xs font-medium text-gray-500">Tanggal Laporan</p>
                            <p class="mt-1 text-sm text-gray-700">
                                {{ $report->created_at->format('d F Y, H:i') }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- INFORMASI PELAPOR --}}
                <div class="rounded-2xl border border-gray-200 bg-white p-6">
                    <h3 class="font-semibold text-[#292F2B]">
                        Informasi Pelapor
                    </h3>

                    <div class="mt-4 space-y-3 text-sm">
                        <div class="flex justify-between gap-4">
                            <span class="text-gray-500">Nama</span>
                            <span class="text-right font-medium text-gray-800">
                                {{ $report->reporter?->name ?? '-' }}
                            </span>
                        </div>

                        <div class="flex justify-between gap-4">
                            <span class="text-gray-500">Email</span>
                            <span class="text-right font-medium text-gray-800">
                                {{ $report->reporter?->email ?? '-' }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- CATATAN KEPUTUSAN --}}
                @if ($report->resolution_note)
                    <div class="rounded-2xl border border-gray-200 bg-white p-6">
                        <h3 class="font-semibold text-[#292F2B]">
                            Catatan Penanganan
                        </h3>

                        <p class="mt-3 whitespace-pre-line text-sm leading-7 text-gray-700">
                            {{ $report->resolution_note }}
                        </p>

                        <p class="mt-3 text-xs text-gray-500">
                            Ditangani oleh {{ $report->handler?->name ?? 'Admin tidak tersedia' }}
                        </p>

                        @if ($report->resolved_at)
                            <p class="mt-1 text-xs text-gray-500">
                                Diselesaikan pada {{ $report->resolved_at->format('d F Y, H:i') }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>

            {{-- FORM TINDAKAN --}}
            <div>
                <div class="rounded-2xl border border-gray-200 bg-white p-6">
                    <h3 class="font-semibold text-[#292F2B]">
                        Tindakan Admin
                    </h3>

                    @if (in_array($report->status, ['resolved', 'rejected']))
                        <div class="mt-4 rounded-xl bg-gray-50 p-4">
                            <p class="text-sm font-medium text-gray-700">
                                Laporan sudah selesai ditangani.
                            </p>
                            <p class="mt-1 text-xs text-gray-500">
                                Keputusan akhir tidak dapat diubah melalui halaman ini.
                            </p>
                        </div>
                    @else
                        <form action="{{ route('admin.reports.update-status', $report) }}"
                              method="POST"
                              class="mt-5 space-y-5">
                            @csrf
                            @method('PATCH')

                            <div>
                                <label for="status"
                                       class="mb-2 block text-sm font-semibold text-gray-700">
                                    Status Laporan
                                </label>

                                <select id="status"
                                        name="status"
                                        required
                                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-[#245C3A]">
                                    @if ($report->status === 'pending')
                                        <option value="reviewing">Sedang Diproses</option>
                                    @endif

                                    <option value="resolved">Selesaikan Laporan</option>
                                    <option value="rejected">Tolak Laporan</option>
                                </select>
                            </div>

                            <div>
                                <label for="resolution_note"
                                       class="mb-2 block text-sm font-semibold text-gray-700">
                                    Catatan Admin
                                </label>

                                <textarea id="resolution_note"
                                          name="resolution_note"
                                          rows="5"
                                          required
                                          maxlength="2000"
                                          placeholder="Tuliskan hasil pemeriksaan dan alasan keputusan..."
                                          class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-[#245C3A]">{{ old('resolution_note') }}</textarea>
                            </div>

                            <button type="submit"
                                    onclick="return confirm('Yakin ingin memperbarui status laporan ini?')"
                                    class="w-full rounded-xl bg-[#245C3A] px-4 py-3 text-sm font-semibold text-white hover:bg-[#19482C]">
                                Simpan Tindakan
                            </button>
                        </form>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
