@extends('layouts.auth')

@section('title', 'Daftar — PanenHub')

@section('panel_heading', 'Bergabung sebagai pembeli atau petani dalam hitungan menit.')

@section('form_width', 'max-w-lg')

@section('content')
    <h1 class="text-3xl font-extrabold tracking-tight text-text">Buat akun PanenHub</h1>
    <p class="mt-2 text-sm text-muted">
        Isi data di bawah ini untuk mulai berbelanja atau berjualan.
    </p>

    @if ($errors->any())
        <div role="alert" class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register.store') }}" method="POST" class="mt-8 space-y-5">
        @csrf

        <fieldset>
            <legend class="mb-1.5 block text-sm font-semibold text-text">Daftar sebagai</legend>

            <div class="grid grid-cols-2 gap-3">
                @foreach (['buyer' => ['Pembeli', 'Belanja hasil panen segar'], 'farmer' => ['Petani', 'Jual hasil kebun kamu']] as $roleValue => [$roleLabel, $roleHint])
                    <label class="cursor-pointer">
                        <input
                            type="radio"
                            name="role"
                            value="{{ $roleValue }}"
                            class="peer sr-only"
                            @checked(old('role', 'buyer') === $roleValue)
                            required
                        >
                        <span class="block h-full rounded-xl border border-border bg-surface px-4 py-3 transition peer-checked:border-brand peer-checked:bg-sage/15 peer-checked:ring-2 peer-checked:ring-brand/15 peer-focus-visible:ring-2 peer-focus-visible:ring-brand/30 hover:border-brand/50">
                            <span class="block text-sm font-bold text-text">{{ $roleLabel }}</span>
                            <span class="mt-0.5 block text-xs text-muted">{{ $roleHint }}</span>
                        </span>
                    </label>
                @endforeach
            </div>
        </fieldset>

        <div>
            <label for="name" class="mb-1.5 block text-sm font-semibold text-text">Nama lengkap</label>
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

        <div id="farm-field" class="{{ old('role') === 'farmer' ? '' : 'hidden' }}">
            <label for="farm_name" class="mb-1.5 block text-sm font-semibold text-text">Nama usaha / kebun</label>
            <input
                id="farm_name"
                name="farm_name"
                type="text"
                value="{{ old('farm_name') }}"
                placeholder="Contoh: Kebun Makmur"
                class="input-field"
            >
            <p class="mt-1.5 text-xs text-muted">Toko akan diverifikasi admin sebelum bisa menerbitkan produk.</p>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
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
                >
            </div>

            <div>
                <label for="phone" class="mb-1.5 block text-sm font-semibold text-text">Nomor telepon</label>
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
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="password" class="mb-1.5 block text-sm font-semibold text-text">Password</label>
                <div class="relative">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="new-password"
                        placeholder="Minimal 8 karakter"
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

            <div>
                <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-text">Konfirmasi password</label>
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
        </div>

        <button type="submit" class="btn-primary w-full py-3.5">
            Buat akun
        </button>
    </form>

    <p class="mt-8 border-t border-border pt-6 text-center text-sm text-muted">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-bold text-brand hover:underline">Masuk</a>
    </p>
@endsection

@push('scripts')
    <script>
        const roleInputs = document.querySelectorAll('input[name="role"]');
        const farmField = document.getElementById('farm-field');
        const farmInput = document.getElementById('farm_name');

        function toggleFarmField() {
            const isFarmer = document.querySelector('input[name="role"]:checked')?.value === 'farmer';

            farmField.classList.toggle('hidden', ! isFarmer);
            farmInput.required = isFarmer;
        }

        roleInputs.forEach((input) => input.addEventListener('change', toggleFarmField));
        toggleFarmField();
    </script>
@endpush
