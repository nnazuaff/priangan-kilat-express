<x-layouts.manajer title="Data pelanggan">
    <p class="muted intro">Lihat data pengirim yang tercatat. Penambahan dan perubahan data dikelola oleh Admin.</p>
    <section class="panel section">
        <form method="GET" action="{{ route('manajer.pelanggan.index') }}" class="filter"><div class="field search"><label for="q">Cari pelanggan</label><input id="q" name="q" type="search" maxlength="100" value="{{ $q }}" placeholder="Nama, telepon, atau alamat"></div><button class="button" type="submit">Cari</button>@if($q !== '')<a href="{{ route('manajer.pelanggan.index') }}" class="button secondary">Hapus pencarian</a>@endif</form>
        <div class="table-wrap"><table><thead><tr><th scope="col">Nama pelanggan</th><th scope="col">Telepon</th><th scope="col">Alamat</th></tr></thead><tbody>
            @forelse($pelanggans as $pelanggan)<tr><td><strong>{{ $pelanggan->nama }}</strong></td><td>{{ $pelanggan->telepon }}</td><td class="max-w-md break-words">{{ $pelanggan->alamat }}</td></tr>@empty<tr><td colspan="3" class="empty">{{ $q !== '' ? 'Tidak ada pelanggan yang cocok. Coba nama atau nomor telepon lain.' : 'Belum ada data pelanggan.' }}</td></tr>@endforelse
        </tbody><caption>{{ number_format($pelanggans->total(), 0, ',', '.') }} pelanggan{{ $q !== '' ? ' ditemukan' : ' tercatat' }}.</caption></table></div>
    </section><div class="pagination">{{ $pelanggans->links() }}</div>
</x-layouts.manajer>
