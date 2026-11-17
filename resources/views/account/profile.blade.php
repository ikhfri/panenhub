
@extends('layouts.public')

@section('title', 'Pengaturan Profil — PanenHub')

@section('content')
<section class="min-h-screen bg-[#F7F8F3] py-10 sm:py-14">
    <div class="container-main max-w-5xl">

        <div class="mb-8">
            <p class="text-xs font-bold uppercase tracking-wider text-[#43834D]">PENGATURAN AKUN</p>
            <h1 class="mt-2 text-2xl font-extrabold text-[#29372D] sm:text-3xl">Profil saya</h1>
            <p class="mt-2 text-sm text-[#899389]">Perbarui informasi pribadi dan informasi akunmu.</p>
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
                    class="flex items-center gap-3 rounded-lg bg-[#EDF4E9] px-3 py-3 text-sm font-semibold text-[#245C3A]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <circle cx="12" cy="8" r="4"/>
                        <path stroke-linecap="round" d="M4 21a8 8 0 0 1 16 0"/>
                    </svg>
                    Profil saya
                </a>

                @if ($user->role === 'buyer')
                    <a href="{{ route('account.addresses.index') }}"
                        class="mt-1 flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-[#69766A] hover:bg-[#F7F8F3]">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/>
                            <circle cx="12" cy="10" r="2.5"/>
                        </svg>
                        Alamat saya
                    </a>
                @endif

                <a href="{{ route('account.password.edit') }}"
                    class="mt-1 flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-[#69766A] hover:bg-[#F7F8F3]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <rect x="4" y="10" width="16" height="11" rx="2"/>
                        <path stroke-linecap="round" d="M8 10V7a4 4 0 0 1 8 0v3"/>
                    </svg>
                    Keamanan
                </a>
            </aside>

            <div class="rounded-xl border border-[#E9EDE6] bg-white p-5 sm:p-8">
                <h2 class="text-lg font-bold text-[#29372D]">Informasi pribadi</h2>
                <p class="mt-1 text-sm text-[#899389]">Informasi ini digunakan untuk kebutuhan akun PanenHub.</p>

                <form action="{{ route('account.profile.update') }}" method="POST" class="mt-7 space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#48564A]">Nama lengkap</label>
                        <input name="name" value="{{ old('name', $user->name) }}" required
                            class="w-full rounded-lg border border-[#E5E9E2] px-4 py-3 text-sm outline-none focus:border-[#43834D]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#48564A]">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                            class="w-full rounded-lg border border-[#E5E9E2] px-4 py-3 text-sm outline-none focus:border-[#43834D]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#48564A]">Nomor telepon</label>
                        <input name="phone" value="{{ old('phone', $user->phone) }}"
                            placeholder="08xxxxxxxxxx"
                            class="w-full rounded-lg border border-[#E5E9E2] px-4 py-3 text-sm outline-none focus:border-[#43834D]">
                    </div>

                    @if ($user->role === 'farmer')
                        @php $farmer = $user->farmerProfile; @endphp

                        <div class="border-t border-[#EDF0E9] pt-6">
                            <h3 class="font-bold text-[#29372D]">Informasi usaha tani</h3>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-[#48564A]">Nama usaha / pertanian</label>
                            <input name="farm_name" value="{{ old('farm_name', $farmer?->farm_name) }}" required
                                class="w-full rounded-lg border border-[#E5E9E2] px-4 py-3 text-sm outline-none focus:border-[#43834D]">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-[#48564A]">Nomor WhatsApp</label>
                            <input name="whatsapp_number" value="{{ old('whatsapp_number', $farmer?->whatsapp_number) }}"
                                class="w-full rounded-lg border border-[#E5E9E2] px-4 py-3 text-sm outline-none focus:border-[#43834D]">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-[#48564A]">Deskripsi usaha</label>
                            <textarea name="description" rows="3"
                                class="w-full rounded-lg border border-[#E5E9E2] px-4 py-3 text-sm outline-none focus:border-[#43834D]">{{ old('description', $farmer?->description) }}</textarea>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-[#48564A]">Provinsi</label>
                                <input name="province" value="{{ old('province', $farmer?->province) }}"
                                    class="w-full rounded-lg border border-[#E5E9E2] px-4 py-3 text-sm outline-none focus:border-[#43834D]">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-[#48564A]">Kota / Kabupaten</label>
                                <input name="city" value="{{ old('city', $farmer?->city) }}"
                                    class="w-full rounded-lg border border-[#E5E9E2] px-4 py-3 text-sm outline-none focus:border-[#43834D]">
                            </div>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-[#48564A]">Alamat usaha</label>
                            <textarea name="address" rows="3"
                                class="w-full rounded-lg border border-[#E5E9E2] px-4 py-3 text-sm outline-none focus:border-[#43834D]">{{ old('address', $farmer?->address) }}</textarea>
                        </div>
                    @endif

                    <div class="flex justify-end border-t border-[#EDF0E9] pt-5">
                        <button type="submit"
                            class="rounded-lg bg-[#245C3A] px-6 py-3 text-sm font-semibold text-white hover:bg-[#19482D]">
                            Simpan perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
