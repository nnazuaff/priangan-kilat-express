<x-layouts.kurir title="Detail Tugas" subtitle="Periksa tujuan dan nilai COD sebelum mengantarkan paket.">
    <a class="k-back" href="{{ route('kurir.tugas.index') }}"><x-kurir.icon name="back" />Kembali ke tugas</a>
    <section class="k-surface k-section">
        <div class="k-detail-head">
            <h2 class="k-resi">{{ $paket->no_resi }}</h2><span class="k-badge">Dikirim</span>
        </div>
        <dl class="k-detail">
            <div>
                <dt>Penerima</dt>
                <dd class="k-task-name">{{ $paket->penerima_nama }}</dd>
            </div>
            <div>
                <dt>Telepon penerima</dt>
                <dd><a class="k-phone" href="tel:{{ $paket->penerima_telepon }}"><x-kurir.icon
                            name="phone" />{{ $paket->penerima_telepon }}</a></dd>
            </div>
            <div class="k-detail-wide">
                <dt>Alamat pengantaran</dt>
                <dd class="k-address">
                    {{ $paket->penerima_alamat ?: 'Alamat tidak tersedia pada data historis.' }}<br>{{ $paket->kota_tujuan }}
                </dd>
            </div>
            <div>
                <dt>Layanan</dt>
                <dd>{{ ucfirst($paket->layanan) }}</dd>
            </div>
            <div>
                <dt>Gagal kirim sebelumnya</dt>
                <dd>{{ $paket->jumlah_gagal }} kali</dd>
            </div>
        </dl>
        @if ($paket->jumlah_gagal > 0)
            <p class="k-hint">Ini pengiriman ulang. Jika kembali gagal, Admin akan memproses Retur.</p>
        @endif
        <div class="k-cod-panel">
            <p>{{ $paket->nilai_cod > 0 ? 'Nilai COD yang harus ditagih' : 'Paket tanpa COD' }}</p>
            <strong>Rp{{ number_format($paket->nilai_cod, 0, ',', '.') }}</strong>
            <p>{{ $paket->nilai_cod > 0 ? 'Tagih seluruh nilai ini kepada penerima. Biaya COD sudah dibayar pengirim.' : 'Tidak ada pembayaran yang perlu ditagih kepada penerima.' }}
            </p>
        </div>
        <div class="k-actions"><a class="k-button" href="{{ route('kurir.tugas.edit', $paket) }}">Catat hasil
                pengiriman<x-kurir.icon name="arrow" /></a></div>
    </section>
</x-layouts.kurir>
