
@extends('layouts.public')

@section('title', 'Keranjang Belanja — PanenHub')

@section('content')
<section class="min-h-screen bg-[#F8F6EF]">
    <div class="container-main py-10">

        <div class="mb-8">
            <a href="{{ route('marketplace') }}"
                class="text-sm font-medium text-[#245C3A] hover:underline">
                ← Lanjut Belanja
            </a>

            <h1 class="mt-4 text-2xl font-extrabold text-[#292F2B]">
                Keranjang Belanja
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Periksa produk yang ingin kamu beli.
            </p>
        </div>

        {{-- NOTIFICATION --}}
        @if (session('success'))
            <div class="mb-5 rounded-xl bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-xl bg-red-50 p-4 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if ($items->isNotEmpty())

            <div class="grid gap-8 lg:grid-cols-3">

                {{-- CART ITEMS --}}
                <div class="space-y-4 lg:col-span-2">

                    @foreach ($items as $item)
                        @php
                            $product = $item->product;
                            $itemSubtotal = (float) $product->price * $item->quantity;
                        @endphp

                        <article class="rounded-2xl border border-gray-100 bg-white p-4 sm:p-5">

                            <div class="flex flex-col gap-4 sm:flex-row">

                                {{-- IMAGE --}}
                                <div class="h-28 w-full shrink-0 overflow-hidden rounded-xl bg-[#F3F5F1] sm:w-28">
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

                                {{-- INFORMATION --}}
                                <div class="min-w-0 flex-1">

                                    <p class="text-xs text-gray-500">
                                        {{ $product->farmer->farm_name }}
                                    </p>

                                    <h2 class="mt-1 font-bold text-[#292F2B]">
                                        {{ $product->name }}
                                    </h2>

                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ $product->category->name }}
                                    </p>

                                    <p class="mt-2 font-bold text-[#245C3A]">
                                        Rp{{ number_format((float) $product->price, 2, ',', '.') }}
                                        <span class="text-xs font-normal text-gray-500">
                                            / {{ $product->unit }}
                                        </span>
                                    </p>

                                    <p class="mt-1 text-xs text-gray-500">
                                        Stok tersedia: {{ $product->stock }} {{ $product->unit }}
                                    </p>

                                </div>

                                {{-- ACTIONS --}}
                                <div class="flex flex-row items-center justify-between gap-3 sm:flex-col sm:items-end sm:justify-between">

                                    <form
                                        action="{{ route('buyer.cart.update', $item->id) }}"
                                        method="POST"
                                        class="flex items-center gap-2"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="number"
                                            name="quantity"
                                            min="1"
                                            max="{{ $product->stock }}"
                                            value="{{ $item->quantity }}"
                                            required
                                            class="w-20 rounded-lg border border-gray-200 px-3 py-2 text-center text-sm outline-none focus:border-[#245C3A]"
                                        >

                                        <button
                                            type="submit"
                                            class="text-xs font-semibold text-[#245C3A] hover:underline"
                                        >
                                            Update
                                        </button>
                                    </form>

                                    <form
                                        action="{{ route('buyer.cart.destroy', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Hapus produk dari keranjang?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="text-xs font-semibold text-red-600 hover:underline"
                                        >
                                            Hapus
                                        </button>
                                    </form>

                                </div>

                            </div>

                            <div class="mt-4 flex justify-between border-t border-gray-100 pt-4 text-sm">
                                <span class="text-gray-500">
                                    Subtotal
                                </span>

                                <span class="font-bold text-[#292F2B]">
                                    Rp{{ number_format($itemSubtotal, 2, ',', '.') }}
                                </span>
                            </div>

                        </article>
                    @endforeach

                </div>


                {{-- SUMMARY --}}
                <aside class="h-fit rounded-2xl border border-gray-100 bg-white p-5">

                    <h2 class="text-lg font-bold text-[#292F2B]">
                        Ringkasan Belanja
                    </h2>

                    <div class="mt-5 flex justify-between text-sm">
                        <span class="text-gray-500">
                            Total item
                        </span>

                        <span class="font-medium text-[#292F2B]">
                            {{ $items->sum('quantity') }} item
                        </span>
                    </div>

                    <div class="mt-4 flex justify-between text-sm">
                        <span class="text-gray-500">
                            Subtotal
                        </span>

                        <span class="font-semibold text-[#292F2B]">
                            Rp{{ number_format((float) $subtotal, 2, ',', '.') }}
                        </span>
                    </div>

                    <div class="mt-5 border-t border-gray-100 pt-5">
                        <div class="flex justify-between gap-3">
                            <span class="font-semibold text-[#292F2B]">
                                Total
                            </span>

                            <span class="text-lg font-extrabold text-[#245C3A]">
                                Rp{{ number_format((float) $subtotal, 2, ',', '.') }}
                            </span>
                        </div>

                        <p class="mt-3 text-xs leading-5 text-gray-500">
                            Biaya pengiriman, jika ada, akan dibicarakan langsung dengan petani.
                        </p>
                    </div>

                   <a
    href="{{ route('buyer.checkout') }}"
    class="block w-full rounded-xl bg-[#245C3A] px-5 py-3 text-center font-semibold text-white transition hover:bg-[#1d4b30]"
>
    Lanjut ke Checkout
</a>

                </aside>

            </div>

        @else

            {{-- EMPTY CART --}}
            <div class="rounded-2xl border border-dashed border-gray-300 bg-white px-5 py-16 text-center">

                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#A8C5A0]/20 text-[#245C3A]">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 3h2l2.4 12.2a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 2-1.6L22 8H6"/>
                        <circle cx="10" cy="21" r="1"/>
                        <circle cx="18" cy="21" r="1"/>
                    </svg>
                </div>

                <h2 class="mt-5 text-lg font-bold text-[#292F2B]">
                    Keranjang masih kosong
                </h2>

                <p class="mt-2 text-sm text-gray-500">
                    Yuk, temukan hasil panen segar dari petani lokal.
                </p>

                <a href="{{ route('marketplace') }}"
                    class="mt-6 inline-flex rounded-xl bg-[#245C3A] px-5 py-3 text-sm font-semibold text-white hover:bg-[#1d4b30]">
                    Mulai Belanja
                </a>

            </div>

        @endif

    </div>
</section>
@endsection
