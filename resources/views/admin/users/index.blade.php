
@extends('layouts.public')

@section('title', 'Manajemen Pengguna — PanenHub')
@section('description', 'Kelola akun pengguna PanenHub.')

@section('content')

<section class="container-main py-8 md:py-12">

    {{-- HEADER --}}
    <div class="mb-8">
        <a href="{{ route('admin.dashboard') }}"
            class="text-sm font-medium text-brand hover:underline">
            ← Kembali ke Dashboard
        </a>

        <h1 class="mt-4 text-2xl font-extrabold text-text md:text-3xl">
            Manajemen Pengguna
        </h1>

        <p class="mt-2 text-sm text-muted">
            Kelola akun pembeli, petani, dan administrator PanenHub.
        </p>
    </div>

    {{-- NOTIFICATIONS --}}
    @if (session('success'))
        <div class="mb-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- FILTER --}}
    <div class="mb-6 rounded-2xl border border-border bg-white p-5">

        <form action="{{ route('admin.users.index') }}" method="GET"
            class="grid gap-3 md:grid-cols-4">

            <div class="md:col-span-2">
                <label class="mb-2 block text-xs font-semibold text-text">
                    Cari pengguna
                </label>

                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Nama atau email pengguna..."
                    class="input-field w-full"
                >
            </div>

            <div>
                <label class="mb-2 block text-xs font-semibold text-text">
                    Role
                </label>

                <select name="role" class="input-field w-full">
                    <option value="">Semua Role</option>
                    <option value="buyer" @selected(request('role') === 'buyer')>
                        Buyer
                    </option>
                    <option value="farmer" @selected(request('role') === 'farmer')>
                        Farmer
                    </option>
                    <option value="admin" @selected(request('role') === 'admin')>
                        Admin
                    </option>
                </select>
            </div>

            <div>
                <label class="mb-2 block text-xs font-semibold text-text">
                    Status Akun
                </label>

                <select name="status" class="input-field w-full">
                    <option value="">Semua Status</option>
                    <option value="active" @selected(request('status') === 'active')>
                        Aktif
                    </option>
                    <option value="inactive" @selected(request('status') === 'inactive')>
                        Nonaktif
                    </option>
                </select>
            </div>

            <div class="flex flex-wrap gap-2 md:col-span-4">
                <button type="submit" class="btn-primary">
                    Terapkan Filter
                </button>

                <a href="{{ route('admin.users.index') }}"
                    class="inline-flex items-center rounded-xl border border-border px-4 py-3 text-sm font-semibold text-text hover:bg-gray-50">
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- USER TABLE --}}
    <div class="overflow-hidden rounded-2xl border border-border bg-white">

        <div class="flex items-center justify-between border-b border-border p-5">
            <div>
                <h2 class="font-bold text-text">
                    Daftar Pengguna
                </h2>

                <p class="mt-1 text-xs text-muted">
                    Menampilkan {{ $users->total() }} pengguna
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[750px] text-left text-sm">

                <thead class="border-b border-border bg-[#F8F6EF]">
                    <tr>
                        <th class="px-5 py-4 font-semibold text-text">Pengguna</th>
                        <th class="px-5 py-4 font-semibold text-text">Role</th>
                        <th class="px-5 py-4 font-semibold text-text">Tanggal Daftar</th>
                        <th class="px-5 py-4 font-semibold text-text">Status</th>
                        <th class="px-5 py-4 text-right font-semibold text-text">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-border">

                    @forelse ($users as $user)
                        <tr>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-text">
                                    {{ $user->name }}
                                </p>

                                <p class="mt-1 text-xs text-muted">
                                    {{ $user->email }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                @php
                                    $roleStyles = [
                                        'buyer' => 'bg-blue-50 text-blue-700',
                                        'farmer' => 'bg-green-50 text-green-700',
                                        'admin' => 'bg-purple-50 text-purple-700',
                                    ];
                                @endphp

                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $roleStyles[$user->role] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-muted">
                                {{ $user->created_at->format('d M Y') }}
                            </td>

                            <td class="px-5 py-4">
                                @if ($user->is_active)
                                    <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                        Aktif
                                    </span>
                                @else
                                    <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-right">

                                @if ($user->id !== auth()->id())

                                    <form
                                        action="{{ route('admin.users.toggle-status', $user->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin mengubah status akun ini?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        @if ($user->is_active)
                                            <button
                                                type="submit"
                                                class="font-semibold text-red-600 hover:underline"
                                            >
                                                Nonaktifkan
                                            </button>
                                        @else
                                            <button
                                                type="submit"
                                                class="font-semibold text-brand hover:underline"
                                            >
                                                Aktifkan
                                            </button>
                                        @endif
                                    </form>

                                @else
                                    <span class="text-xs text-muted">
                                        Akun saat ini
                                    </span>
                                @endif

                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center">
                                <p class="font-semibold text-text">
                                    Pengguna tidak ditemukan
                                </p>

                                <p class="mt-1 text-sm text-muted">
                                    Coba ubah kata kunci atau filter pencarian.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

        <div class="border-t border-border p-5">
            {{ $users->links() }}
        </div>

    </div>

</section>

@endsection
