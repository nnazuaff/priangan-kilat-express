<x-layouts.admin title="Tambah Paket">
    @php
        $manualZona = $errors->has('zona') || old('zona') !== null;
        $inputClass =
            'w-full rounded-lg border border-[#667085]/30 bg-white/50 px-4 py-3 focus:border-[#344054] focus:outline-none focus:ring-2 focus:ring-[#344054]/15';
    @endphp

    @if ($errors->has('biaya'))
        <p role="alert" class="mb-6 rounded-lg bg-red-50 p-4 text-red-800">{{ $errors->first('biaya') }}</p>
    @endif

    @if ($pelanggans->isEmpty())
        <p role="status" class="mb-6 rounded-lg border border-amber-200 bg-amber-50 p-4 text-amber-900">
            Belum ada data pelanggan. <a href="{{ route('admin.pelanggan.create') }}"
                class="font-bold underline">Tambahkan pelanggan</a> sebelum mencatat paket.
        </p>
    @endif

    <form method="POST" action="{{ route('admin.paket.store') }}" data-paket-form
        data-zona-url="{{ route('admin.paket.cek-zona') }}" data-tarifs="{{ json_encode($tarifs) }}"
        data-manual-zona="{{ $manualZona ? 'true' : 'false' }}"
        class="grid items-start gap-8 xl:grid-cols-[minmax(0,1.4fr)_minmax(280px,1fr)]">
        @csrf

        <div class="min-w-0 space-y-6">
            <div>
                <label for="pelanggan_id" class="mb-2 block font-bold">Pengirim (pelanggan)</label>
                <select id="pelanggan_id" name="pelanggan_id" required class="{{ $inputClass }}"
                    @error('pelanggan_id') aria-invalid="true" @enderror>
                    <option value="">Pilih pelanggan</option>
                    @foreach ($pelanggans as $pelanggan)
                        <option value="{{ $pelanggan->id }}" @selected((string) old('pelanggan_id') === (string) $pelanggan->id)>
                            {{ $pelanggan->nama }} — {{ $pelanggan->telepon }}
                        </option>
                    @endforeach
                </select>
                @error('pelanggan_id')
                    <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                @enderror
                <a href="{{ route('admin.pelanggan.create') }}"
                    class="mt-2 inline-block text-sm text-[#667085] underline">Tambah pelanggan baru</a>
            </div>

            <div class="grid gap-5 lg:grid-cols-2">
                <div>
                    <label for="penerima_nama" class="mb-2 block font-bold">Nama penerima</label>
                    <input id="penerima_nama" name="penerima_nama" type="text" maxlength="100" required
                        value="{{ old('penerima_nama') }}" class="{{ $inputClass }}"
                        @error('penerima_nama') aria-invalid="true" @enderror>
                    @error('penerima_nama')
                        <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="penerima_telepon" class="mb-2 block font-bold">Telepon penerima</label>
                    <input id="penerima_telepon" name="penerima_telepon" type="text" inputmode="numeric"
                        maxlength="15" required value="{{ old('penerima_telepon') }}" class="{{ $inputClass }}"
                        aria-describedby="telepon-hint" @error('penerima_telepon') aria-invalid="true" @enderror>
                    <p id="telepon-hint" class="mt-2 text-xs text-[#667085]">Hanya angka, 10–15 digit.</p>
                    @error('penerima_telepon')
                        <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="penerima_alamat" class="mb-2 block font-bold">Alamat penerima</label>
                <textarea id="penerima_alamat" name="penerima_alamat" rows="4" required class="{{ $inputClass }}"
                    @error('penerima_alamat') aria-invalid="true" @enderror>{{ old('penerima_alamat') }}</textarea>
                @error('penerima_alamat')
                    <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-5 lg:grid-cols-[minmax(0,1fr)_150px]">
                <div>
                    <label for="kota_tujuan" class="mb-2 block font-bold">Kota tujuan</label>
                    <div class="flex flex-wrap gap-2">
                        <input id="kota_tujuan" name="kota_tujuan" type="text" maxlength="100" required
                            value="{{ old('kota_tujuan') }}" class="{{ $inputClass }} min-w-0 flex-1"
                            aria-describedby="zona-status" @error('kota_tujuan') aria-invalid="true" @enderror>
                        <button type="button" data-cek-zona
                            class="rounded-lg border border-[#667085]/30 bg-white px-3 py-3 text-sm font-bold disabled:cursor-wait disabled:opacity-60">Cek
                            Zona</button>
                    </div>
                    @error('kota_tujuan')
                        <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="berat_kg" class="mb-2 block font-bold">Berat aktual (kg)</label>
                    <input id="berat_kg" name="berat_kg" type="number" inputmode="decimal" step="0.01"
                        min="0.01" max="999999.99" required value="{{ old('berat_kg') }}"
                        class="{{ $inputClass }}" @error('berat_kg') aria-invalid="true" @enderror>
                    @error('berat_kg')
                        <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <fieldset aria-describedby="dimensi-hint">
                <legend class="font-bold">Dimensi paket (opsional)</legend>
                <p id="dimensi-hint" class="mb-3 mt-1 text-sm text-[#667085]">Isi ketiganya jika ingin menghitung berat
                    volumetrik. Sistem memakai berat yang lebih besar.</p>
                <div class="grid gap-3 sm:grid-cols-3">
                    @foreach (['panjang_cm' => 'Panjang', 'lebar_cm' => 'Lebar', 'tinggi_cm' => 'Tinggi'] as $field => $label)
                        <div>
                            <label for="{{ $field }}"
                                class="mb-2 block text-sm font-medium">{{ $label }} (cm)</label>
                            <input id="{{ $field }}" name="{{ $field }}" type="number"
                                inputmode="decimal" min="0.01" max="9999.99" step="0.01"
                                value="{{ old($field) }}" class="{{ $inputClass }}" data-dimensi
                                @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
                            @error($field)
                                <p id="{{ $field }}-error" class="mt-2 text-sm text-red-700">{{ $message }}
                                </p>
                            @enderror
                        </div>
                    @endforeach
                </div>
            </fieldset>

            <div data-zona-manual @if (!$manualZona) hidden @endif>
                <label for="zona" class="mb-2 block font-bold">Zona manual</label>
                <select id="zona" name="zona" class="{{ $inputClass }}" @disabled(!$manualZona)
                    @required($manualZona) @error('zona') aria-invalid="true" @enderror>
                    <option value="">Pilih zona pengiriman</option>
                    <option value="1" @selected((string) old('zona') === '1')>Zona 1 — Bandung Raya</option>
                    <option value="2" @selected((string) old('zona') === '2')>Zona 2 — Jawa Barat lainnya</option>
                    <option value="3" @selected((string) old('zona') === '3')>Zona 3 — Luar Jawa Barat</option>
                </select>
                <p class="mt-2 text-sm text-[#667085]">Paket akan ditandai zona manual jika Pusat Wilayah tidak dapat
                    menentukan zona.</p>
                @error('zona')
                    <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <fieldset>
                <legend class="mb-2 font-bold">Layanan</legend>
                <div class="grid grid-cols-2 gap-3">
                    @foreach (['reguler' => 'Reguler', 'express' => 'Express (+50%)'] as $value => $label)
                        <label class="cursor-pointer">
                            <input class="peer sr-only" type="radio" name="layanan" value="{{ $value }}"
                                @checked(old('layanan', 'reguler') === $value) required>
                            <span
                                class="block rounded-lg border border-[#667085]/30 bg-white px-3 py-3 text-center text-sm font-bold peer-checked:border-[#344054] peer-checked:bg-[#344054] peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-[#344054]/40">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                @error('layanan')
                    <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </fieldset>

            <div>
                <label for="nilai_cod" class="mb-2 block font-bold">Nilai COD (Rp)</label>
                <input id="nilai_cod" name="nilai_cod" type="number" inputmode="numeric" min="0"
                    max="2147483647" step="1" required value="{{ old('nilai_cod', 0) }}"
                    class="{{ $inputClass }}" aria-describedby="cod-hint"
                    @error('nilai_cod') aria-invalid="true" @enderror>
                <p id="cod-hint" class="mt-2 text-sm text-[#667085]">Isi 0 untuk paket non-COD. Nilai COD ditagih
                    utuh kepada penerima.</p>
                @error('nilai_cod')
                    <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <fieldset>
                <legend class="mb-2 font-bold">Asuransi</legend>
                <label class="flex items-center gap-3">
                    <input name="asuransikan" type="checkbox" value="1" @checked(old('asuransikan'))
                        aria-describedby="asuransi-hint" class="size-4 accent-[#344054]">
                    Asuransikan paket
                </label>
                <p id="asuransi-hint" class="mt-2 text-sm text-[#667085]">Biaya 0,5% dari nilai barang dibayar
                    pengirim di loket.</p>
                @error('asuransikan')
                    <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                @enderror
                <div data-nilai-barang class="mt-3">
                    <label for="nilai_barang" class="mb-2 block text-sm font-medium">Nilai barang (Rp)</label>
                    <input id="nilai_barang" name="nilai_barang" type="number" inputmode="numeric" min="1"
                        max="2147483647" step="1" value="{{ old('nilai_barang') }}"
                        class="{{ $inputClass }}"
                        @error('nilai_barang') aria-invalid="true" aria-describedby="nilai-barang-error" @enderror>
                    @error('nilai_barang')
                        <p id="nilai-barang-error" class="mt-2 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>
            </fieldset>
        </div>

        <div class="space-y-6 xl:sticky xl:top-8">
            <section class="rounded-lg border border-[#667085]/30 bg-white p-6" aria-labelledby="ringkasan-biaya">
                <h2 id="ringkasan-biaya" class="mb-6 text-xl font-bold">Ringkasan Biaya</h2>
                <p class="font-bold">Zona</p>
                <p data-zona-label class="mt-2">
                    {{ $manualZona && old('zona') ? 'Zona ' . old('zona') . ' (manual)' : 'Belum ditentukan' }}</p>
                <p id="zona-status" data-zona-status role="status" aria-live="polite"
                    class="mt-3 text-sm text-[#667085]">
                    {{ $manualZona ? 'Pilih zona manual sesuai kota tujuan.' : 'Isi kota tujuan untuk mengecek zona pengiriman.' }}
                </p>

                <dl class="mt-8 space-y-4 text-sm">
                    <div class="flex justify-between gap-3">
                        <dt class="text-[#667085]">Berat volumetrik</dt>
                        <dd data-preview="volumetrik" class="font-bold">—</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-[#667085]">Berat ditagih</dt>
                        <dd data-preview="berat" class="font-bold">—</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-[#667085]">Tarif per kg</dt>
                        <dd data-preview="tarif" class="font-bold">—</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-[#667085]">Layanan</dt>
                        <dd data-preview="layanan" class="font-bold">Reguler</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-[#667085]">Ongkos kirim</dt>
                        <dd data-preview="ongkir" class="font-bold">—</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-[#667085]">Biaya COD</dt>
                        <dd data-preview="cod" class="font-bold">Rp0</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-[#667085]">Biaya asuransi</dt>
                        <dd data-preview="asuransi" class="font-bold">Rp0</dd>
                    </div>
                </dl>
                <div class="mt-6 border-t border-[#667085]/25 pt-6">
                    <p class="font-bold">Total bayar di loket</p>
                    <p data-preview="total" class="mt-2 text-3xl font-bold">—</p>
                </div>
                <p class="mt-4 text-xs leading-relaxed text-[#667085]">Ringkasan merupakan perkiraan. Biaya akhir
                    dihitung ulang saat paket disimpan.</p>
            </section>

            <button type="submit" @disabled($pelanggans->isEmpty())
                class="w-full rounded-lg bg-[#344054] px-5 py-3 font-bold text-white disabled:cursor-not-allowed disabled:opacity-50">Simpan
                &amp; Lihat Struk</button>
            <a href="{{ route('admin.paket.index') }}"
                class="block text-center text-sm font-bold underline">Batal</a>
        </div>
    </form>
</x-layouts.admin>
