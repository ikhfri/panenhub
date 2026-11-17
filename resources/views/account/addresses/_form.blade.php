
@php
    $value = fn ($field, $default = '') => old(
        $field,
        $address?->{$field} ?? $default
    );
@endphp

<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label class="mb-2 block text-sm font-semibold text-[#48564A]">Label alamat</label>
        <input name="label" value="{{ $value('label', 'Rumah') }}" required
            placeholder="Rumah, Kantor, dll."
            class="w-full rounded-lg border border-[#E5E9E2] px-4 py-3 text-sm outline-none focus:border-[#43834D]">
    </div>

    <div>
        <label class="mb-2 block text-sm font-semibold text-[#48564A]">Nama penerima</label>
        <input name="recipient_name" value="{{ $value('recipient_name') }}" required
            class="w-full rounded-lg border border-[#E5E9E2] px-4 py-3 text-sm outline-none focus:border-[#43834D]">
    </div>

    <div>
        <label class="mb-2 block text-sm font-semibold text-[#48564A]">Nomor telepon</label>
        <input name="phone" value="{{ $value('phone') }}" required
            class="w-full rounded-lg border border-[#E5E9E2] px-4 py-3 text-sm outline-none focus:border-[#43834D]">
    </div>

    <div>
        <label class="mb-2 block text-sm font-semibold text-[#48564A]">Provinsi</label>
        <input name="province" value="{{ $value('province') }}" required
            class="w-full rounded-lg border border-[#E5E9E2] px-4 py-3 text-sm outline-none focus:border-[#43834D]">
    </div>

    <div>
        <label class="mb-2 block text-sm font-semibold text-[#48564A]">Kota / Kabupaten</label>
        <input name="city" value="{{ $value('city') }}" required
            class="w-full rounded-lg border border-[#E5E9E2] px-4 py-3 text-sm outline-none focus:border-[#43834D]">
    </div>

    <div>
        <label class="mb-2 block text-sm font-semibold text-[#48564A]">Kecamatan</label>
        <input name="district" value="{{ $value('district') }}"
            class="w-full rounded-lg border border-[#E5E9E2] px-4 py-3 text-sm outline-none focus:border-[#43834D]">
    </div>

    <div>
        <label class="mb-2 block text-sm font-semibold text-[#48564A]">Kode pos</label>
        <input name="postal_code" value="{{ $value('postal_code') }}"
            class="w-full rounded-lg border border-[#E5E9E2] px-4 py-3 text-sm outline-none focus:border-[#43834D]">
    </div>

    <div class="sm:col-span-2">
        <label class="mb-2 block text-sm font-semibold text-[#48564A]">Alamat lengkap</label>
        <textarea name="address_line" rows="3" required
            class="w-full rounded-lg border border-[#E5E9E2] px-4 py-3 text-sm outline-none focus:border-[#43834D]">{{ $value('address_line') }}</textarea>
    </div>

    <div class="sm:col-span-2">
        <label class="mb-2 block text-sm font-semibold text-[#48564A]">Catatan tambahan</label>
        <textarea name="notes" rows="2"
            class="w-full rounded-lg border border-[#E5E9E2] px-4 py-3 text-sm outline-none focus:border-[#43834D]">{{ $value('notes') }}</textarea>
    </div>
</div>

<label class="flex cursor-pointer items-center gap-3 text-sm text-[#48564A]">
    <input type="checkbox" name="is_default" value="1"
        @checked((bool) $value('is_default', false))
        class="h-4 w-4 rounded accent-[#245C3A]">
    Jadikan alamat utama
</label>
