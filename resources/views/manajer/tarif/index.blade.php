<x-layouts.manajer title="Tarif pengiriman">
    <p class="muted intro">Atur harga dasar per kilogram untuk transaksi berikutnya. Ongkir dan tarif yang tersimpan pada paket sebelumnya tetap digunakan pada struk dan laporan.</p>
    <section class="panel section">
        <div class="table-wrap"><table><thead><tr><th scope="col">Zona tujuan</th><th scope="col" class="number">Reguler / kg</th><th scope="col" class="number">Express / kg</th><th scope="col">Terakhir diperbarui</th><th scope="col">Tindakan</th></tr></thead><tbody>
            @forelse($tarifs as $tarif)<tr><td><strong>Zona {{ $tarif->zona }}</strong><br><small class="muted">{{ match((int)$tarif->zona) { 1 => 'Bandung Raya', 2 => 'Jawa Barat lainnya', default => 'Luar Jawa Barat' } }}</small></td><td class="number">Rp{{ number_format($tarif->harga_per_kg, 0, ',', '.') }}</td><td class="number">Rp{{ number_format($tarif->harga_per_kg * 1.5, 0, ',', '.') }}</td><td>{{ $tarif->updater?->nama ?? 'Tarif awal' }}<br><small class="muted">{{ $tarif->updated_at?->format('d M Y, H:i') ?? 'Belum ada perubahan' }}</small></td><td><a href="{{ route('manajer.tarif.edit', $tarif) }}" class="text-link" aria-label="Ubah tarif Zona {{ $tarif->zona }}">Ubah tarif</a></td></tr>@empty<tr><td colspan="5" class="empty">Tarif zona belum disiapkan.</td></tr>@endforelse
        </tbody><caption>Berat tagihan dibulatkan ke atas, minimum 1 kg. Express menambah 50% dari tarif Reguler.</caption></table></div>
    </section>
</x-layouts.manajer>
