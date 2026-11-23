<x-layouts.manajer title="Tarif Pengiriman">
    <p class="mb-6 text-sm text-[#667085]">Atur harga dasar per kilogram untuk transaksi berikutnya. Ongkir dan tarif
        yang tersimpan pada paket sebelumnya tetap digunakan pada struk dan laporan.</p>

    <div class="overflow-x-auto rounded-lg border border-[#667085]/30 bg-white">
        <table class="w-full min-w-190 text-left text-sm">
            <thead class="bg-[#344054] text-white">
                <tr>
                    <th scope="col" class="p-4 font-medium">Zona</th>
                    <th scope="col" class="p-4 font-medium">Wilayah</th>
                    <th scope="col" class="p-4 font-medium">Reguler / kg</th>
                    <th scope="col" class="p-4 font-medium">Express / kg</th>
                    <th scope="col" class="p-4 font-medium">Terakhir Diperbarui</th>
                    <th scope="col" class="p-4 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tarifs as $tarif)
                    <tr class="border-t border-[#667085]/20 align-top">
                        <td class="p-4">{{ $tarif->zona }}</td>
                        <td class="p-4">
                            {{ [1 => 'Bandung Raya', 2 => 'Jawa Barat lainnya', 3 => 'Luar Jawa Barat'][$tarif->zona] ?? '—' }}
                        </td>
                        <td class="whitespace-nowrap p-4">Rp{{ number_format($tarif->harga_per_kg, 0, ',', '.') }}</td>
                        <td class="whitespace-nowrap p-4">Rp{{ number_format($tarif->harga_per_kg * 1.5, 0, ',', '.') }}
                        </td>
                        <td class="p-4">
                            {{ $tarif->updater?->nama ?? 'Tarif awal' }}
                            <p class="mt-1 text-xs text-[#667085]">
                                {{ $tarif->updated_at?->format('d M Y, H:i') ?? 'Belum ada perubahan' }}</p>
                        </td>
                        <td class="p-4">
                            <a href="{{ route('manajer.tarif.edit', $tarif) }}"
                                aria-label="Ubah tarif Zona {{ $tarif->zona }}"
                                class="inline-block whitespace-nowrap rounded-lg border border-[#667085]/30 px-4 py-2 font-medium">Ubah</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-[#667085]">Tarif zona belum disiapkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <p class="mt-4 text-sm text-[#667085]">Berat tagihan dibulatkan ke atas, minimum 1 kg. Express menambah 50% dari
        tarif Reguler.</p>
</x-layouts.manajer>
