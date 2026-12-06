<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'PanenHub')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-background">

    <div class="grid min-h-screen lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)]">

        {{-- BRAND PANEL --}}
        <aside class="relative hidden overflow-hidden bg-brand lg:block">
            <img
                src="https://images.unsplash.com/photo-1592982537447-7440770cbfc9?w=1200&q=80"
                alt=""
                class="absolute inset-0 h-full w-full object-cover opacity-35 mix-blend-luminosity"
            >
            <div class="absolute inset-0 bg-linear-to-t from-[#10301D] via-brand/80 to-brand/40"></div>

            <div class="relative flex h-full flex-col justify-between p-12 xl:p-16">
                <a href="{{ route('home') }}" class="inline-flex w-fit rounded-xl bg-white px-4 py-2">
                    <img src="{{ asset('logo.png') }}" alt="PanenHub" class="h-9 w-auto object-contain">
                </a>

                <div class="max-w-md">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sage">
                        Marketplace hasil pertanian
                    </p>

                    <h2 class="mt-4 text-4xl font-extrabold leading-tight text-white xl:text-5xl">
                        @yield('panel_heading', 'Dari kebun petani lokal, langsung ke meja kamu.')
                    </h2>

                    <ul class="mt-10 space-y-4 text-sm text-white/85">
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-accent text-[11px] font-bold text-white">✓</span>
                            Harga langsung dari petani, tanpa perantara panjang.
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-accent text-[11px] font-bold text-white">✓</span>
                            Toko petani terverifikasi oleh tim PanenHub.
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-accent text-[11px] font-bold text-white">✓</span>
                            Pesanan dan pembayaran tercatat rapi di satu tempat.
                        </li>
                    </ul>
                </div>

                <p class="text-xs text-white/60">
                    &copy; {{ date('Y') }} PanenHub. Hak cipta dilindungi.
                </p>
            </div>
        </aside>

        {{-- FORM PANEL --}}
        <main class="flex flex-col px-5 py-8 sm:px-10">
            <div class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="lg:hidden">
                    <img src="{{ asset('logo.png') }}" alt="PanenHub" class="h-10 w-auto object-contain">
                </a>

                <a href="{{ route('home') }}" class="ml-auto inline-flex items-center gap-1.5 text-sm font-semibold text-muted transition-colors hover:text-brand">
                    <span aria-hidden="true">&larr;</span>
                    Kembali ke beranda
                </a>
            </div>

            <div class="flex flex-1 items-center justify-center py-10">
                <div class="w-full @yield('form_width', 'max-w-sm')">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>

    <script>
        document.querySelectorAll('[data-toggle-password]').forEach((button) => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.dataset.togglePassword);
                const isHidden = input.type === 'password';

                input.type = isHidden ? 'text' : 'password';
                button.textContent = isHidden ? 'Sembunyikan' : 'Tampilkan';
                button.setAttribute('aria-pressed', String(isHidden));
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
