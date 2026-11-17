@extends('layouts.public')

@section('title', 'Checkout - PanenHub')

@section('content')
<div class="min-h-screen bg-[#F8F6EF] py-10">
    <div class="container-main mx-auto px-4">

        <div class="mb-8">
            <a href="{{ route('buyer.cart.index') }}"
               class="text-sm text-[#245C3A] hover:underline">
                ← Kembali ke keranjang
            </a>

            <h1 class="mt-3 text-2xl font-bold text-[#292F2B]">
                Checkout
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Periksa pesanan dan tentukan metode pembayaran.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('buyer.checkout.store') }}" method="POST">
            @csrf

            <div class="grid gap-8 lg:grid-cols-3">

                {{-- FORM CHECKOUT --}}
                <div class="space-y-6 lg:col-span-2">

                    {{-- METODE PEMENUHAN --}}
                    <section class="rounded-2xl border border-gray-200 bg-white p-6">
                        <h2 class="mb-4 font-semibold text-[#292F2B]">
                            Metode Pengambilan
                        </h2>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <label class="flex cursor-pointer gap-3 rounded-xl border border-gray-200 p-4">
                                <input
                                    type="radio"
                                    name="fulfillment_method"
                                    value="delivery"
                                    class="mt-1 accent-[#245C3A]"
                                    {{ old('fulfillment_method', 'delivery') === 'delivery' ? 'checked' : '' }}
                                >

                                <div>
                                    <p class="font-medium text-[#292F2B]">
                                        Diantar
                                    </p>
                                    <p class="mt-1 text-xs text-gray-500">
                                        Pengiriman dikoordinasikan langsung dengan petani.
                                    </p>
                                </div>
                            </label>

                            <label class="flex cursor-pointer gap-3 rounded-xl border border-gray-200 p-4">
                                <input
                                    type="radio"
                                    name="fulfillment_method"
                                    value="pickup"
                                    class="mt-1 accent-[#245C3A]"
                                    {{ old('fulfillment_method') === 'pickup' ? 'checked' : '' }}
                                >

                                <div>
                                    <p class="font-medium text-[#292F2B]">
                                        Ambil Sendiri
                                    </p>
                                    <p class="mt-1 text-xs text-gray-500">
                                        Lokasi dan waktu pengambilan disepakati dengan petani.
                                    </p>
                                </div>
                            </label>
                        </div>
                    </section>

                    {{-- ALAMAT --}}
                    <section class="rounded-2xl border border-gray-200 bg-white p-6">
                        <h2 class="mb-4 font-semibold text-[#292F2B]">
                            Alamat Penerima
                        </h2>

                        @if ($addresses->isEmpty())
    <div class="rounded-xl bg-amber-50 p-4 text-sm text-amber-800">
        Kamu belum memiliki alamat tersimpan.
        Silakan pilih metode ambil sendiri atau tambahkan alamat setelah fitur pengelolaan alamat tersedia.
    </div>
                        @else
                            <select
                                name="address_id"
                                id="address_id"
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-[#245C3A] focus:outline-none"
                            >
                                <option value="">Pilih alamat</option>

                                @foreach ($addresses as $address)
                                    <option
                                        value="{{ $address->id }}"
                                        {{ old('address_id', $addresses->firstWhere('is_default', true)?->id) == $address->id ? 'selected' : '' }}
                                    >
                                        {{ $address->label }} —
                                        {{ $address->recipient_name }},
                                        {{ $address->city }}
                                    </option>
                                @endforeach
                            </select>

                            <p class="mt-2 text-xs text-gray-500">
                                Alamat hanya wajib untuk metode pengiriman.
                            </p>
                        @endif
                    </section>

                    {{-- PEMBAYARAN --}}
                    <section class="rounded-2xl border border-gray-200 bg-white p-6">
                        <h2 class="mb-4 font-semibold text-[#292F2B]">
                            Metode Pembayaran
                        </h2>

                        <div class="space-y-3">
                            <label class="flex cursor-pointer gap-3 rounded-xl border border-gray-200 p-4">
                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="bank_transfer"
                                    class="mt-1 accent-[#245C3A]"
                                    {{ old('payment_method', 'bank_transfer') === 'bank_transfer' ? 'checked' : '' }}
                                >

                                <div>
                                    <p class="font-medium text-[#292F2B]">
                                        Transfer Bank
                                    </p>
                                    <p class="mt-1 text-xs text-gray-500">
                                        Transfer langsung ke rekening petani.
                                    </p>
                                </div>
                            </label>

                            <label class="flex cursor-pointer gap-3 rounded-xl border border-gray-200 p-4">
                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="cod"
                                    class="mt-1 accent-[#245C3A]"
                                    {{ old('payment_method') === 'cod' ? 'checked' : '' }}
                                >

                                <div>
                                    <p class="font-medium text-[#292F2B]">
                                        COD / Bayar Tunai
                                    </p>
                                    <p class="mt-1 text-xs text-gray-500">
                                        Pembayaran tunai langsung kepada petani.
                                    </p>
                                </div>
                            </label>
                        </div>
                    </section>

                    {{-- CATATAN --}}
                    <section class="rounded-2xl border border-gray-200 bg-white p-6">
                        <label for="notes" class="mb-3 block font-semibold text-[#292F2B]">
                            Catatan Pesanan
                        </label>

                        <textarea
                            name="notes"
                            id="notes"
                            rows="3"
                            maxlength="1000"
                            placeholder="Contoh: Tolong pilih sayuran yang masih segar."
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-[#245C3A] focus:outline-none"
                        >{{ old('notes') }}</textarea>
                    </section>
                </div>

                {{-- RINGKASAN --}}
                <aside class="h-fit rounded-2xl border border-gray-200 bg-white p-6">
                    <h2 class="mb-5 font-semibold text-[#292F2B]">
                        Ringkasan Pesanan
                    </h2>

                    <div class="space-y-4">
                        @foreach ($items as $item)
                            <div class="flex justify-between gap-4 text-sm">
                                <div>
                                    <p class="font-medium text-[#292F2B]">
                                        {{ $item->product->name }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-500">
                                        {{ $item->quantity }} {{ $item->product->unit }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-500">
                                        {{ $item->product->farmer->farm_name }}
                                    </p>
                                </div>

                                <p class="whitespace-nowrap font-medium text-[#292F2B]">
                                    Rp{{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                                </p>
                            </div>
                        @endforeach
                    </div>

                    <div class="my-5 border-t border-gray-200"></div>

                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Subtotal</span>
                        <span class="font-medium">
                            Rp{{ number_format($subtotal, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="mt-3 flex justify-between text-sm">
                        <span class="text-gray-500">Biaya pengiriman</span>
                        <span class="font-medium">Dikoordinasikan</span>
                    </div>

                    <div class="my-5 border-t border-gray-200"></div>

                    <div class="flex justify-between">
                        <span class="font-semibold text-[#292F2B]">Total sementara</span>
                        <span class="text-lg font-bold text-[#245C3A]">
                            Rp{{ number_format($subtotal, 0, ',', '.') }}
                        </span>
                    </div>

                    <p class="mt-3 text-xs leading-relaxed text-gray-500">
                        Jika pesanan berasal dari beberapa petani, sistem akan membuat pesanan terpisah untuk masing-masing petani.
                    </p>

                    <button
                        type="submit"
                        class="mt-6 w-full rounded-xl bg-[#245C3A] px-5 py-3 font-semibold text-white transition hover:bg-[#1d4b30]"
                    >
                        Buat Pesanan
                    </button>
                </aside>

            </div>
        </form>
    </div>
</div>
@endsection