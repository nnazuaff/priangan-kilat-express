@php
    $inputClass = 'w-full rounded-lg border border-[#667085]/30 bg-[#F4F6FA]/40 px-4 py-3';
@endphp

<div>
    <label for="kode" class="mb-2 block font-bold">Kode kurir</label>

    <input id="kode" name="kode" type="text" maxlength="10" required placeholder="Contoh: KUR-01"
        value="{{ old('kode', $kurir->kode ?? '') }}" class="{{ $inputClass }}">

    @error('kode')
        <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="nama" class="mb-2 block font-bold">Nama</label>

    <input id="nama" name="nama" type="text" maxlength="50" required
        value="{{ old('nama', $kurir->nama ?? '') }}" class="{{ $inputClass }}">

    @error('nama')
        <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="telepon" class="mb-2 block font-bold">Telepon</label>

    <input id="telepon" name="telepon" type="text" inputmode="numeric" maxlength="15" required
        aria-describedby="telepon-hint" value="{{ old('telepon', $kurir->telepon ?? '') }}" class="{{ $inputClass }}">

    <p id="telepon-hint" class="mt-2 text-sm text-[#667085]">
        Hanya angka, 10–15 digit.
    </p>

    @error('telepon')
        <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>

<div class="flex justify-end gap-3 pt-4">
    <a href="{{ route('admin.kurir.index') }}" class="rounded-lg border border-[#667085]/30 px-5 py-3 font-bold">
        Batal
    </a>

    <button type="submit" class="rounded-lg bg-[#344054] px-5 py-3 font-bold text-white">
        Simpan
    </button>
</div>
