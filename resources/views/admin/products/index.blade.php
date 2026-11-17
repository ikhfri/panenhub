
@extends('layouts.public')

@section('content')
<div class="min-h-screen bg-[#F8F6EF] px-4 py-8 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl">

        <div class="mb-8">
            <h1 class="text-2xl font-bold text-[#292F2B]">Moderasi Produk</h1>
            <p class="mt-1 text-sm text-gray-500">
                Pantau dan kelola produk yang dipasarkan oleh petani.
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

        <div class="mb-6 grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-gray-200 bg-white p-5">
                <p class="text-sm text-gray-500">Total Produk</p>
                <p class="mt-2 text-3xl font-bold text-[#292F2B]">
                    {{ $stats['total'] }}
                </p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5">
                <p class="text-sm text-gray-500">Produk Aktif</p>
                <p class="mt-2 text-3xl font-bold text-green-700">
                    {{ $stats['active'] }}
                </p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5">
                <p class="text-sm text-gray-500">Produk Nonaktif / Draft</p>
                <p class="mt-2 text-3xl font-bold text-orange-600">
                    {{ $stats['draft'] }}
                </p>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.products.index') }}"
              class="mb-6 rounded-2xl border border-gray-200 bg-white p-5">
            <div class="grid gap-4 md:grid-cols-4">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari produk atau nama petani..."
                    class="rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-[#245C3A]"
                >

                <select name="category"
                        class="rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-[#245C3A]">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected(request('category') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <select name="status"
                        class="rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-[#245C3A]">
                    <option value="">Semua Status</option>
                    <option value="active" @selected(request('status') === 'active')>
                        Aktif
                    </option>
                    <option value="draft" @selected(request('status') === 'draft')>
                        Draft / Nonaktif
                    </option>
                </select>

                <div class="flex gap-2">
                    <button type="submit"
                            class="flex-1 rounded-xl bg-[#245C3A] px-4 py-3 text-sm font-semibold text-white hover:bg-[#19482C]">
                        Filter
                    </button>

                    <a href="{{ route('admin.products.index') }}"
                       class="rounded-xl border border-gray-300 px-4 py-3 text-sm font-semibold text-gray-600 hover:bg-gray-50">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Produk</th>
                            <th class="px-6 py-4 font-semibold">Petani</th>
                            <th class="px-6 py-4 font-semibold">Kategori</th>
                            <th class="px-6 py-4 font-semibold">Harga</th>
                            <th class="px-6 py-4 font-semibold">Stok</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                            <th class="px-6 py-4 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($products as $product)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-[#292F2B]">
                                        {{ $product->name }}
                                    </p>
                                    <p class="mt-1 text-xs text-gray-500">
                                        {{ $product->reviews_count }} ulasan
                                    </p>
                                </td>

                                <td class="px-6 py-4 text-gray-700">
                                    {{ $product->farmer?->user?->name ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $product->category?->name ?? '-' }}
                                </td>

                                <td class="px-6 py-4 font-medium text-gray-700">
                                    Rp{{ number_format($product->price, 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-4 text-gray-700">
                                    {{ $product->stock }}
                                </td>

                                <td class="px-6 py-4">
                                    @if ($product->status === 'active')
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                            Draft / Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex justify-end gap-3">
                                        <a href="{{ route('admin.products.show', $product) }}"
                                           class="font-medium text-[#245C3A] hover:underline">
                                            Detail
                                        </a>

                                        @if ($product->status === 'active')
                                            <form action="{{ route('admin.products.deactivate', $product) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Nonaktifkan produk ini dari marketplace?')">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="font-medium text-red-600 hover:underline">
                                                    Nonaktifkan
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.products.activate', $product) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Aktifkan produk ini?')">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="font-medium text-green-700 hover:underline">
                                                    Aktifkan
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                    Produk tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-100 px-6 py-4">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
