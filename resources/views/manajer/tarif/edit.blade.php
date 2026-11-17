<x-layouts.manajer :title="'Ubah tarif Zona '.$tarif->zona">
    <p class="muted intro">{{ match((int)$tarif->zona) { 1 => 'Bandung Raya', 2 => 'Jawa Barat lainnya', default => 'Luar Jawa Barat' } }}. Perubahan berlaku ketika paket baru dicatat di loket.</p>
    <section class="panel section"><div class="panel-body">
        <form method="POST" action="{{ route('manajer.tarif.update', $tarif) }}" class="form-stack">
            @csrf @method('PATCH')
            <div class="field"><label for="harga_per_kg">Tarif Reguler per kilogram (Rp)</label><input id="harga_per_kg" type="number" name="harga_per_kg" min="0" max="2147483647" step="1" value="{{ old('harga_per_kg', $tarif->harga_per_kg) }}" required aria-describedby="tarif-help" @error('harga_per_kg') aria-invalid="true" @enderror><small id="tarif-help">Masukkan rupiah bulat. Tarif Express dihitung otomatis +50%.</small></div>
            <p class="muted">Ongkir paket yang sudah tercatat tetap memakai harga saat transaksi. Nama Anda dan waktu perubahan akan dicatat.</p>
            <div class="form-actions"><button type="submit" class="button">Simpan tarif</button><a href="{{ route('manajer.tarif.index') }}" class="button secondary">Batal</a></div>
        </form>
    </div></section>
</x-layouts.manajer>
