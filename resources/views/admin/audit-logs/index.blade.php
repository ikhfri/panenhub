
@extends('layouts.public')

@section('content')
<div class="min-h-screen bg-[#F8F6EF] px-4 py-8 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl">

        <div class="mb-8">
            <h1 class="text-2xl font-bold text-[#292F2B]">Audit Log</h1>
            <p class="mt-1 text-sm text-gray-500">
                Pantau dan telusuri seluruh aktivitas penting di PanenHub.
            </p>
        </div>

        {{-- STATISTIK --}}
        <div class="mb-6 grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-gray-200 bg-white p-5">
                <p class="text-sm text-gray-500">Total Aktivitas</p>
                <p class="mt-2 text-3xl font-bold text-[#292F2B]">
                    {{ $stats['total'] }}
                </p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5">
                <p class="text-sm text-gray-500">Aktivitas Hari Ini</p>
                <p class="mt-2 text-3xl font-bold text-[#245C3A]">
                    {{ $stats['today'] }}
                </p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5">
                <p class="text-sm text-gray-500">Pengguna yang Tercatat</p>
                <p class="mt-2 text-3xl font-bold text-[#245C3A]">
                    {{ $stats['admins'] }}
                </p>
            </div>
        </div>

        {{-- FILTER --}}
        <form method="GET"
              action="{{ route('admin.audit-logs.index') }}"
              class="mb-6 rounded-2xl border border-gray-200 bg-white p-5">

            <div class="grid gap-4 md:grid-cols-3">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari aktivitas, admin, atau IP..."
                    class="rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-[#245C3A]"
                >

                <select name="user_id"
                        class="rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-[#245C3A]">
                    <option value="">Semua Admin</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}"
                            @selected(request('user_id') == $user->id)>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>

                <select name="action"
                        class="rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-[#245C3A]">
                    <option value="">Semua Aktivitas</option>
                    @foreach ($actions as $action)
                        <option value="{{ $action }}"
                            @selected(request('action') === $action)>
                            {{ $action }}
                        </option>
                    @endforeach
                </select>

                <div>
                    <label class="mb-1 block text-xs text-gray-500">Dari Tanggal</label>
                    <input type="date"
                           name="date_from"
                           value="{{ request('date_from') }}"
                           class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm">
                </div>

                <div>
                    <label class="mb-1 block text-xs text-gray-500">Sampai Tanggal</label>
                    <input type="date"
                           name="date_to"
                           value="{{ request('date_to') }}"
                           class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm">
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit"
                            class="flex-1 rounded-xl bg-[#245C3A] px-4 py-3 text-sm font-semibold text-white hover:bg-[#19482C]">
                        Filter
                    </button>

                    <a href="{{ route('admin.audit-logs.index') }}"
                       class="rounded-xl border border-gray-300 px-4 py-3 text-sm font-semibold text-gray-600">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        {{-- TABEL AKTIVITAS --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Pengguna</th>
                            <th class="px-6 py-4 font-semibold">Aktivitas</th>
                            <th class="px-6 py-4 font-semibold">Objek</th>
                            <th class="px-6 py-4 font-semibold">IP Address</th>
                            <th class="px-6 py-4 font-semibold">Waktu</th>
                            <th class="px-6 py-4 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($logs as $log)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-[#292F2B]">
                                        {{ $log->user?->name ?? 'System / Pengguna dihapus' }}
                                    </p>
                                    <p class="mt-1 text-xs text-gray-500">
                                        {{ $log->user?->email ?? '-' }}
                                    </p>
                                </td>

                                <td class="px-6 py-4">
                                    <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-[#245C3A]">
                                        {{ $log->action }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $log->auditable_type
                                        ? class_basename($log->auditable_type) . ' #' . $log->auditable_id
                                        : '-' }}
                                </td>

                                <td class="px-6 py-4 text-gray-500">
                                    {{ $log->ip_address ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-gray-500">
                                    {{ $log->created_at->format('d/m/Y H:i:s') }}
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.audit-logs.show', $log) }}"
                                       class="font-semibold text-[#245C3A] hover:underline">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    Belum ada aktivitas yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-100 px-6 py-4">
                {{ $logs->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
