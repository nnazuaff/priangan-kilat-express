<x-layouts.manajer title="Laporan operasional">
    <p class="mb-6 text-sm text-[#667085]">Pantau paket yang masuk di loket dan pendapatan pengiriman pada periode
        pilihan Anda.</p>

    <form method="GET" action="{{ route('manajer.laporan.index') }}" aria-label="Periode laporan"
        class="mb-8 flex flex-wrap items-end gap-3 rounded-lg border border-[#667085]/30 bg-white p-4">
        <div>
            <label for="mulai" class="mb-2 block text-sm font-bold">Tanggal awal</label>
            <input id="mulai" name="mulai" type="date" value="{{ old('mulai', $mulai) }}" required
                class="rounded-lg border border-[#667085]/30 px-4 py-3">
        </div>
        <div>
            <label for="selesai" class="mb-2 block text-sm font-bold">Tanggal akhir</label>
            <input id="selesai" name="selesai" type="date" value="{{ old('selesai', $selesai) }}" required
                class="rounded-lg border border-[#667085]/30 px-4 py-3">
        </div>
        <button type="submit" class="rounded-lg bg-[#344054] px-5 py-3 font-bold text-white">Tampilkan laporan</button>
    </form>

    <div class="grid items-start gap-6 xl:grid-cols-[minmax(260px,0.8fr)_minmax(0,1.4fr)]">
        <section class="min-w-0" aria-labelledby="pengiriman-heading">
            <h2 id="pengiriman-heading" class="mb-3 text-xl font-bold">Pengiriman per status</h2>
            <p class="mb-4 text-sm text-[#667085]">Status saat ini dari paket yang masuk pada
                {{ \Carbon\Carbon::parse($mulai)->translatedFormat('d M Y') }}–{{ \Carbon\Carbon::parse($selesai)->translatedFormat('d M Y') }}.
            </p>
            <div class="overflow-x-auto rounded-lg border border-[#667085]/30 bg-white">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#344054] text-white">
                        <tr>
                            <th scope="col" class="p-4 font-medium">Status Saat Ini</th>
                            <th scope="col" class="p-4 text-right font-medium">Paket</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pengiriman as $row)
                            <tr class="border-t border-[#667085]/20">
                                <td class="p-4">{{ $row['label'] }}</td>
                                <td class="p-4 text-right">{{ number_format($row['jumlah'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                        <tr class="border-t border-[#667085]/20 bg-[#667085]/5 font-bold">
                            <td class="p-4">Total paket masuk</td>
                            <td class="p-4 text-right">{{ number_format($pengiriman->sum('jumlah'), 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            @if ($pengiriman->sum('jumlah') === 0)
                <p class="mt-4 text-sm text-[#667085]">Belum ada paket masuk pada periode ini.</p>
            @endif
        </section>

        <section class="min-w-0" aria-labelledby="pendapatan-heading">
            <h2 id="pendapatan-heading" class="mb-3 text-xl font-bold">Pendapatan per zona</h2>
            <p class="mb-4 text-sm text-[#667085]">Ongkos kirim, biaya COD, dan biaya asuransi saat transaksi, dari
                seluruh status paket pada periode yang sama. Nilai COD titipan tidak termasuk pendapatan.</p>
            <div class="overflow-x-auto rounded-lg border border-[#667085]/30 bg-white">
                <table class="w-full min-w-110 text-left text-sm">
                    <thead class="bg-[#344054] text-white">
                        <tr>
                            <th scope="col" class="p-4 font-medium">Zona Tujuan</th>
                            <th scope="col" class="p-4 text-right font-medium">Paket</th>
                            <th scope="col" class="p-4 text-right font-medium">Pendapatan Tercatat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pendapatan as $row)
                            <tr class="border-t border-[#667085]/20 align-top">
                                <td class="p-4">
                                    <p class="font-medium">Zona {{ $row['zona'] }}</p>
                                    <p class="mt-1 text-xs text-[#667085]">
                                        {{ [1 => 'Bandung Raya', 2 => 'Jawa Barat lainnya', 3 => 'Luar Jawa Barat'][$row['zona']] ?? '—' }}
                                    </p>
                                </td>
                                <td class="p-4 text-right">{{ $row['jumlah_paket'] }}</td>
                                <td class="p-4 text-right">
                                    <span
                                        class="whitespace-nowrap">{{ $row['pendapatan'] === null ? 'Belum diketahui' : 'Rp' . number_format($row['pendapatan'], 0, ',', '.') }}</span>
                                    @if ($row['jumlah_belum_diketahui'] > 0)
                                        <p class="mt-2 text-xs text-amber-800">{{ $row['jumlah_belum_diketahui'] }}
                                            paket: biaya belum diketahui</p>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="p-8 text-center text-[#667085]">Tarif zona belum disiapkan.
                                </td>
                            </tr>
                        @endforelse
                        @if ($pendapatan->isNotEmpty())
                            <tr class="border-t border-[#667085]/20 bg-[#667085]/5 font-bold">
                                <td colspan="2" class="p-4">Total biaya yang diketahui</td>
                                <td class="whitespace-nowrap p-4 text-right">
                                    {{ $pendapatan->sum('jumlah_paket') > 0 && $pendapatan->every(fn($row) => $row['pendapatan'] === null || $row['jumlah_paket'] === 0) ? 'Belum diketahui' : 'Rp' . number_format($pendapatan->sum('pendapatan'), 0, ',', '.') }}
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            <p class="mt-4 text-sm text-[#667085]">Paket dengan ongkir atau biaya COD yang belum diketahui tidak
                dimasukkan ke jumlah rupiah.
                @if ($pendapatan->sum('jumlah_belum_diketahui') > 0)
                    <span class="font-medium text-amber-800">Total belum lengkap:
                        {{ $pendapatan->sum('jumlah_belum_diketahui') }} paket perlu verifikasi biaya.</span>
                @endif
            </p>
        </section>
    </div>

    <section class="mt-8" aria-labelledby="performa-heading">
        <h2 id="performa-heading" class="mb-3 text-xl font-bold">Performa Kurir</h2>
        <p class="mb-4 text-sm text-[#667085]">Dihitung per percobaan berdasarkan tanggal kurir melaporkan hasil. Kirim
            ulang dihitung sebagai percobaan baru.</p>
        <div class="overflow-x-auto rounded-lg border border-[#667085]/20 bg-white">
            <table class="w-full text-sm">
                <thead class="bg-[#F4F6FA] text-left">
                    <tr>
                        <th scope="col" class="p-4">Kurir</th>
                        <th scope="col" class="p-4 text-right">Percobaan selesai</th>
                        <th scope="col" class="p-4 text-right">Terkirim</th>
                        <th scope="col" class="p-4 text-right">Gagal Kirim</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#667085]/20">
                    @forelse ($performa as $row)
                        <tr>
                            <th scope="row" class="p-4 text-left font-medium">
                                {{ $row['kode'] }} · {{ $row['nama'] }}
                                @unless ($row['aktif'])
                                    <span class="block text-xs text-[#667085]">Nonaktif</span>
                                @endunless
                            </th>
                            <td class="p-4 text-right">{{ $row['percobaan'] }}</td>
                            <td class="whitespace-nowrap p-4 text-right">
                                {{ $row['persen_terkirim'] === null ? '—' : $row['terkirim'] . ' (' . number_format($row['persen_terkirim'], 1, ',', '.') . '%)' }}
                            </td>
                            <td class="whitespace-nowrap p-4 text-right">
                                {{ $row['persen_gagal'] === null ? '—' : $row['gagal'] . ' (' . number_format($row['persen_gagal'], 1, ',', '.') . '%)' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-8 text-center text-[#667085]">Belum ada kurir.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="mt-8" aria-labelledby="cod-heading">
        <h2 id="cod-heading" class="mb-3 text-xl font-bold">Rekap COD per kurir</h2>
        <p class="mb-4 text-sm text-[#667085]">Seluruh paket COD berstatus Terkirim, tanpa batas periode laporan.
            Setoran sebesar nilai COD penuh; biaya COD tidak dipotong dari setoran. Kurir nonaktif tetap tercantum.</p>
        <div class="overflow-x-auto rounded-lg border border-[#667085]/30 bg-white">
            <table class="w-full min-w-200 text-left text-sm">
                <thead class="bg-[#344054] text-white">
                    <tr>
                        <th scope="col" class="p-4 font-medium">Kurir</th>
                        <th scope="col" class="p-4 font-medium">Status Kurir</th>
                        <th scope="col" class="p-4 text-right font-medium">Paket COD</th>
                        <th scope="col" class="p-4 text-right font-medium">Belum Disetor</th>
                        <th scope="col" class="p-4 text-right font-medium">Sudah Disetor</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($cod as $row)
                        <tr class="border-t border-[#667085]/20 align-top">
                            <td class="p-4">
                                <p>{{ $row['nama'] }}</p>
                                <p class="mt-1 text-xs text-[#667085]">{{ $row['kode'] }}</p>
                            </td>
                            <td class="p-4">
                                <span
                                    @class([
                                        'inline-block rounded-full px-3 py-1 text-xs font-bold',
                                        'bg-green-50 text-green-800' => $row['aktif'],
                                        'bg-gray-100 text-gray-600' => !$row['aktif'],
                                    ])>{{ $row['aktif'] === null ? 'Tidak tercatat' : ($row['aktif'] ? 'Aktif' : 'Nonaktif') }}</span>
                            </td>
                            <td class="p-4 text-right">{{ $row['jumlah_paket'] }}</td>
                            <td class="p-4 text-right">
                                <span
                                    class="whitespace-nowrap">Rp{{ number_format($row['belum_disetor'], 0, ',', '.') }}</span>
                                @if ($row['belum_diketahui'])
                                    <p class="mt-2 text-xs text-amber-800">+ {{ $row['belum_diketahui'] }} nilai COD
                                        belum diketahui</p>
                                @endif
                            </td>
                            <td class="p-4 text-right">
                                <span
                                    class="whitespace-nowrap">Rp{{ number_format($row['sudah_disetor'], 0, ',', '.') }}</span>
                                @if ($row['sudah_diketahui'])
                                    <p class="mt-2 text-xs text-amber-800">+ {{ $row['sudah_diketahui'] }} nilai COD
                                        belum diketahui</p>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-[#667085]">Belum ada data kurir atau paket
                                COD terkirim.</td>
                        </tr>
                    @endforelse
                    @if ($cod->isNotEmpty())
                        <tr class="border-t border-[#667085]/20 bg-[#667085]/5 font-bold">
                            <td colspan="2" class="p-4">Total nilai COD diketahui</td>
                            <td class="p-4 text-right">{{ $cod->sum('jumlah_paket') }}</td>
                            <td class="p-4 text-right">
                                <span
                                    class="whitespace-nowrap">Rp{{ number_format($cod->sum('belum_disetor'), 0, ',', '.') }}</span>
                                @if ($cod->sum('belum_diketahui'))
                                    <p class="mt-2 text-xs text-amber-800">{{ $cod->sum('belum_diketahui') }} nilai
                                        belum diketahui</p>
                                @endif
                            </td>
                            <td class="p-4 text-right">
                                <span
                                    class="whitespace-nowrap">Rp{{ number_format($cod->sum('sudah_disetor'), 0, ',', '.') }}</span>
                                @if ($cod->sum('sudah_diketahui'))
                                    <p class="mt-2 text-xs text-amber-800">{{ $cod->sum('sudah_diketahui') }} nilai
                                        belum diketahui</p>
                                @endif
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.manajer>
