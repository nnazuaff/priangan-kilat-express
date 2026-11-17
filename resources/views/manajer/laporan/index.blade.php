<x-layouts.manajer title="Laporan operasional">
    <p class="muted intro">Pantau paket yang masuk di loket dan pendapatan pengiriman pada periode pilihan Anda.</p>
    <section class="panel section" aria-label="Periode laporan">
        <form method="GET" action="{{ route('manajer.laporan.index') }}" class="filter">
            <div class="field"><label for="mulai">Tanggal awal</label><input id="mulai" name="mulai" type="date" value="{{ old('mulai', $mulai) }}" required></div>
            <div class="field"><label for="selesai">Tanggal akhir</label><input id="selesai" name="selesai" type="date" value="{{ old('selesai', $selesai) }}" required></div>
            <button class="button" type="submit">Tampilkan laporan</button>
        </form>
    </section>
    <div class="split section">
        <section class="panel" aria-labelledby="pengiriman-heading">
            <div class="panel-head"><h2 id="pengiriman-heading">Pengiriman per status</h2><p class="muted">Status saat ini dari paket yang masuk pada {{ \Carbon\Carbon::parse($mulai)->translatedFormat('d M Y') }}–{{ \Carbon\Carbon::parse($selesai)->translatedFormat('d M Y') }}.</p></div>
            <div class="table-wrap"><table><thead><tr><th scope="col">Status saat ini</th><th scope="col" class="number">Paket</th></tr></thead><tbody>
                @foreach($pengiriman as $row)<tr><td>{{ $row['label'] }}</td><td class="number">{{ number_format($row['jumlah'], 0, ',', '.') }}</td></tr>@endforeach
                <tr class="table-total"><td>Total paket masuk</td><td class="number">{{ number_format($pengiriman->sum('jumlah'), 0, ',', '.') }}</td></tr>
            </tbody></table></div>
            @if($pengiriman->sum('jumlah') === 0)<p class="empty">Belum ada paket masuk pada periode ini.</p>@endif
        </section>
        <section class="panel" aria-labelledby="pendapatan-heading">
            <div class="panel-head"><h2 id="pendapatan-heading">Pendapatan per zona</h2><p class="muted">Ongkos kirim + biaya COD saat transaksi, dari seluruh status paket pada periode yang sama. Nilai COD titipan tidak termasuk pendapatan.</p></div>
            <div class="table-wrap"><table><thead><tr><th scope="col">Zona tujuan</th><th scope="col" class="number">Paket</th><th scope="col" class="number">Pendapatan tercatat</th></tr></thead><tbody>
                @forelse($pendapatan as $row)<tr><td><strong>Zona {{ $row['zona'] }}</strong><br><small class="muted">{{ match((int)$row['zona']) { 1 => 'Bandung Raya', 2 => 'Jawa Barat lainnya', default => 'Luar Jawa Barat' } }}</small></td><td class="number">{{ $row['jumlah_paket'] }}</td><td class="number">{{ $row['pendapatan'] === null ? 'Belum diketahui' : 'Rp'.number_format($row['pendapatan'], 0, ',', '.') }}@if($row['jumlah_belum_diketahui'] > 0)<span class="unknown">{{ $row['jumlah_belum_diketahui'] }} paket: biaya belum diketahui</span>@endif</td></tr>@empty<tr><td colspan="3" class="empty">Tarif zona belum disiapkan.</td></tr>@endforelse
                @if($pendapatan->isNotEmpty())<tr class="table-total"><td colspan="2">Total biaya yang diketahui</td><td class="number">{{ $pendapatan->sum('jumlah_paket') > 0 && $pendapatan->every(fn($row) => $row['pendapatan'] === null || $row['jumlah_paket'] === 0) ? 'Belum diketahui' : 'Rp'.number_format($pendapatan->sum('pendapatan'), 0, ',', '.') }}</td></tr>@endif
            </tbody><caption>Paket dengan ongkir atau biaya COD yang belum diketahui tidak dimasukkan ke jumlah rupiah. @if($pendapatan->sum('jumlah_belum_diketahui') > 0)Total belum lengkap: {{ $pendapatan->sum('jumlah_belum_diketahui') }} paket perlu verifikasi biaya.@endif</caption></table></div>
        </section>
    </div>
    <section class="panel section" aria-labelledby="cod-heading">
        <div class="panel-head"><h2 id="cod-heading">Rekap COD per kurir</h2><p class="muted">Seluruh paket COD berstatus Terkirim, tanpa batas periode laporan. Setoran sebesar nilai COD penuh; biaya COD tidak dipotong dari setoran. Kurir nonaktif tetap tercantum.</p></div>
        <div class="table-wrap"><table><thead><tr><th scope="col">Kurir</th><th scope="col">Status kurir</th><th scope="col" class="number">Paket COD</th><th scope="col" class="number">Belum disetor</th><th scope="col" class="number">Sudah disetor</th></tr></thead><tbody>
            @forelse($cod as $row)<tr><td><strong>{{ $row['nama'] }}</strong><br><small class="muted">{{ $row['kode'] }}</small></td><td><span class="pill {{ $row['aktif'] ? '' : 'off' }}">{{ $row['aktif'] === null ? 'Tidak tercatat' : ($row['aktif'] ? 'Aktif' : 'Nonaktif') }}</span></td><td class="number">{{ $row['jumlah_paket'] }}</td><td class="number">Rp{{ number_format($row['belum_disetor'], 0, ',', '.') }}@if($row['belum_diketahui'])<span class="unknown">+ {{ $row['belum_diketahui'] }} nilai COD belum diketahui</span>@endif</td><td class="number">Rp{{ number_format($row['sudah_disetor'], 0, ',', '.') }}@if($row['sudah_diketahui'])<span class="unknown">+ {{ $row['sudah_diketahui'] }} nilai COD belum diketahui</span>@endif</td></tr>@empty<tr><td colspan="5" class="empty">Belum ada data kurir atau paket COD terkirim.</td></tr>@endforelse
            @if($cod->isNotEmpty())<tr class="table-total"><td colspan="2">Total nilai COD diketahui</td><td class="number">{{ $cod->sum('jumlah_paket') }}</td><td class="number">Rp{{ number_format($cod->sum('belum_disetor'), 0, ',', '.') }}@if($cod->sum('belum_diketahui'))<span class="unknown">{{ $cod->sum('belum_diketahui') }} nilai belum diketahui</span>@endif</td><td class="number">Rp{{ number_format($cod->sum('sudah_disetor'), 0, ',', '.') }}@if($cod->sum('sudah_diketahui'))<span class="unknown">{{ $cod->sum('sudah_diketahui') }} nilai belum diketahui</span>@endif</td></tr>@endif
        </tbody></table></div>
    </section>
</x-layouts.manajer>
