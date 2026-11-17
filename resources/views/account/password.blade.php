
@extends('layouts.public')

@section('title', 'Keamanan Akun — PanenHub')

@section('content')
<section class="min-h-screen bg-[#F7F8F3] py-10 sm:py-14">
    <div class="container-main max-w-5xl">

        <div class="mb-8">
            <p class="text-xs font-bold uppercase tracking-wider text-[#43834D]">PENGATURAN AKUN</p>
            <h1 class="mt-2 text-2xl font-extrabold text-[#29372D] sm:text-3xl">Keamanan akun</h1>
            <p class="mt-2 text-sm text-[#899389]">Perbarui password untuk menjaga keamanan akunmu.</p>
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

                @if (auth()->user()->role === 'buyer')
                    <a href="{{ route('account.addresses.index') }}"
                        class="block rounded-lg px-3 py-3 text-sm font-medium text-[#69766A] hover:bg-[#F7F8F3]">
                        Alamat saya
                    </a>
                @endif

                <a href="{{ route('account.password.edit') }}"
                    class="block rounded-lg bg-[#EDF4E9] px-3 py-3 text-sm font-semibold text-[#245C3A]">
                    Keamanan
                </a>
            </aside>

            <div class="rounded-xl border border-[#E9EDE6] bg-white p-5 sm:p-8">
                <h2 class="font-bold text-[#29372D]">Ganti password</h2>
                <p class="mt-1 text-sm text-[#899389]">Masukkan password saat ini dan password baru.</p>

                <form action="{{ route('account.password.update') }}" method="POST" class="mt-7 space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#48564A]">Password saat ini</label>
                        <input type="password" name="current_password" required autocomplete="current-password"
                            class="w-full rounded-lg border border-[#E5E9E2] px-4 py-3 text-sm outline-none focus:border-[#43834D]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#48564A]">Password baru</label>
                        <input type="password" name="password" required autocomplete="new-password"
                            class="w-full rounded-lg border border-[#E5E9E2] px-4 py-3 text-sm outline-none focus:border-[#43834D]">
                        <p class="mt-2 text-xs text-[#899389]">Minimal 8 karakter.</p>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#48564A]">Konfirmasi password baru</label>
                        <input type="password" name="password_confirmation" required autocomplete="new-password"
                            class="w-full rounded-lg border border-[#E5E9E2] px-4 py-3 text-sm outline-none focus:border-[#43834D]">
                    </div>

                    <div class="flex justify-end border-t border-[#EDF0E9] pt-5">
                        <button type="submit"
                            class="rounded-lg bg-[#245C3A] px-6 py-3 text-sm font-semibold text-white hover:bg-[#19482D]">
                            Perbarui password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
