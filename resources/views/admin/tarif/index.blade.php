<x-layouts.admin title="Tarif Pengiriman">
    <p class="mb-6 text-sm text-[#667085]">Admin dapat melihat tarif. Perubahan tarif merupakan kewenangan Manajer dan
        hanya berlaku untuk transaksi baru.</p>
    <div class="overflow-x-auto rounded-lg border border-[#667085]/30 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#344054] text-white">
                <tr>
                    <th class="p-4">Zona</th>
                    <th class="p-4">Wilayah</th>
                    <th class="p-4">Tarif per kg</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tarifs as $tarif)
                    <tr class="border-t border-[#667085]/20">
                        <td class="p-4">{{ $tarif->zona }}</td>
                        <td class="p-4">
                            {{ [1 => 'Bandung Raya', 2 => 'Jawa Barat lainnya', 3 => 'Luar Jawa Barat'][$tarif->zona] ?? '—' }}
                        </td>
                        <td class="p-4">Rp{{ number_format($tarif->harga_per_kg, 0, ',', '.') }}</td>
                </tr>@empty<tr>
                        <td colspan="3" class="p-8 text-center">Tarif pengiriman belum tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.admin>
