
<footer class="mt-20 border-t border-border bg-white">
    <div class="container-main grid gap-10 py-12 md:grid-cols-4">

        <div class="md:col-span-2">
            <a href="{{ url('/') }}"
                class="text-2xl font-extrabold text-brand">
                PanenHub<span class="text-fresh">.</span>
            </a>

            <p class="mt-4 max-w-sm text-sm leading-7 text-muted">
                Menghubungkan petani lokal dengan pembeli untuk
                menghadirkan hasil pertanian yang segar dan berkualitas.
            </p>
        </div>

        <div>
            <h3 class="font-bold text-text">Navigasi</h3>
            <ul class="mt-4 space-y-3 text-sm text-muted">
                <li><a href="{{ url('/') }}" class="hover:text-brand">Beranda</a></li>
                <li><a href="{{ url('/marketplace') }}" class="hover:text-brand">Marketplace</a></li>
                <li><a href="{{ url('/about') }}" class="hover:text-brand">Tentang Kami</a></li>
            </ul>
        </div>

        <div>
            <h3 class="font-bold text-text">Bantuan</h3>
            <ul class="mt-4 space-y-3 text-sm text-muted">
                <li><a href="{{ url('/contact') }}" class="hover:text-brand">Hubungi Kami</a></li>
                <li><a href="#" class="hover:text-brand">Syarat & Ketentuan</a></li>
                <li><a href="#" class="hover:text-brand">Kebijakan Privasi</a></li>
            </ul>
        </div>

    </div>

    <div class="border-t border-border">
        <div class="container-main py-5 text-sm text-muted flex justify-center">
            © {{ date('Y') }} PanenHub. All rights reserved.
        </div>
    </div>
</footer>
