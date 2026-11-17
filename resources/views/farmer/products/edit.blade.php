
@extends('layouts.public')

@section('content')
<div class="min-h-screen bg-[#F8F6EF]">
    <div class="container-main max-w-3xl py-10">

        <a href="{{ route('farmer.products.index') }}"
            class="text-sm font-medium text-[#245C3A] hover:underline">
            ← Kembali ke Produk
        </a>

        <h1 class="mt-4 text-2xl font-bold text-[#292F2B]">
            Edit Produk
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Perbarui informasi produkmu.
        </p>

        <form
            action="{{ route('farmer.products.update', $product) }}"
            method="POST"
            enctype="multipart/form-data"
            class="mt-8 space-y-5 rounded-2xl border border-gray-100 bg-white p-6"
        >
            @csrf
            @method('PUT')

            @include('farmer.products._form', ['product' => $product])

            <div class="flex justify-end gap-3 border-t border-gray-100 pt-5">
                <a href="{{ route('farmer.products.index') }}"
                    class="rounded-xl border border-gray-200 px-5 py-3 text-sm font-semibold">
                    Batal
                </a>

                <button type="submit"
                    class="rounded-xl bg-[#245C3A] px-5 py-3 text-sm font-semibold text-white hover:bg-[#1d4b30]">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
