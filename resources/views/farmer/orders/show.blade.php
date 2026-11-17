
@extends('layouts.public')

@section('title', 'Detail Pesanan - PanenHub')

@section('content')
<div class="min-h-screen bg-[#F8F6EF] py-10">
    <div class="container-main mx-auto px-4">

        <div class="mb-8">
            <a href="{{ route('farmer.orders.index') }}"
               class="text-sm text-[#245C3A] hover:underline">
                ← Kembali ke Pesanan
            </a>

            <div class="mt-4 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <div>
                    <h1 class="text-2xl font-bold text-[#292F2B]">
                        Detail Pesanan
                    </h1>

                    <p class="mt-1 text-sm text-gray-500">
                        {{ $order->order_number }}
                    </p>
                </div>

                @php
                    $statusStyles = [
                        'pending' => 'bg-[#E99A45]/15 text-[#A9651F]',
                        'accepted' => 'bg-blue-50 text-blue-700',
                        'completed' => 'bg-[#A8C5A0]/30 text-[#245C3A]',
                        'rejected' => 'bg-red-50 text-red-700',
                        'cancelled' => 'bg-red-50 text-red-700',
                    ];

                    $statusLabels = [
                        'pending' => 'Menunggu Konfirmasi',
                        'accepted' => 'Diterima',
                        'completed' => 'Selesai',
                        'rejected' => 'Ditolak',
                        'cancelled' => 'Dibatalkan',
                    ];

                    $paymentLabels = [
                        'bank_transfer' => 'Transfer Bank',
                        'cod' => 'COD / Tunai',
                    ];
                @endphp

                <span class="w-fit rounded-full px-4 py-2 text-xs font-semibold {{ $statusStyles[$order->status] ?? 'bg-gray-100 text-gray-600' }}">
                    {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                </span>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-3">

            <div class="space-y-6 lg:col-span-2">

                {{-- ORDER ITEMS --}}
                <section class="rounded-2xl border border-gray-200 bg-white p-6">
                    <h2 class="font-bold text-[#292F2B]">
                        Produk Pesanan
                    </h2>

                    <div class="mt-5 divide-y divide-gray-100">
                        @foreach ($order->items as $item)
                            <div class="flex justify-between gap-4 py-4 first:pt-0 last:pb-0">
                                <div>
                                    <p class="font-semibold text-[#292F2B]">
                                        {{ $item->product_name }}
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ $item->quantity }} {{ $item->product_unit }}
                                        × Rp{{ number_format($item->price, 0, ',', '.') }}
                                    </p>
                                </div>

                                <p class="whitespace-nowrap text-sm font-semibold text-[#292F2B]">
                                    Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </section>

                {{-- BUYER INFORMATION --}}
                <section class="rounded-2xl border border-gray-200 bg-white p-6">
                    <h2 class="font-bold text-[#292F2B]">
                        Informasi Pembeli
                    </h2>

                    <div class="mt-4 space-y-3 text-sm">
                        <div>
                            <p class="text-xs text-gray-400">Nama</p>
                            <p class="mt-1 font-medium text-[#292F2B]">
                                {{ $order->buyer?->name }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400">Nomor Telepon</p>
                            <p class="mt-1 font-medium text-[#292F2B]">
                                {{ $order->recipient_phone ?? $order->buyer?->phone ?? '-' }}
                            </p>
                        </div>
                    </div>
                </section>

                {{-- FULFILLMENT --}}
                <section class="rounded-2xl border border-gray-200 bg-white p-6">
                    <h2 class="font-bold text-[#292F2B]">
                        Informasi Pengambilan
                    </h2>

                    @if ($order->fulfillment_method === 'delivery')
                        <div class="mt-4 space-y-2 text-sm text-gray-600">
                            <p class="font-semibold text-[#292F2B]">
                                {{ $order->recipient_name }}
                            </p>

                            <p>{{ $order->recipient_phone }}</p>

                            <p>
                                {{ $order->address_line }},
                                {{ $order->district }},
                                {{ $order->city }},
                                {{ $order->province }}
                                {{ $order->postal_code }}
                            </p>
                        </div>
                    @else
                        <p class="mt-3 text-sm text-gray-600">
                            Pembeli memilih mengambil produk secara langsung.
                            Silakan koordinasikan lokasi dan waktu pengambilan dengan pembeli.
                        </p>
                    @endif
                </section>

                {{-- NOTES --}}
                @if ($order->notes)
                    <section class="rounded-2xl border border-gray-200 bg-white p-6">
                        <h2 class="font-bold text-[#292F2B]">
                            Catatan Pembeli
                        </h2>

                        <p class="mt-2 whitespace-pre-line text-sm text-gray-600">
                            {{ $order->notes }}
                        </p>
                    </section>
                @endif

                {{-- STATUS HISTORY --}}
                <section class="rounded-2xl border border-gray-200 bg-white p-6">
                    <h2 class="font-bold text-[#292F2B]">
                        Riwayat Status
                    </h2>

                    <div class="mt-5 space-y-4">
                        @forelse ($order->statusHistories->sortByDesc('created_at') as $history)
                            <div class="border-l-2 border-[#A8C5A0] pl-4">
                                <p class="text-sm font-semibold text-[#292F2B]">
                                    {{ ucfirst($history->new_status) }}
                                </p>

                                @if ($history->note)
                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ $history->note }}
                                    </p>
                                @endif

                                <p class="mt-1 text-xs text-gray-400">
                                    {{ $history->created_at->format('d M Y, H:i') }}
                                </p>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">
                                Belum ada perubahan status.
                            </p>
                        @endforelse
                    </div>
                </section>

            </div>

            {{-- SIDEBAR --}}
            <aside class="space-y-6">

                <section class="rounded-2xl border border-gray-200 bg-white p-6">
                    <h2 class="font-bold text-[#292F2B]">
                        Ringkasan Pesanan
                    </h2>

                    <div class="mt-5 space-y-3 text-sm">
                        <div class="flex justify-between gap-3">
                            <span class="text-gray-500">Subtotal</span>
                            <span class="font-medium">
                                Rp{{ number_format($order->subtotal, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="flex justify-between gap-3">
                            <span class="text-gray-500">Biaya pengiriman</span>
                            <span class="font-medium">
                                {{ $order->delivery_fee > 0
                                    ? 'Rp' . number_format($order->delivery_fee, 0, ',', '.')
                                    : 'Dikoordinasikan' }}
                            </span>
                        </div>

                        <div class="border-t border-gray-100 pt-3">
                            <div class="flex justify-between gap-3">
                                <span class="font-semibold text-[#292F2B]">Total</span>
                                <span class="font-bold text-[#245C3A]">
                                    Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </section>

               
<section class="rounded-2xl border border-gray-200 bg-white p-6">
    <h2 class="font-bold text-[#292F2B]">
        Pembayaran
    </h2>

    @if ($order->payment)
        @php
            $paymentStatusStyles = [
                'pending' => 'bg-[#E99A45]/15 text-[#A9651F]',
                'confirmed' => 'bg-[#A8C5A0]/30 text-[#245C3A]',
                'rejected' => 'bg-red-50 text-red-700',
            ];

            $paymentStatusLabels = [
                'pending' => 'Menunggu Konfirmasi',
                'confirmed' => 'Pembayaran Dikonfirmasi',
                'rejected' => 'Bukti Pembayaran Ditolak',
            ];
        @endphp

        <div class="mt-4 space-y-4 text-sm">
            <div>
                <p class="text-xs text-gray-400">Metode Pembayaran</p>
                <p class="mt-1 font-medium text-[#292F2B]">
                    {{ $order->payment->payment_method === 'bank_transfer' ? 'Transfer Bank' : 'COD / Tunai' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-400">Status Pembayaran</p>

                <span class="mt-2 inline-flex rounded-full px-3 py-1.5 text-xs font-semibold {{ $paymentStatusStyles[$order->payment->status] ?? 'bg-gray-100 text-gray-600' }}">
                    {{ $paymentStatusLabels[$order->payment->status] ?? ucfirst($order->payment->status) }}
                </span>
            </div>

          @if ($order->payment?->proof_path)
    <a
        href="{{ route('payments.proof.show', $order->payment->id) }}"
        class="text-sm font-medium text-green-700 hover:underline"
    >
        Lihat Bukti Pembayaran
    </a>
@endif

            @if ($order->payment->rejection_reason)
                <div class="rounded-xl bg-red-50 p-4 text-red-700">
                    <p class="font-semibold">Alasan penolakan</p>
                    <p class="mt-1">{{ $order->payment->rejection_reason }}</p>
                </div>
            @endif

            @if ($order->status === 'accepted' && $order->payment->status !== 'confirmed')
                @if ($order->payment->payment_method === 'cod')
                    <div class="rounded-xl bg-[#A8C5A0]/20 p-4 text-sm text-[#245C3A]">
                        Konfirmasikan setelah uang tunai benar-benar diterima dari pembeli.
                    </div>

                    <form
                        action="{{ route('farmer.orders.payment.confirm', $order->id) }}"
                        method="POST"
                        onsubmit="return confirm('Apakah uang tunai sudah benar-benar diterima?');"
                    >
                        @csrf

                        <button
                            type="submit"
                            class="w-full rounded-xl bg-[#245C3A] px-4 py-3 font-semibold text-white hover:bg-[#1d4b30]"
                        >
                            Konfirmasi Pembayaran COD
                        </button>
                    </form>

                @elseif ($order->payment->payment_method === 'bank_transfer')
                    @if ($order->payment->proof_path)
                        <form
                            action="{{ route('farmer.orders.payment.confirm', $order->id) }}"
                            method="POST"
                            onsubmit="return confirm('Apakah bukti transfer sudah benar dan dana sudah diterima?');"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="w-full rounded-xl bg-[#245C3A] px-4 py-3 font-semibold text-white hover:bg-[#1d4b30]"
                            >
                                Konfirmasi Transfer
                            </button>
                        </form>

                        <form
                            action="{{ route('farmer.orders.payment.reject', $order->id) }}"
                            method="POST"
                            class="mt-4 space-y-3"
                        >
                            @csrf

                            <label for="rejection_reason" class="block font-medium text-[#292F2B]">
                                Alasan Penolakan Bukti Transfer
                            </label>

                            <textarea
                                name="rejection_reason"
                                id="rejection_reason"
                                rows="3"
                                maxlength="1000"
                                required
                                placeholder="Contoh: Nominal transfer tidak sesuai."
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-[#245C3A] focus:outline-none"
                            >{{ old('rejection_reason') }}</textarea>

                            <button
                                type="submit"
                                class="w-full rounded-xl border border-red-200 px-4 py-3 font-semibold text-red-600 hover:bg-red-50"
                            >
                                Tolak Bukti Transfer
                            </button>
                        </form>
                    @else
                        <p class="rounded-xl bg-amber-50 p-4 text-sm text-amber-800">
                            Pembeli belum mengunggah bukti transfer.
                        </p>
                    @endif
                @endif
            @else
                <div class="rounded-xl bg-[#A8C5A0]/20 p-4 text-sm text-[#245C3A]">
                    Pembayaran sudah dikonfirmasi atau pesanan belum dapat diproses.
                </div>
            @endif
        </div>
    @else
        <p class="mt-3 text-sm text-gray-500">
            Informasi pembayaran belum tersedia.
        </p>
    @endif
</section>


                {{-- ACTIONS --}}
                @if ($order->status === 'pending')
                    <section class="rounded-2xl border border-gray-200 bg-white p-6">
                        <h2 class="font-bold text-[#292F2B]">
                            Tindakan Pesanan
                        </h2>

                        <p class="mt-2 text-sm leading-relaxed text-gray-500">
                            Pastikan stok semua produk mencukupi sebelum menerima pesanan.
                        </p>

                        <form
                            action="{{ route('farmer.orders.accept', $order->id) }}"
                            method="POST"
                            class="mt-5"
                            onsubmit="return confirm('Terima pesanan ini? Stok produk akan langsung dikurangi.');"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="w-full rounded-xl bg-[#245C3A] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#1d4b30]"
                            >
                                Terima Pesanan
                            </button>
                        </form>

                        <form
                            action="{{ route('farmer.orders.reject', $order->id) }}"
                            method="POST"
                            class="mt-4 space-y-3"
                            onsubmit="return confirm('Yakin ingin menolak pesanan ini?');"
                        >
                            @csrf

                            <label for="note" class="block text-sm font-medium text-[#292F2B]">
                                Alasan Penolakan
                            </label>

                            <textarea
                                name="note"
                                id="note"
                                rows="3"
                                required
                                maxlength="1000"
                                placeholder="Contoh: Stok produk sedang habis."
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-[#245C3A] focus:outline-none"
                            >{{ old('note') }}</textarea>

                            <button
                                type="submit"
                                class="w-full rounded-xl border border-red-200 px-4 py-3 text-sm font-semibold text-red-600 transition hover:bg-red-50"
                            >
                                Tolak Pesanan
                            </button>
                        </form>
                    </section>
                @endif

            </aside>
        </div>
    </div>
</div>
@endsection
