
@extends('layouts.public')

@section('content')
<div class="min-h-screen bg-[#F8F6EF] px-4 py-8 sm:px-6">
    <div class="mx-auto max-w-3xl">
        <div class="mb-6">
            <a href="{{ route('admin.categories.index') }}"
               class="text-sm font-medium text-[#245C3A] hover:underline">
                ← Kembali ke kategori
            </a>

            <h1 class="mt-4 text-2xl font-bold text-[#292F2B]">
                Tambah Kategori
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Tambahkan kategori baru untuk mengelompokkan produk.
            </p>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 sm:p-8">
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                @php
                    $category = null;
                    $submitLabel = 'Simpan Kategori';
                @endphp

                @include('admin.categories._form')
            </form>
        </div>
    </div>
</div>
@endsection
