
@extends('layouts.public')

@section('title', 'Detail Pesanan - PanenHub')

@section('content')
<div class="min-h-screen bg-[#F8F6EF] py-10">
    <div class="container-main mx-auto px-4">

        {{-- HEADER --}}
        <div class="mb-8">
            <a href="{{ route('buyer.orders.index') }}"
               class="text-sm text-[#245C3A] hover:underline">
                ← Kembali ke Pesanan Saya
            </a>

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
                    'bank_transfer' => 'Transfer Bank',
                    'cod' => 'COD / Tunai',
                ];

                $paymentStatusLabels = [
                    'pending' => 'Menunggu Konfirmasi',
                    'confirmed' => 'Pembayaran Dikonfirmasi',
                    'rejected' => 'Bukti Pembayaran Ditolak',
                ];

                $whatsapp = preg_replace(
                    '/\D/',
                    '',
                    $order->farmer?->whatsapp_number ?? ''
                );

                if (str_starts_with($whatsapp, '0')) {
                    $whatsapp = '62' . substr($whatsapp, 1);
                }
            @endphp

            <div class="mt-4 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <div>
                    <h1 class="text-2xl font-bold text-[#292F2B]">
                        Detail Pesanan
                    </h1>

                    <p class="mt-1 text-sm text-gray-500">
                        {{ $order->order_number }}
                    </p>
                </div>

                <span class="w-fit rounded-full px-4 py-2 text-xs font-semibold {{ $statusStyles[$order->status] ?? 'bg-gray-100 text-gray-600' }}">
                    {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                </span>
            </div>
        </div>

        {{-- NOTIFICATIONS --}}
        @if (session('success'))
            <div class="mb-6 rounded-xl bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-xl bg-red-50 p-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->has('order'))
            <div class="mb-6 rounded-xl bg-red-50 p-4 text-sm text-red-700">
                {{ $errors->first('order') }}
            </div>
        @endif

        @if ($errors->has('review'))
            <div class="mb-6 rounded-xl bg-red-50 p-4 text-sm text-red-700">
                {{ $errors->first('review') }}
            </div>
        @endif

        @if ($errors->has('proof'))
            <div class="mb-6 rounded-xl bg-red-50 p-4 text-sm text-red-700">
                {{ $errors->first('proof') }}
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-3">

            {{-- MAIN CONTENT --}}
            <div class="space-y-6 lg:col-span-2">

                {{-- PRODUCTS --}}
                <section class="rounded-2xl border border-gray-200 bg-white p-6">
                    <h2 class="font-bold text-[#292F2B]">
                        Produk yang Dipesan
                    </h2>

                    <div class="mt-5 divide-y divide-gray-100">
                        @foreach ($order->items as $item)
                            <div class="py-5 first:pt-0 last:pb-0">

                                <div class="flex justify-between gap-4">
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

                                {{-- PRODUCT REVIEW --}}
                                @if ($order->status === 'completed')
                                    <div class="mt-4">
                                        @if ($item->review)
                                            <div class="rounded-xl bg-[#A8C5A0]/20 p-4">
                                                <p class="text-sm font-semibold text-[#245C3A]">
                                                    Ulasan kamu
                                                </p>

                                                <p class="mt-2 text-lg text-[#E99A45]">
                                                    {{ str_repeat('★', $item->review->rating) }}{{ str_repeat('☆', 5 - $item->review->rating) }}
                                                </p>

                                                @if ($item->review->comment)
                                                    <p class="mt-1 text-sm text-gray-600">
                                                        {{ $item->review->comment }}
                                                    </p>
                                                @endif
                                            </div>
                                        @else
                                            <form
                                                action="{{ route('buyer.orders.items.review.store', [
                                                    'order' => $order->id,
                                                    'item' => $item->id,
                                                ]) }}"
                                                method="POST"
                                                class="rounded-xl border border-gray-200 p-4"
                                            >
                                                @csrf

                                                <h3 class="text-sm font-semibold text-[#292F2B]">
                                                    Berikan Ulasan
                                                </h3>

                                                <label for="rating-{{ $item->id }}"
                                                       class="mt-3 block text-sm text-gray-600">
                                                    Rating produk
                                                </label>

                                                <select
                                                    name="rating"
                                                    id="rating-{{ $item->id }}"
                                                    required
                                                    class="mt-2 w-full rounded-xl border border-gray-300 px-3 py-2 text-sm"
                                                >
                                                    <option value="">Pilih rating</option>
                                                    <option value="5">★★★★★ - Sangat baik</option>
                                                    <option value="4">★★★★ - Baik</option>
                                                    <option value="3">★★★ - Cukup</option>
                                                    <option value="2">★★ - Kurang</option>
                                                    <option value="1">★ - Buruk</option>
                                                </select>

                                                <label for="comment-{{ $item->id }}"
                                                       class="mt-3 block text-sm text-gray-600">
                                                    Ulasan (opsional)
                                                </label>

                                                <textarea
                                                    name="comment"
                                                    id="comment-{{ $item->id }}"
                                                    rows="3"
                                                    maxlength="1000"
                                                    placeholder="Ceritakan pengalaman kamu..."
                                                    class="mt-2 w-full rounded-xl border border-gray-300 px-3 py-2 text-sm"
                                                ></textarea>

                                                <button
                                                    type="submit"
                                                    class="mt-3 rounded-xl bg-[#245C3A] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#1d4b30]"
                                                >
                                                    Kirim Ulasan
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @endif

                            </div>
                        @endforeach
                    </div>
                </section>

                {{-- FARMER INFORMATION --}}
                <section class="rounded-2xl border border-gray-200 bg-white p-6">
                    <h2 class="font-bold text-[#292F2B]">
                        Informasi Petani
                    </h2>

                    <p class="mt-3 font-semibold text-[#292F2B]">
                        {{ $order->farmer?->farm_name ?? 'Petani' }}
                    </p>

                    @if ($order->status === 'accepted' && $whatsapp)
                        <a
                            href="https://wa.me/{{ $whatsapp }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-4 inline-flex rounded-xl bg-[#245C3A] px-4 py-3 text-sm font-semibold text-white hover:bg-[#1d4b30]"
                        >
                            Hubungi Petani via WhatsApp
                        </a>
                    @elseif ($order->status === 'pending')
                        <p class="mt-2 text-sm text-gray-500">
                            Kontak petani akan tersedia setelah pesanan diterima.
                        </p>
                    @else
                        <p class="mt-2 text-sm text-gray-500">
                            Kontak WhatsApp petani tidak tersedia untuk pesanan ini.
                        </p>
                    @endif
                </section>

                {{-- DELIVERY ADDRESS --}}
                @if ($order->fulfillment_method === 'delivery')
                    <section class="rounded-2xl border border-gray-200 bg-white p-6">
                        <h2 class="font-bold text-[#292F2B]">
                            Alamat Penerima
                        </h2>

                        <div class="mt-4 space-y-1 text-sm text-gray-600">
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
                    </section>
                @else
                    <section class="rounded-2xl border border-gray-200 bg-white p-6">
                        <h2 class="font-bold text-[#292F2B]">
                            Metode Pengambilan
                        </h2>

                        <p class="mt-2 text-sm text-gray-600">
                            Ambil sendiri. Lokasi dan waktu pengambilan disepakati langsung dengan petani.
                        </p>
                    </section>
                @endif

                {{-- ORDER NOTES --}}
                @if ($order->notes)
                    <section class="rounded-2xl border border-gray-200 bg-white p-6">
                        <h2 class="font-bold text-[#292F2B]">
                            Catatan Pesanan
                        </h2>

                        <p class="mt-2 whitespace-pre-line text-sm text-gray-600">
                            {{ $order->notes }}
                        </p>
                    </section>
                @endif

            </div>

            {{-- SIDEBAR --}}
            <aside class="h-fit space-y-6">

                {{-- ORDER SUMMARY --}}
                <section class="rounded-2xl border border-gray-200 bg-white p-6">
                    <h2 class="font-bold text-[#292F2B]">
                        Ringkasan Pembayaran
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

                {{-- PAYMENT INFORMATION --}}
                <section class="rounded-2xl border border-gray-200 bg-white p-6">
                    <h2 class="font-bold text-[#292F2B]">
                        Informasi Pembayaran
                    </h2>

                    @if ($order->payment)
                        <div class="mt-4 space-y-4 text-sm">

                            <div>
                                <p class="text-xs text-gray-400">
                                    Metode Pembayaran
                                </p>

                                <p class="mt-1 font-medium text-[#292F2B]">
                                    {{ $paymentLabels[$order->payment->payment_method] ?? '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-400">
                                    Status Pembayaran
                                </p>

                                <p class="mt-1 font-medium text-[#292F2B]">
                                    {{ $paymentStatusLabels[$order->payment->status] ?? 'Belum tersedia' }}
                                </p>
                            </div>

                            {{-- BANK TRANSFER --}}
                            @if ($order->payment->payment_method === 'bank_transfer')

                                @if ($order->status === 'accepted')
                                    <div class="rounded-xl bg-amber-50 p-4 text-sm text-amber-800">
                                        Hubungi petani melalui WhatsApp untuk mendapatkan informasi rekening pembayaran. Setelah transfer, unggah bukti pembayaran di bawah ini.
                                    </div>

                                    @if ($order->payment->proof_path)
                                        <div class="rounded-xl border border-gray-200 p-4">
                                            <p class="font-medium text-[#292F2B]">
                                                Bukti Transfer
                                            </p>

                                            <a
                                                href="{{ route('payments.proof.show', $order->payment->id) }}"
                                                class="mt-2 inline-block font-semibold text-[#245C3A] hover:underline"
                                            >
                                                Lihat Bukti Pembayaran
                                            </a>

                                            @if ($order->payment->status === 'rejected')
                                                <div class="mt-3 rounded-lg bg-red-50 p-3 text-sm text-red-700">
                                                    <p class="font-semibold">
                                                        Bukti pembayaran ditolak
                                                    </p>

                                                    <p class="mt-1">
                                                        {{ $order->payment->rejection_reason ?? 'Silakan unggah bukti pembayaran yang benar.' }}
                                                    </p>
                                                </div>
                                            @endif
                                        </div>
                                    @endif

                                    @if ($order->payment->status !== 'confirmed')
                                        <form
                                            action="{{ route('buyer.orders.payment.proof.store', $order->id) }}"
                                            method="POST"
                                            enctype="multipart/form-data"
                                            class="space-y-4"
                                        >
                                            @csrf

                                            <div>
                                                <label for="proof"
                                                       class="mb-2 block font-medium text-[#292F2B]">
                                                    {{ $order->payment->status === 'rejected'
                                                        ? 'Unggah Ulang Bukti Transfer'
                                                        : 'Unggah Bukti Transfer' }}
                                                </label>

                                                <input
                                                    type="file"
                                                    name="proof"
                                                    id="proof"
                                                    accept=".jpg,.jpeg,.png,.webp,.pdf"
                                                    required
                                                    class="block w-full rounded-xl border border-gray-300 p-3 text-sm"
                                                >

                                                <p class="mt-2 text-xs text-gray-400">
                                                    JPG, JPEG, PNG, WEBP, atau PDF. Maksimal 5 MB.
                                                </p>
                                            </div>

                                            <button
                                                type="submit"
                                                class="w-full rounded-xl bg-[#245C3A] px-4 py-3 font-semibold text-white transition hover:bg-[#1d4b30]"
                                            >
                                                Kirim Bukti Pembayaran
                                            </button>
                                        </form>
                                    @else
                                        <div class="rounded-xl bg-green-50 p-4 text-sm text-green-700">
                                            Pembayaran sudah dikonfirmasi oleh petani.
                                        </div>
                                    @endif

                                @else
                                    <p class="rounded-xl bg-gray-50 p-4 text-sm text-gray-500">
                                        Kamu dapat mengunggah bukti transfer setelah petani menerima pesanan.
                                    </p>
                                @endif

                            {{-- COD --}}
                            @elseif ($order->payment->payment_method === 'cod')
                                <p class="rounded-xl bg-gray-50 p-4 text-sm text-gray-600">
                                    Pembayaran dilakukan secara langsung kepada petani. Konfirmasi pembayaran akan dilakukan oleh petani.
                                </p>
                            @endif

                        </div>
                    @else
                        <p class="mt-4 text-sm text-gray-500">
                            Informasi pembayaran belum tersedia.
                        </p>
                    @endif
                </section>

                {{-- BUYER CONFIRMATION --}}
                @if ($order->status === 'accepted')
                    <section class="rounded-2xl border border-[#A8C5A0] bg-white p-6">
                        <h2 class="font-bold text-[#292F2B]">
                            Konfirmasi Penerimaan
                        </h2>

                        @if ($order->payment?->status === 'confirmed')
                            <p class="mt-2 text-sm text-gray-600">
                                Pastikan produk sudah kamu terima atau sudah kamu ambil dari petani. Setelah dikonfirmasi, pesanan akan berstatus selesai.
                            </p>

                            <form
                                action="{{ route('buyer.orders.complete', $order->id) }}"
                                method="POST"
                                class="mt-4"
                                onsubmit="return confirm('Apakah kamu yakin sudah menerima pesanan ini?')"
                            >
                                @csrf

                                <button
                                    type="submit"
                                    class="w-full rounded-xl bg-[#245C3A] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#1d4b30]"
                                >
                                    Pesanan Diterima
                                </button>
                            </form>
                        @else
                            <p class="mt-2 text-sm text-amber-700">
                                Tombol konfirmasi akan tersedia setelah petani mengonfirmasi pembayaran.
                            </p>
                        @endif
                    </section>
                @endif

                {{-- COMPLETED --}}
                @if ($order->status === 'completed')
                    <section class="rounded-2xl border border-[#A8C5A0] bg-[#A8C5A0]/15 p-6">
                        <h2 class="font-bold text-[#245C3A]">
                            Pesanan Selesai
                        </h2>

                        <p class="mt-2 text-sm text-[#245C3A]">
                            Pesanan ini sudah kamu konfirmasi diterima. Terima kasih telah menggunakan PanenHub!
                        </p>
                    </section>
                @endif

                {{-- ORDER INFORMATION --}}
                <section class="rounded-2xl border border-gray-200 bg-white p-6">
                    <h2 class="font-bold text-[#292F2B]">
                        Informasi Pesanan
                    </h2>

                    <div class="mt-4 space-y-3 text-sm">
                        <div>
                            <p class="text-xs text-gray-400">
                                Nomor Pesanan
                            </p>

                            <p class="mt-1 font-medium text-[#292F2B]">
                                {{ $order->order_number }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400">
                                Tanggal Pesanan
                            </p>

                            <p class="mt-1 font-medium text-[#292F2B]">
                                {{ $order->created_at->format('d M Y, H:i') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400">
                                Metode Pengambilan
                            </p>

                            <p class="mt-1 font-medium text-[#292F2B]">
                                {{ $order->fulfillment_method === 'delivery' ? 'Diantar' : 'Ambil Sendiri' }}
                            </p>
                        </div>
                    </div>
                </section>

            </aside>
        </div>
    </div>
</div>
@endsection
