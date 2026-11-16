
<header class="sticky top-0 z-40 border-b border-border bg-white/95 backdrop-blur">
    <nav class="container-main flex h-20 items-center justify-between">

        <a href="{{ url('/') }}" class="flex items-center gap-2">
    <img
        src="{{ asset('logo.png') }}"
        alt="PanenHub Logo"
        class="h-15 w-auto"
    >
</a>

        <div class="hidden items-center gap-8 md:flex">
            <a href="{{ url('/') }}"
                class="text-sm font-medium text-text hover:text-brand">
                Beranda
            </a>

            <a href="{{ url('/marketplace') }}"
                class="text-sm font-medium text-text hover:text-brand">
                Marketplace
            </a>

            <a href="{{ url('/about') }}"
                class="text-sm font-medium text-text hover:text-brand">
                Tentang Kami
            </a>

            <a href="{{ url('/contact') }}"
                class="text-sm font-medium text-text hover:text-brand">
                Kontak
            </a>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ url('/login') }}"
                class="hidden rounded-xl px-4 py-2.5 text-sm font-semibold text-text hover:bg-soft sm:inline-flex">
                Masuk
            </a>

            <a href="{{ url('/register') }}" class="btn-primary">
                Daftar
            </a>
        </div>

    </nav>
</header>
