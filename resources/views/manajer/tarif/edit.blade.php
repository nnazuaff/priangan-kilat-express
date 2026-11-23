<x-layouts.manajer :title="'Ubah Tarif Zona ' . $tarif->zona">
    @php
        $inputClass = 'w-full rounded-lg border border-[#667085]/30 px-4 py-3';
    @endphp
    <form method="POST" action="{{ route('manajer.tarif.update', $tarif) }}"
        class="max-w-xl space-y-6 rounded-lg border border-[#667085]/30 bg-white p-8">
        @csrf
        @method('PATCH')
        <p class="text-sm text-[#667085]">
            {{ [1 => 'Bandung Raya', 2 => 'Jawa Barat lainnya', 3 => 'Luar Jawa Barat'][$tarif->zona] ?? '—' }}.
            Perubahan berlaku ketika paket baru dicatat di loket.</p>
        <div>
            <label for="harga_per_kg" class="mb-2 block font-bold">Tarif Reguler per kilogram (Rp)</label>
            <input id="harga_per_kg" name="harga_per_kg" type="number" min="0" max="2147483647" step="1"
                value="{{ old('harga_per_kg', $tarif->harga_per_kg) }}" required aria-describedby="tarif-help"
                class="{{ $inputClass }}" @error('harga_per_kg') aria-invalid="true" @enderror>
            <p id="tarif-help" class="mt-2 text-sm text-[#667085]">Masukkan rupiah bulat. Tarif Express dihitung
                otomatis +50%.</p>
            @error('harga_per_kg')
                <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
        <p class="text-sm text-[#667085]">Ongkir paket yang sudah tercatat tetap memakai harga saat transaksi. Nama Anda
            dan waktu perubahan akan dicatat.</p>
        <div class="flex flex-wrap items-center gap-4">
            <button type="submit" class="rounded-lg bg-[#344054] px-5 py-3 font-bold text-white">Simpan Tarif</button>
            <a href="{{ route('manajer.tarif.index') }}" class="px-3 py-3 font-medium underline">Batal</a>
        </div>
    </form>
</x-layouts.manajer>
