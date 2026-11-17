
@extends('layouts.public')

@section('content')
<div class="min-h-screen bg-[#F8F6EF] px-4 py-8 sm:px-6">
    <div class="mx-auto max-w-5xl">

        <a href="{{ route('admin.products.index') }}"
           class="text-sm font-medium text-[#245C3A] hover:underline">
            ← Kembali ke moderasi produk
        </a>

        <div class="mb-6 mt-5">
            <h1 class="text-2xl font-bold text-[#292F2B]">
                Detail Produk
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Periksa informasi produk dan petani yang mengunggahnya.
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

        @php
            $productImages = $product->images;
        @endphp

        <div class="grid gap-6 lg:grid-cols-3">

            <div class="space-y-6 lg:col-span-2">

            
{{-- FOTO PRODUK --}}
<div class="rounded-2xl border border-gray-200 bg-white p-6">
    <h2 class="mb-4 font-semibold text-[#292F2B]">
        Foto Produk
    </h2>

    @php
        $productImages = $product->images;
    @endphp

    @if ($productImages->isNotEmpty())
        <div class="space-y-3">
            {{-- GAMBAR UTAMA --}}
            <div class="overflow-hidden rounded-xl bg-[#F3F5F1]">
                <img
                    id="main-product-image"
                    src="{{ asset('storage/' . $productImages->first()->image_path) }}"
                    alt="{{ $product->name }}"
                    class="h-72 w-full object-cover sm:h-96"
                >
            </div>

            {{-- THUMBNAIL --}}
            @if ($productImages->count() > 1)
                <div class="grid grid-cols-4 gap-3 sm:grid-cols-5">
                    @foreach ($productImages as $image)
                        <button
                            type="button"
                            onclick="changeProductImage(this)"
                            data-image="{{ asset('storage/' . $image->image_path) }}"
                            class="overflow-hidden rounded-lg border-2 border-transparent transition hover:border-[#245C3A]"
                        >
                            <img
                                src="{{ asset('storage/' . $image->image_path) }}"
                                alt="{{ $product->name }}"
                                class="h-20 w-full object-cover sm:h-24"
                            >
                        </button>
                    @endforeach
                </div>
            @endif
        </div>
    @else
        <div class="flex h-72 flex-col items-center justify-center rounded-xl bg-[#F3F5F1] text-gray-400">
            <p class="text-sm">Belum ada gambar produk.</p>
        </div>
    @endif
</div>

<script>
    function changeProductImage(button) {
        const mainImage = document.getElementById('main-product-image');

        mainImage.src = button.dataset.image;

        document.querySelectorAll('[data-image]').forEach((item) => {
            item.classList.remove('border-[#245C3A]');
        });

        button.classList.add('border-[#245C3A]');
    }
</script>


                {{-- INFORMASI PRODUK --}}
                <div class="rounded-2xl border border-gray-200 bg-white p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 class="text-xl font-bold text-[#292F2B]">
                                {{ $product->name }}
                            </h2>

                            <p class="mt-1 text-sm text-gray-500">
                                {{ $product->category?->name ?? 'Tanpa kategori' }}
                            </p>
                        </div>

                        @if ($product->status === 'active')
                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                Aktif
                            </span>
                        @else
                            <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                Draft / Nonaktif
                            </span>
                        @endif
                    </div>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-xl bg-[#F8F6EF] p-4">
                            <p class="text-xs text-gray-500">Harga</p>
                            <p class="mt-1 text-lg font-bold text-[#245C3A]">
                                Rp{{ number_format($product->price, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-[#F8F6EF] p-4">
                            <p class="text-xs text-gray-500">Stok</p>
                            <p class="mt-1 text-lg font-bold text-[#292F2B]">
                                {{ $product->stock }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-6">
                        <h3 class="font-semibold text-[#292F2B]">
                            Deskripsi Produk
                        </h3>

                        <p class="mt-2 whitespace-pre-line text-sm leading-7 text-gray-600">
                            {{ $product->description ?: 'Belum ada deskripsi.' }}
                        </p>
                    </div>
                </div>

                {{-- INFORMASI PETANI --}}
                <div class="rounded-2xl border border-gray-200 bg-white p-6">
                    <h3 class="font-semibold text-[#292F2B]">
                        Informasi Petani
                    </h3>

                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="flex justify-between gap-4">
                            <dt class="text-gray-500">Nama</dt>
                            <dd class="text-right font-medium text-gray-800">
                                {{ $product->farmer?->user?->name ?? '-' }}
                            </dd>
                        </div>

                        <div class="flex justify-between gap-4">
                            <dt class="text-gray-500">Email</dt>
                            <dd class="text-right font-medium text-gray-800">
                                {{ $product->farmer?->user?->email ?? '-' }}
                            </dd>
                        </div>

                        <div class="flex justify-between gap-4">
                            <dt class="text-gray-500">Nama Kebun</dt>
                            <dd class="text-right font-medium text-gray-800">
                                {{ $product->farmer?->farm_name ?? '-' }}
                            </dd>
                        </div>

                        <div class="flex justify-between gap-4">
                            <dt class="text-gray-500">Status Verifikasi</dt>
                            <dd class="text-right font-medium text-gray-800">
                                {{ ucfirst($product->farmer?->verification_status ?? '-') }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            {{-- TINDAKAN MODERASI --}}
            <div>
                <div class="rounded-2xl border border-gray-200 bg-white p-6">
                    <h3 class="font-semibold text-[#292F2B]">
                        Tindakan Moderasi
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-gray-500">
                        Admin dapat menyembunyikan produk dari marketplace atau mengaktifkannya kembali.
                    </p>

                    @if ($product->status === 'active')
                        <form action="{{ route('admin.products.deactivate', $product) }}"
                              method="POST"
                              class="mt-6"
                              onsubmit="return confirm('Yakin ingin menonaktifkan produk ini?')">
                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                    class="w-full rounded-xl bg-red-600 px-4 py-3 text-sm font-semibold text-white hover:bg-red-700">
                                Nonaktifkan Produk
                            </button>
                        </form>
                    @else
                        <form action="{{ route('admin.products.activate', $product) }}"
                              method="POST"
                              class="mt-6"
                              onsubmit="return confirm('Yakin ingin mengaktifkan produk ini?')">
                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                    class="w-full rounded-xl bg-[#245C3A] px-4 py-3 text-sm font-semibold text-white hover:bg-[#19482C]">
                                Aktifkan Produk
                            </button>
                        </form>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function changeProductImage(button) {
        const imageUrl = button.dataset.image;
        const mainImage = document.getElementById('main-product-image');

        mainImage.src = imageUrl;

        document.querySelectorAll('[data-image]').forEach((item) => {
            item.classList.remove('border-[#245C3A]');
        });

        button.classList.add('border-[#245C3A]');
    }
</script>
@endsection
