<div>
    <label for="nama" class="mb-2 block font-bold">Nama</label>

    <input id="nama" name="nama" type="text" maxlength="50" required
        value="{{ old('nama', $pelanggan->nama ?? '') }}" @class([
            'w-full rounded-lg border bg-[#F4F6FA]/40 px-4 py-3',
            'border-red-600' => $errors->has('nama'),
            'border-[#667085]/30' => !$errors->has('nama'),
        ])>

    @error('nama')
        <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="telepon" class="mb-2 block font-bold">Telepon</label>

    <input id="telepon" name="telepon" type="text" inputmode="numeric" maxlength="15" required
        aria-describedby="telepon-keterangan" value="{{ old('telepon', $pelanggan->telepon ?? '') }}"
        @class([
            'w-full rounded-lg border bg-[#F4F6FA]/40 px-4 py-3',
            'border-red-600' => $errors->has('telepon'),
            'border-[#667085]/30' => !$errors->has('telepon'),
        ])>

    <p id="telepon-keterangan" class="mt-2 text-sm text-[#667085]">
        Hanya angka, 10–15 digit.
    </p>

    @error('telepon')
        <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="alamat" class="mb-2 block font-bold">Alamat</label>

    <textarea id="alamat" name="alamat" rows="4" required @class([
        'w-full rounded-lg border bg-[#F4F6FA]/40 px-4 py-3',
        'border-red-600' => $errors->has('alamat'),
        'border-[#667085]/30' => !$errors->has('alamat'),
    ])>{{ old('alamat', $pelanggan->alamat ?? '') }}</textarea>

    @error('alamat')
        <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>

<div class="flex justify-end gap-3 pt-4">
    <a href="{{ route('admin.pelanggan.index') }}" class="rounded-lg border border-[#667085]/30 px-5 py-3 font-bold">
        Batal
    </a>

    <button type="submit" class="rounded-lg bg-[#344054] px-5 py-3 font-bold text-white">
        Simpan
    </button>
</div>
