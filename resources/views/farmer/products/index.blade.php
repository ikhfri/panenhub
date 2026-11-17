
@extends('layouts.public')

@section('content')
<div class="min-h-screen bg-[#F8F6EF]">
    <div class="container-main py-10">

        <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <a href="{{ route('farmer.dashboard') }}"
                    class="text-sm font-medium text-[#245C3A] hover:underline">
                    ← Dashboard
                </a>

                <h1 class="mt-3 text-2xl font-bold text-[#292F2B]">
                    Produk Saya
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Kelola semua produk yang kamu jual di PanenHub.
                </p>
            </div>

            <a href="{{ route('farmer.products.create') }}"
                class="rounded-xl bg-[#245C3A] px-5 py-3 text-sm font-semibold text-white hover:bg-[#1d4b30]">
                + Tambah Produk
            </a>
        </div>

        @if (session('success'))
            <div class="mb-5 rounded-xl bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b bg-gray-50 text-gray-500">
                        <tr>
                            <th class="px-5 py-4 font-medium">Produk</th>
                            <th class="px-5 py-4 font-medium">Kategori</th>
                            <th class="px-5 py-4 font-medium">Harga</th>
                            <th class="px-5 py-4 font-medium">Stok</th>
                            <th class="px-5 py-4 font-medium">Status</th>
                            <th class="px-5 py-4 text-right font-medium">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($products as $product)
                            <tr>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="h-12 w-12 shrink-0 overflow-hidden rounded-lg bg-gray-100">
                                            @if ($product->primaryImage)
                                                <img
                                                    src="{{ asset('storage/' . $product->primaryImage->image_path) }}"
                                                    class="h-full w-full object-cover"
                                                    alt="{{ $product->name }}"
                                                >
                                            @endif
                                        </div>

                                        <span class="font-semibold text-[#292F2B]">
                                            {{ $product->name }}
                                        </span>
                                    </div>
                                </td>

                                <td class="px-5 py-4 text-gray-600">
                                    {{ $product->category->name }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-gray-700">
                                    Rp{{ number_format($product->price, 0, ',', '.') }}
                                </td>

                                <td class="px-5 py-4 text-gray-700">
                                    {{ $product->stock }} {{ $product->unit }}
                                </td>

                                <td class="px-5 py-4">
                                    @php
                                        $statusClass = match ($product->status) {
                                            'active' => 'bg-green-50 text-green-700',
                                            'draft' => 'bg-gray-100 text-gray-600',
                                            default => 'bg-orange-50 text-orange-700',
                                        };
                                    @endphp

                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                        {{ ucfirst($product->status) }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex justify-end gap-3">
                                        <a href="{{ route('farmer.products.edit', $product) }}"
                                            class="font-semibold text-[#245C3A] hover:underline">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('farmer.products.destroy', $product) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus produk ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="font-semibold text-red-600 hover:underline">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-14 text-center">
                                    <p class="font-semibold text-[#292F2B]">
                                        Belum ada produk
                                    </p>
                                    <p class="mt-1 text-sm text-gray-500">
                                        Tambahkan produk pertamamu sekarang.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-100 p-5">
                {{ $products->links() }}
            </div>
        </div>

    </div>
</div>
@endsection
