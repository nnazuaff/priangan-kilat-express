<x-layouts.kurir title="Hasil Pengiriman" subtitle="Catat kondisi paket setelah pengantaran dilakukan.">
    <a class="k-back" href="{{ route('kurir.tugas.show', $paket) }}"><x-kurir.icon name="back" />Kembali ke detail</a>
    <section class="k-surface k-section">
        <div class="k-summary"><x-kurir.icon name="package" />
            <div>
                <h2 class="k-resi">{{ $paket->no_resi }}</h2>
                <p>{{ $paket->penerima_nama }} · {{ $paket->kota_tujuan }}</p>
            </div>
        </div>
        @if ($paket->nilai_cod > 0)
            <p class="k-notice k-warning">Pastikan COD sebesar
                <strong>Rp{{ number_format($paket->nilai_cod, 0, ',', '.') }}</strong> sudah diterima sebelum memilih
                Terkirim.</p>
        @endif
        <form method="POST" action="{{ route('kurir.tugas.update', $paket) }}" class="k-form">
            @csrf
            <fieldset class="k-field" @error('hasil') aria-describedby="hasil-error" @enderror>
                <legend>Bagaimana hasil pengantarannya?</legend>
                <div class="k-result-options">
                    <label class="k-choice"><input type="radio" name="hasil" value="terkirim" required
                            @checked(old('hasil') === 'terkirim')
                            @error('hasil') aria-invalid="true" @enderror><span>Terkirim<small>Paket sudah diterima oleh
                                penerima.</small></span></label>
                    <label class="k-choice"><input type="radio" name="hasil" value="gagal_kirim" required
                            @checked(old('hasil') === 'gagal_kirim') @error('hasil') aria-invalid="true" @enderror><span>Gagal
                            Kirim<small>Paket belum dapat diserahkan. Isi alasan di bawah.</small></span></label>
                </div>
                @error('hasil')
                    <p id="hasil-error" role="alert" class="k-error">{{ $message }}</p>
                @enderror
            </fieldset>
            <div class="k-field">
                <label for="catatan">Catatan pengiriman</label>
                <textarea id="catatan" name="catatan" rows="4" placeholder="Contoh: Penerima tidak berada di alamat tujuan."
                    aria-describedby="catatan-hint @error('catatan') catatan-error @enderror"
                    @error('catatan') aria-invalid="true" @enderror>{{ old('catatan') }}</textarea>
                <p id="catatan-hint" class="k-hint">Wajib diisi untuk Gagal Kirim. Tulis kendala dengan jelas; catatan
                    juga tampil pada pelacakan resi.</p>
                @error('catatan')
                    <p id="catatan-error" role="alert" class="k-error">{{ $message }}</p>
                @enderror
            </div>
            <div><button class="k-button k-button-wide" type="submit">Simpan hasil pengiriman</button>
                <p class="k-hint">Paket akan keluar dari daftar tugas setelah hasil disimpan.</p>
            </div>
        </form>
    </section>
</x-layouts.kurir>
