@extends('layouts.auth')

@section('title', 'Masuk — PanenHub')

@section('content')
    <h1 class="text-3xl font-extrabold tracking-tight text-text">Masuk ke akun kamu</h1>
    <p class="mt-2 text-sm text-muted">
        Selamat datang kembali. Masukkan email dan password untuk melanjutkan.
    </p>

    @if (session('success'))
        <div class="mt-6 rounded-xl border border-sage bg-sage/20 px-4 py-3 text-sm text-brand">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div role="alert" class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.store') }}" method="POST" class="mt-8 space-y-5">
        @csrf

        <div>
            <label for="email" class="mb-1.5 block text-sm font-semibold text-text">Email</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                autocomplete="email"
                placeholder="nama@email.com"
                class="input-field"
                required
                autofocus
            >
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-sm font-semibold text-text">Password</label>
            <div class="relative">
                <input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="current-password"
                    placeholder="Masukkan password"
                    class="input-field pr-28"
                    required
                >
                <button
                    type="button"
                    data-toggle-password="password"
                    aria-pressed="false"
                    class="absolute inset-y-0 right-0 px-4 text-xs font-semibold text-muted hover:text-brand"
                >Tampilkan</button>
            </div>
        </div>

        <label class="flex w-fit cursor-pointer items-center gap-2 text-sm text-muted">
            <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-border accent-brand">
            Ingat saya
        </label>

        <button type="submit" class="btn-primary w-full py-3.5">
            Masuk
        </button>
    </form>

    <p class="mt-8 border-t border-border pt-6 text-center text-sm text-muted">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-bold text-brand hover:underline">Daftar sekarang</a>
    </p>
@endsection
