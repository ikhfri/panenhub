
@extends('layouts.public')

@section('title', 'Login — PanenHub')

@section('content')
<section class="container-main flex min-h-[70vh] items-center justify-center py-12">
    <div class="w-full max-w-md rounded-2xl border border-border bg-white p-6 shadow-sm sm:p-8">

        <div class="text-center">
            <h1 class="text-2xl font-extrabold text-text">Selamat Datang Kembali</h1>
            <p class="mt-2 text-sm text-muted">
                Masuk ke akun PanenHub kamu.
            </p>
        </div>

        @if (session('success'))
            <div class="mt-5 rounded-xl bg-sage/30 p-3 text-sm text-brand">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-5 rounded-xl bg-red-50 p-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST" class="mt-7 space-y-5">
            @csrf

            <div>
                <label for="email" class="mb-2 block text-sm font-semibold text-text">
                    Email
                </label>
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
                <label for="password" class="mb-2 block text-sm font-semibold text-text">
                    Password
                </label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="current-password"
                    placeholder="Masukkan password"
                    class="input-field"
                    required
                >
            </div>

            <label class="flex items-center gap-2 text-sm text-muted">
                <input type="checkbox" name="remember" value="1"
                    class="rounded border-border accent-[#245C3A]">
                Ingat saya
            </label>

            <button type="submit" class="btn-primary w-full">
                Masuk
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-muted">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-bold text-brand hover:underline">
                Daftar sekarang
            </a>
        </p>
    </div>
</section>
@endsection
