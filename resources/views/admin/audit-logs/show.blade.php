
@extends('layouts.public')

@section('content')
<div class="min-h-screen bg-[#F8F6EF] px-4 py-8 sm:px-6">
    <div class="mx-auto max-w-4xl">

        <a href="{{ route('admin.audit-logs.index') }}"
           class="text-sm font-medium text-[#245C3A] hover:underline">
            ← Kembali ke audit log
        </a>

        <div class="mb-6 mt-5">
            <h1 class="text-2xl font-bold text-[#292F2B]">
                Detail Aktivitas
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Informasi lengkap mengenai aktivitas yang tercatat.
            </p>
        </div>

        <div class="space-y-6">

            <div class="rounded-2xl border border-gray-200 bg-white p-6">
                <h2 class="font-semibold text-[#292F2B]">Informasi Aktivitas</h2>

                <dl class="mt-5 space-y-4 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-500">ID Log</dt>
                        <dd class="font-semibold text-gray-800">#{{ $auditLog->id }}</dd>
                    </div>

                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-500">Aktivitas</dt>
                        <dd class="font-semibold text-[#245C3A]">
                            {{ $auditLog->action }}
                        </dd>
                    </div>

                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-500">Pengguna</dt>
                        <dd class="text-right font-medium text-gray-800">
                            {{ $auditLog->user?->name ?? 'System / Pengguna dihapus' }}
                        </dd>
                    </div>

                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-500">Email</dt>
                        <dd class="text-right text-gray-800">
                            {{ $auditLog->user?->email ?? '-' }}
                        </dd>
                    </div>

                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-500">Objek</dt>
                        <dd class="text-right text-gray-800">
                            {{ $auditLog->auditable_type
                                ? class_basename($auditLog->auditable_type) . ' #' . $auditLog->auditable_id
                                : '-' }}
                        </dd>
                    </div>

                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-500">IP Address</dt>
                        <dd class="text-gray-800">{{ $auditLog->ip_address ?? '-' }}</dd>
                    </div>

                    <div>
                        <dt class="text-gray-500">Waktu Aktivitas</dt>
                        <dd class="mt-1 font-medium text-gray-800">
                            {{ $auditLog->created_at->format('d F Y, H:i:s') }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-gray-500">User Agent</dt>
                        <dd class="mt-1 break-all text-xs leading-6 text-gray-600">
                            {{ $auditLog->user_agent ?? '-' }}
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <div class="rounded-2xl border border-gray-200 bg-white p-6">
                    <h3 class="font-semibold text-[#292F2B]">Data Sebelum</h3>

                    <pre class="mt-4 overflow-x-auto rounded-xl bg-gray-50 p-4 text-xs leading-6 text-gray-700">{{ json_encode($auditLog->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-6">
                    <h3 class="font-semibold text-[#292F2B]">Data Sesudah</h3>

                    <pre class="mt-4 overflow-x-auto rounded-xl bg-gray-50 p-4 text-xs leading-6 text-gray-700">{{ json_encode($auditLog->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
