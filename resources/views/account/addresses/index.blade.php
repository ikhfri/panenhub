
@extends('layouts.public')

@section('title', 'Alamat Saya — PanenHub')

@section('content')
<section class="min-h-screen bg-[#F7F8F3] py-10 sm:py-14">
    <div class="container-main max-w-5xl">

        <div class="mb-8">
            <p class="text-xs font-bold uppercase tracking-wider text-[#43834D]">PENGATURAN AKUN</p>
            <h1 class="mt-2 text-2xl font-extrabold text-[#29372D] sm:text-3xl">Alamat saya</h1>
            <p class="mt-2 text-sm text-[#899389]">Kelola alamat untuk kebutuhan pengiriman dan pengambilan pesanan.</p>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid gap-6 md:grid-cols-[220px_1fr]">
            <aside class="h-fit rounded-xl border border-[#E9EDE6] bg-white p-3">
                <a href="{{ route('account.profile.edit') }}"
                    class="block rounded-lg px-3 py-3 text-sm font-medium text-[#69766A] hover:bg-[#F7F8F3]">
                    Profil saya
                </a>

                <a href="{{ route('account.addresses.index') }}"
                    class="block rounded-lg bg-[#EDF4E9] px-3 py-3 text-sm font-semibold text-[#245C3A]">
                    Alamat saya
                </a>

                <a href="{{ route('account.password.edit') }}"
                    class="block rounded-lg px-3 py-3 text-sm font-medium text-[#69766A] hover:bg-[#F7F8F3]">
                    Keamanan
                </a>
            </aside>

            <div class="space-y-5">

                {{-- ADD ADDRESS --}}
                <details class="group rounded-xl border border-[#E9EDE6] bg-white">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 p-5">
                        <div>
                            <h2 class="font-bold text-[#29372D]">Tambah alamat baru</h2>
                            <p class="mt-1 text-xs text-[#899389]">Tambahkan alamat penerima pesanan.</p>
                        </div>
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#245C3A] text-xl text-white">+</span>
                    </summary>

                    <form action="{{ route('account.addresses.store') }}" method="POST"
                        class="space-y-4 border-t border-[#EDF0E9] p-5">
                        @csrf

                        @include('account.addresses._form', ['address' => null])

                        <button type="submit"
                            class="rounded-lg bg-[#245C3A] px-5 py-3 text-sm font-semibold text-white hover:bg-[#19482D]">
                            Simpan alamat
                        </button>
                    </form>
                </details>

                {{-- ADDRESS LIST --}}
                @forelse ($addresses as $address)
                    <details class="group rounded-xl border border-[#E9EDE6] bg-white">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-3 p-5">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="font-bold text-[#29372D]">{{ $address->label }}</h3>

                                    @if ($address->is_default)
                                        <span class="rounded-md bg-[#EDF4E9] px-2 py-1 text-[10px] font-bold text-[#245C3A]">
                                            ALAMAT UTAMA
                                        </span>
                                    @endif
                                </div>

                                <p class="mt-2 text-sm font-medium text-[#48564A]">
                                    {{ $address->recipient_name }} · {{ $address->phone }}
                                </p>

                                <p class="mt-1 line-clamp-2 text-xs leading-5 text-[#899389]">
                                    {{ $address->address_line }}, {{ $address->city }}, {{ $address->province }}
                                </p>
                            </div>

                            <svg class="h-5 w-5 shrink-0 text-[#899389] transition group-open:rotate-180"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                            </svg>
                        </summary>

                        <form action="{{ route('account.addresses.update', $address) }}" method="POST"
                            class="space-y-4 border-t border-[#EDF0E9] p-5">
                            @csrf
                            @method('PUT')

                            @include('account.addresses._form', ['address' => $address])

                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <button type="submit"
                                    class="rounded-lg bg-[#245C3A] px-5 py-3 text-sm font-semibold text-white hover:bg-[#19482D]">
                                    Simpan perubahan
                                </button>
                            </div>
                        </form>

                        <div class="border-t border-[#EDF0E9] px-5 py-4">
                            <form action="{{ route('account.addresses.destroy', $address) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus alamat ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="text-sm font-semibold text-red-600 hover:underline">
                                    Hapus alamat
                                </button>
                            </form>
                        </div>
                    </details>
                @empty
                    <div class="rounded-xl border border-dashed border-[#DCE5D8] bg-white px-6 py-14 text-center">
                        <h3 class="font-bold text-[#29372D]">Belum ada alamat</h3>
                        <p class="mt-2 text-sm text-[#899389]">Tambahkan alamat agar proses checkout lebih mudah.</p>
                    </div>
                @endforelse

            </div>
        </div>
    </div>
</section>
@endsection
