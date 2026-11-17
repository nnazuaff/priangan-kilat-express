<x-layouts.manajer title="Data kurir">
    <p class="muted intro">Lihat kontak, status keaktifan, dan paket yang sedang dibawa kurir. Perubahan data dan akun dikelola oleh Admin.</p>
    <section class="panel section">
        <form method="GET" action="{{ route('manajer.kurir.index') }}" class="filter"><div class="field search"><label for="q">Cari kurir</label><input id="q" name="q" type="search" maxlength="100" value="{{ $q }}" placeholder="Kode, nama, atau telepon"></div><button class="button" type="submit">Cari</button>@if($q !== '')<a href="{{ route('manajer.kurir.index') }}" class="button secondary">Hapus pencarian</a>@endif</form>
        <div class="table-wrap"><table><thead><tr><th scope="col">Kode kurir</th><th scope="col">Nama</th><th scope="col">Telepon</th><th scope="col">Status</th><th scope="col" class="number">Paket Dikirim</th></tr></thead><tbody>
            @forelse($kurirs as $kurir)<tr><td>{{ $kurir->kode }}</td><td><strong>{{ $kurir->nama }}</strong></td><td>{{ $kurir->telepon }}</td><td><span class="pill {{ $kurir->aktif ? '' : 'off' }}">{{ $kurir->aktif ? 'Aktif' : 'Nonaktif' }}</span></td><td class="number">{{ $kurir->paket_dikirim_count }}</td></tr>@empty<tr><td colspan="5" class="empty">{{ $q !== '' ? 'Tidak ada kurir yang cocok. Coba kode atau nama lain.' : 'Belum ada data kurir.' }}</td></tr>@endforelse
        </tbody><caption>{{ number_format($kurirs->total(), 0, ',', '.') }} kurir{{ $q !== '' ? ' ditemukan' : ' tercatat' }}. Kurir nonaktif tetap ditampilkan.</caption></table></div>
    </section><div class="pagination">{{ $kurirs->links() }}</div>
</x-layouts.manajer>
