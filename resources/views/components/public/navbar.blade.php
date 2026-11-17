
<header class="sticky top-0 z-50 border-b border-[#E9EDE6] bg-white">
    <nav class="container-main flex h-[76px] items-center justify-between">

        {{-- LOGO --}}
        <a href="{{ route('home') }}" class="flex shrink-0 items-center">
            <img
                src="{{ asset('logo.png') }}"
                alt="PanenHub"
                class="h-12 w-auto object-contain"
            >
        </a>

        {{-- DESKTOP NAVIGATION --}}
        <div class="hidden items-center gap-8 md:flex">

            <a href="{{ route('home') }}"
                @class([
                    'text-sm font-semibold transition-colors',
                    'text-[#245C3A]' => request()->routeIs('home'),
                    'text-[#69766A] hover:text-[#245C3A]' => !request()->routeIs('home'),
                ])>
                Beranda
            </a>

            <a href="{{ route('marketplace') }}"
                @class([
                    'text-sm font-semibold transition-colors',
                    'text-[#245C3A]' => request()->routeIs('marketplace', 'products.show'),
                    'text-[#69766A] hover:text-[#245C3A]' => !request()->routeIs('marketplace', 'products.show'),
                ])>
                Marketplace
            </a>

            <a href="{{ route('about') }}"
                @class([
                    'text-sm font-semibold transition-colors',
                    'text-[#245C3A]' => request()->routeIs('about'),
                    'text-[#69766A] hover:text-[#245C3A]' => !request()->routeIs('about'),
                ])>
                Tentang Kami
            </a>

            <a href="{{ route('contact') }}"
                @class([
                    'text-sm font-semibold transition-colors',
                    'text-[#245C3A]' => request()->routeIs('contact'),
                    'text-[#69766A] hover:text-[#245C3A]' => !request()->routeIs('contact'),
                ])>
                Kontak
            </a>

        </div>

        {{-- DESKTOP RIGHT ACTIONS --}}
        <div class="hidden items-center gap-3 md:flex">

            @guest
                <a href="{{ route('login') }}"
                    class="rounded-lg px-4 py-2.5 text-sm font-semibold text-[#48564A] transition hover:bg-[#F3F6F0]">
                    Masuk
                </a>

                <a href="{{ route('register') }}"
                    class="inline-flex items-center gap-2 rounded-lg bg-[#245C3A] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#19482D]">
                    Daftar

                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M5 12h14m-6-6 6 6-6 6"/>
                    </svg>
                </a>
            @endguest

            @auth
                {{-- BUYER CART --}}
                @if (auth()->user()->role === 'buyer')
                    <a href="{{ route('buyer.cart.index') }}"
                        aria-label="Keranjang belanja"
                        title="Keranjang belanja"
                        class="relative flex h-10 w-10 items-center justify-center rounded-lg text-[#48564A] transition hover:bg-[#F3F6F0] hover:text-[#245C3A]">

                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 3h2l2.2 11.2a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 2-1.6L22 7H6"/>
                            <circle cx="10" cy="20" r="1"/>
                            <circle cx="18" cy="20" r="1"/>
                        </svg>
                    </a>
                @endif

                {{-- DASHBOARD --}}
                @if (auth()->user()->role === 'buyer')
                    <a href="{{ route('buyer.dashboard') }}"
                        @class([
                            'rounded-lg px-4 py-2.5 text-sm font-semibold transition',
                            'bg-[#EDF4E9] text-[#245C3A]' => request()->routeIs('buyer.dashboard'),
                            'text-[#48564A] hover:bg-[#F3F6F0]' => !request()->routeIs('buyer.dashboard'),
                        ])>
                        Dashboard
                    </a>

                @elseif (auth()->user()->role === 'farmer')
                    <a href="{{ route('farmer.dashboard') }}"
                        @class([
                            'rounded-lg px-4 py-2.5 text-sm font-semibold transition',
                            'bg-[#EDF4E9] text-[#245C3A]' => request()->routeIs('farmer.dashboard'),
                            'text-[#48564A] hover:bg-[#F3F6F0]' => !request()->routeIs('farmer.dashboard'),
                        ])>
                        Dashboard
                    </a>

                @elseif (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                        @class([
                            'rounded-lg px-4 py-2.5 text-sm font-semibold transition',
                            'bg-[#EDF4E9] text-[#245C3A]' => request()->routeIs('admin.dashboard'),
                            'text-[#48564A] hover:bg-[#F3F6F0]' => !request()->routeIs('admin.dashboard'),
                        ])>
                        Dashboard
                    </a>
                @endif

                {{-- USER ACCOUNT DROPDOWN --}}
                <details class="group relative border-l border-[#E9EDE6] pl-4">

                    <summary class="flex cursor-pointer list-none items-center gap-2.5 rounded-lg py-1.5">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#EDF4E9] text-sm font-bold text-[#245C3A]">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>

                        <div class="max-w-[120px]">
                            <p class="truncate text-sm font-semibold text-[#29372D]">
                                {{ auth()->user()->name }}
                            </p>

                            <p class="text-xs capitalize text-[#899389]">
                                {{ auth()->user()->role }}
                            </p>
                        </div>

                        <svg class="h-4 w-4 text-[#899389] transition group-open:rotate-180"
                            fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m6 9 6 6 6-6"/>
                        </svg>
                    </summary>

                    {{-- DROPDOWN CONTENT --}}
                    <div class="invisible absolute right-0 top-full z-50 mt-3 w-64 translate-y-1 rounded-xl border border-[#E9EDE6] bg-white p-2 opacity-0 shadow-xl transition-all duration-150 group-open:visible group-open:translate-y-0 group-open:opacity-100">

                        {{-- USER INFORMATION --}}
                        <div class="border-b border-[#EDF0E9] px-3 py-3">
                            <p class="truncate text-sm font-bold text-[#29372D]">
                                {{ auth()->user()->name }}
                            </p>

                            <p class="mt-1 truncate text-xs text-[#899389]">
                                {{ auth()->user()->email }}
                            </p>
                        </div>

                        {{-- ACCOUNT LINKS --}}
                        <div class="space-y-1 py-2">

                            <a href="{{ route('account.profile.edit') }}"
                                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-[#59665A] transition hover:bg-[#F7F8F3] hover:text-[#245C3A]">

                                <svg class="h-5 w-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.7">
                                    <circle cx="12" cy="8" r="4"/>
                                    <path stroke-linecap="round"
                                        d="M4 21a8 8 0 0 1 16 0"/>
                                </svg>

                                Profil Saya
                            </a>

                            @if (auth()->user()->role === 'buyer')
                                <a href="{{ route('account.addresses.index') }}"
                                    class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-[#59665A] transition hover:bg-[#F7F8F3] hover:text-[#245C3A]">

                                    <svg class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="1.7">
                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/>
                                        <circle cx="12" cy="10" r="2.5"/>
                                    </svg>

                                    Alamat Saya
                                </a>
                            @endif

                            <a href="{{ route('account.password.edit') }}"
                                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-[#59665A] transition hover:bg-[#F7F8F3] hover:text-[#245C3A]">

                                <svg class="h-5 w-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.7">
                                    <rect x="4" y="10" width="16" height="11" rx="2"/>
                                    <path stroke-linecap="round"
                                        d="M8 10V7a4 4 0 0 1 8 0v3"/>
                                </svg>

                                Keamanan
                            </a>

                        </div>

                        {{-- LOGOUT --}}
                        <div class="border-t border-[#EDF0E9] pt-2">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf

                                <button type="submit"
                                    class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50">

                                    <svg class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="1.7">
                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M10 17l5-5-5-5m5 5H3"/>
                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>
                                    </svg>

                                    Keluar
                                </button>
                            </form>
                        </div>

                    </div>
                </details>
            @endauth

        </div>

        {{-- MOBILE MENU --}}
        <details class="group relative md:hidden">

            <summary
                aria-label="Buka menu navigasi"
                class="flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-lg text-[#29372D] transition hover:bg-[#F3F6F0]">

                <svg class="h-6 w-6 group-open:hidden" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="1.8">
                    <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/>
                </svg>

                <svg class="hidden h-6 w-6 group-open:block" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="1.8">
                    <path stroke-linecap="round" d="m6 6 12 12M18 6 6 18"/>
                </svg>

            </summary>

            {{-- MOBILE DROPDOWN --}}
            <div class="absolute right-0 top-full z-50 mt-4 max-h-[85vh] w-[min(90vw,340px)] overflow-y-auto rounded-xl border border-[#E9EDE6] bg-white p-4 shadow-xl">

                {{-- MAIN NAVIGATION --}}
                <div class="space-y-1">

                    <a href="{{ route('home') }}"
                        @class([
                            'block rounded-lg px-3 py-3 text-sm font-semibold transition',
                            'bg-[#EDF4E9] text-[#245C3A]' => request()->routeIs('home'),
                            'text-[#59665A] hover:bg-[#F7F8F3]' => !request()->routeIs('home'),
                        ])>
                        Beranda
                    </a>

                    <a href="{{ route('marketplace') }}"
                        @class([
                            'block rounded-lg px-3 py-3 text-sm font-semibold transition',
                            'bg-[#EDF4E9] text-[#245C3A]' => request()->routeIs('marketplace', 'products.show'),
                            'text-[#59665A] hover:bg-[#F7F8F3]' => !request()->routeIs('marketplace', 'products.show'),
                        ])>
                        Marketplace
                    </a>

                    <a href="{{ route('about') }}"
                        @class([
                            'block rounded-lg px-3 py-3 text-sm font-semibold transition',
                            'bg-[#EDF4E9] text-[#245C3A]' => request()->routeIs('about'),
                            'text-[#59665A] hover:bg-[#F7F8F3]' => !request()->routeIs('about'),
                        ])>
                        Tentang Kami
                    </a>

                    <a href="{{ route('contact') }}"
                        @class([
                            'block rounded-lg px-3 py-3 text-sm font-semibold transition',
                            'bg-[#EDF4E9] text-[#245C3A]' => request()->routeIs('contact'),
                            'text-[#59665A] hover:bg-[#F7F8F3]' => !request()->routeIs('contact'),
                        ])>
                        Kontak
                    </a>

                </div>

                <div class="my-3 border-t border-[#E9EDE6]"></div>

                {{-- GUEST ACTIONS --}}
                @guest
                    <div class="grid grid-cols-2 gap-2">

                        <a href="{{ route('login') }}"
                            class="rounded-lg border border-[#E5E9E2] px-4 py-3 text-center text-sm font-semibold text-[#48564A] transition hover:bg-[#F7F8F3]">
                            Masuk
                        </a>

                        <a href="{{ route('register') }}"
                            class="rounded-lg bg-[#245C3A] px-4 py-3 text-center text-sm font-semibold text-white transition hover:bg-[#19482D]">
                            Daftar
                        </a>

                    </div>
                @endguest

                {{-- AUTHENTICATED USER --}}
                @auth

                    {{-- USER INFORMATION --}}
                    <div class="mb-3 flex items-center gap-3 rounded-lg bg-[#F7F8F3] p-3">

                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#E1ECDD] font-bold text-[#245C3A]">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>

                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-[#29372D]">
                                {{ auth()->user()->name }}
                            </p>

                            <p class="truncate text-xs text-[#899389]">
                                {{ auth()->user()->email }}
                            </p>

                            <p class="mt-0.5 text-xs capitalize text-[#43834D]">
                                {{ auth()->user()->role }}
                            </p>
                        </div>

                    </div>

                    {{-- ROLE ACTIONS --}}
                    @if (auth()->user()->role === 'buyer')

                        <a href="{{ route('buyer.cart.index') }}"
                            class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-semibold text-[#59665A] transition hover:bg-[#F7F8F3]">

                            <svg class="h-5 w-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="1.7">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M3 3h2l2.2 11.2a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 2-1.6L22 7H6"/>
                                <circle cx="10" cy="20" r="1"/>
                                <circle cx="18" cy="20" r="1"/>
                            </svg>

                            Keranjang Belanja
                        </a>

                        <a href="{{ route('buyer.dashboard') }}"
                            class="block rounded-lg px-3 py-3 text-sm font-semibold text-[#59665A] transition hover:bg-[#F7F8F3]">
                            Dashboard
                        </a>

                    @elseif (auth()->user()->role === 'farmer')

                        <a href="{{ route('farmer.dashboard') }}"
                            class="block rounded-lg px-3 py-3 text-sm font-semibold text-[#59665A] transition hover:bg-[#F7F8F3]">
                            Dashboard
                        </a>

                    @elseif (auth()->user()->role === 'admin')

                        <a href="{{ route('admin.dashboard') }}"
                            class="block rounded-lg px-3 py-3 text-sm font-semibold text-[#59665A] transition hover:bg-[#F7F8F3]">
                            Dashboard
                        </a>

                    @endif

                    {{-- ACCOUNT SETTINGS --}}
                    <div class="my-3 border-t border-[#E9EDE6]"></div>

                    <p class="px-3 pb-2 text-xs font-bold uppercase tracking-wider text-[#899389]">
                        Pengaturan Akun
                    </p>

                    <a href="{{ route('account.profile.edit') }}"
                        class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-semibold text-[#59665A] transition hover:bg-[#F7F8F3]">

                        <svg class="h-5 w-5" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.7">
                            <circle cx="12" cy="8" r="4"/>
                            <path stroke-linecap="round"
                                d="M4 21a8 8 0 0 1 16 0"/>
                        </svg>

                        Profil Saya
                    </a>

                    @if (auth()->user()->role === 'buyer')
                        <a href="{{ route('account.addresses.index') }}"
                            class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-semibold text-[#59665A] transition hover:bg-[#F7F8F3]">

                            <svg class="h-5 w-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="1.7">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/>
                                <circle cx="12" cy="10" r="2.5"/>
                            </svg>

                            Alamat Saya
                        </a>
                    @endif

                    <a href="{{ route('account.password.edit') }}"
                        class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-semibold text-[#59665A] transition hover:bg-[#F7F8F3]">

                        <svg class="h-5 w-5" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.7">
                            <rect x="4" y="10" width="16" height="11" rx="2"/>
                            <path stroke-linecap="round"
                                d="M8 10V7a4 4 0 0 1 8 0v3"/>
                        </svg>

                        Keamanan
                    </a>

                    {{-- LOGOUT --}}
                    <div class="my-3 border-t border-[#E9EDE6]"></div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit"
                            class="flex w-full items-center gap-3 rounded-lg px-3 py-3 text-sm font-semibold text-red-600 transition hover:bg-red-50">

                            <svg class="h-5 w-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="1.7">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M10 17l5-5-5-5m5 5H3"/>
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>
                            </svg>

                            Keluar dari Akun
                        </button>
                    </form>

                @endauth

            </div>
        </details>

    </nav>
</header>
