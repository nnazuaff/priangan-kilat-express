<x-layouts.admin title="Struk Paket">
    @php
        $beratVolumetrik = $paket->berat_volumetrik;
        $totalBayarLoket = $paket->total_bayar_loket;
    @endphp
    @push('styles')
        <style>
            @media print {
                @page {
                    margin: 15mm;
                }

                body {
                    background: white !important;
                }

                aside,
                main>h1,
                [data-struk-controls],
                [role="status"] {
                    display: none !important;
                }

                main {
                    padding: 0 !important;
                }

                [data-struk] {
                    max-width: none !important;
                    border: 0 !important;
                    padding: 0 !important;
                }
            }
        </style>
    @endpush

    <div data-struk-controls class="mb-6 flex flex-wrap justify-end gap-3">
        <a href="{{ route('admin.paket.show', $paket) }}"
            class="rounded-lg border border-[#667085]/30 bg-white px-6 py-3 font-bold">Detail Paket</a>
        <a href="{{ route('admin.paket.index') }}"
            class="rounded-lg border border-[#667085]/30 bg-white px-6 py-3 font-bold">Daftar Paket</a>
        <button type="button" data-print-struk
            class="rounded-lg bg-[#344054] px-8 py-3 font-bold text-white">Cetak</button>
    </div>

    <article data-struk class="mx-auto max-w-3xl rounded-lg border border-[#667085]/30 bg-white p-6 sm:p-10"
        aria-labelledby="judul-struk">
        <header class="border-b border-[#667085]/25 pb-6 text-center">
            <h2 id="judul-struk" class="text-2xl font-bold">PRIANGAN KILAT EXPRESS</h2>
            <p class="mt-2">Hub Bandung Raya</p>
        </header>

        <dl class="my-6 space-y-4 text-sm">
            <div class="grid grid-cols-[145px_minmax(0,1fr)] gap-3">
                <dt class="text-[#667085]">No. Resi</dt>
                <dd class="wrap-break-word font-bold">{{ $paket->no_resi }}</dd>
            </div>
            <div class="grid grid-cols-[145px_minmax(0,1fr)] gap-3">
                <dt class="text-[#667085]">Tanggal masuk</dt>
                <dd class="font-bold">{{ $paket->tanggal_masuk->format('d/m/Y') }}</dd>
            </div>
            <div class="grid grid-cols-[145px_minmax(0,1fr)] gap-3">
                <dt class="text-[#667085]">Admin</dt>
                <dd class="font-bold">{{ $paket->pembuat?->nama ?? '—' }}</dd>
            </div>
            <div class="grid grid-cols-[145px_minmax(0,1fr)] gap-3">
                <dt class="text-[#667085]">Pengirim</dt>
                <dd class="wrap-break-word font-bold">{{ $paket->pelanggan->nama }}</dd>
            </div>
            <div class="grid grid-cols-[145px_minmax(0,1fr)] gap-3">
                <dt class="text-[#667085]">Penerima</dt>
                <dd class="wrap-break-word font-bold">{{ $paket->penerima_nama }}</dd>
            </div>
            <div class="grid grid-cols-[145px_minmax(0,1fr)] gap-3">
                <dt class="text-[#667085]">Telepon</dt>
                <dd class="font-bold">{{ $paket->penerima_telepon }}</dd>
            </div>
            <div class="grid grid-cols-[145px_minmax(0,1fr)] gap-3">
                <dt class="text-[#667085]">Alamat penerima</dt>
                <dd class="wrap-break-word">{{ $paket->penerima_alamat ?? 'Tidak tersedia pada data historis' }}</dd>
            </div>
            <div class="grid grid-cols-[145px_minmax(0,1fr)] gap-3">
                <dt class="text-[#667085]">Kota tujuan</dt>
                <dd class="wrap-break-word font-bold">{{ $paket->kota_tujuan }} (Zona {{ $paket->zona }}) @if ($paket->zona_manual)
                        <span class="block text-xs font-medium text-amber-800">Zona manual</span>
                    @endif
                </dd>
            </div>
            <div class="grid grid-cols-[145px_minmax(0,1fr)] gap-3">
                <dt class="text-[#667085]">Layanan</dt>
                <dd class="font-bold">{{ ucfirst($paket->layanan) }}</dd>
            </div>
            <div class="grid grid-cols-[145px_minmax(0,1fr)] gap-3">
                <dt class="text-[#667085]">Berat ditagih</dt>
                <dd class="font-bold">
                    {{ $paket->berat_tagih !== null ? $paket->berat_tagih . ' kg' : 'Belum tersedia' }}
                    @if ($beratVolumetrik !== null && $paket->berat_tagih !== null)
                        ({{ $beratVolumetrik > (float) $paket->berat_kg ? 'volumetrik' : 'aktual' }})
                    @endif
                    @if ($paket->berat_kg !== null)
                        <span class="font-normal">(aktual {{ number_format((float) $paket->berat_kg, 2, ',', '.') }}
                            kg)</span>
                    @endif
                </dd>
            </div>
            @if ($beratVolumetrik !== null)
                <div class="grid grid-cols-[145px_minmax(0,1fr)] gap-3">
                    <dt class="text-[#667085]">Berat volumetrik</dt>
                    <dd>{{ number_format($beratVolumetrik, 6, ',', '.') }} kg</dd>
                </div>
            @endif
            @if ($paket->perlu_verifikasi)
                <div class="text-amber-800">
                    <dt class="sr-only">Verifikasi berat</dt>
                    <dd>Berat paket perlu diverifikasi.</dd>
                </div>
            @endif
            <div class="grid grid-cols-[145px_minmax(0,1fr)] gap-3">
                <dt class="text-[#667085]">Tarif per kg</dt>
                <dd class="font-bold">
                    {{ $paket->tarif_per_kg === null ? 'Belum diketahui' : 'Rp' . number_format($paket->tarif_per_kg, 0, ',', '.') }}
                </dd>
            </div>
            <div class="grid grid-cols-[145px_minmax(0,1fr)] gap-3">
                <dt class="text-[#667085]">Ongkos kirim</dt>
                <dd class="font-bold">
                    {{ $paket->ongkir === null ? 'Belum diketahui' : 'Rp' . number_format($paket->ongkir, 0, ',', '.') }}
                </dd>
            </div>
            <div class="grid grid-cols-[145px_minmax(0,1fr)] gap-3">
                <dt class="text-[#667085]">Biaya COD</dt>
                <dd class="font-bold">
                    {{ $paket->biaya_cod === null ? 'Belum diketahui' : 'Rp' . number_format($paket->biaya_cod, 0, ',', '.') }}
                </dd>
            </div>
            <div class="grid grid-cols-[145px_minmax(0,1fr)] gap-3">
                <dt class="text-[#667085]">Biaya asuransi</dt>
                <dd class="font-bold">Rp{{ number_format($paket->biaya_asuransi, 0, ',', '.') }}</dd>
            </div>
        </dl>
        <div class="space-y-5 border-t border-[#667085]/25 pt-6">
            <div class="flex flex-wrap items-center justify-between gap-3 font-bold"><span>TOTAL BAYAR DI
                    LOKET</span><span
                    class="text-2xl">{{ $totalBayarLoket === null ? 'Belum diketahui' : 'Rp' . number_format($totalBayarLoket, 0, ',', '.') }}</span>
            </div>
            <div class="flex flex-wrap justify-between gap-3 text-sm"><span>Nilai COD (ditagih ke penerima)</span><span
                    class="font-bold">Rp{{ number_format($paket->nilai_cod, 0, ',', '.') }}</span></div>
        </div>
    </article>
</x-layouts.admin>
