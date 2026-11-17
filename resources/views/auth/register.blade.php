
@extends('layouts.public')

@section('title', 'Daftar — PanenHub')

@section('content')
<section class="container-main flex items-center justify-center py-12">
    <div class="w-full max-w-lg rounded-2xl border border-border bg-white p-6 shadow-sm sm:p-8">

        <div class="text-center">
            <h1 class="text-2xl font-extrabold text-text">Buat Akun PanenHub</h1>
            <p class="mt-2 text-sm text-muted">
                Bergabung dan mulai gunakan PanenHub.
            </p>
        </div>

        @if ($errors->any())
            <div class="mt-5 rounded-xl bg-red-50 p-3 text-sm text-red-700">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST" class="mt-7 space-y-5">
            @csrf

            <div>
                <label for="name" class="mb-2 block text-sm font-semibold text-text">
                    Nama Lengkap
                </label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    autocomplete="name"
                    placeholder="Masukkan nama lengkap"
                    class="input-field"
                    required
                >
            </div>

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
                >
            </div>

            <div>
                <label for="phone" class="mb-2 block text-sm font-semibold text-text">
                    Nomor Telepon
                </label>
                <input
                    id="phone"
                    name="phone"
                    type="tel"
                    value="{{ old('phone') }}"
                    autocomplete="tel"
                    placeholder="08xxxxxxxxxx"
                    class="input-field"
                    required
                >
            </div>

            <div>
                <label for="role" class="mb-2 block text-sm font-semibold text-text">
                    Daftar Sebagai
                </label>
                <select id="role" name="role" class="input-field" required>
                    <option value="buyer" @selected(old('role', 'buyer') === 'buyer')>
                        Pembeli
                    </option>
                    <option value="farmer" @selected(old('role') === 'farmer')>
                        Petani
                    </option>
                </select>
            </div>

            <div id="farm-field" class="{{ old('role') === 'farmer' ? '' : 'hidden' }}">
                <label for="farm_name" class="mb-2 block text-sm font-semibold text-text">
                    Nama Usaha / Kebun
                </label>
                <input
                    id="farm_name"
                    name="farm_name"
                    type="text"
                    value="{{ old('farm_name') }}"
                    placeholder="Contoh: Kebun Makmur"
                    class="input-field"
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
                    autocomplete="new-password"
                    placeholder="Minimal 8 karakter"
                    class="input-field"
                    required
                >
            </div>

            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-text">
                    Konfirmasi Password
                </label>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    autocomplete="new-password"
                    placeholder="Ulangi password"
                    class="input-field"
                    required
                >
            </div>

            <button type="submit" class="btn-primary w-full">
                Buat Akun
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-muted">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-brand hover:underline">
                Login
            </a>
        </p>
    </div>
</section>

<script>
    const roleSelect = document.getElementById('role');
    const farmField = document.getElementById('farm-field');
    const farmInput = document.getElementById('farm_name');

    function toggleFarmField() {
        const isFarmer = roleSelect.value === 'farmer';

        farmField.classList.toggle('hidden', !isFarmer);
        farmInput.required = isFarmer;
    }

    roleSelect.addEventListener('change', toggleFarmField);
    toggleFarmField();
</script>
@endsection
