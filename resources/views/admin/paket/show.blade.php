<x-layouts.admin title="Detail Paket">
    @php
        $beratVolumetrik = $paket->berat_volumetrik;
        $totalBayarLoket = $paket->total_bayar_loket;
        $statusLabels = [
            'diterima' => 'Diterima',
            'transit' => 'Transit',
            'dikirim' => 'Dikirim',
            'terkirim' => 'Terkirim',
            'gagal_kirim' => 'Gagal Kirim',
            'retur' => 'Retur',
        ];
    @endphp
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <p class="text-xl font-bold">{{ $paket->no_resi }}</p>
        <div class="flex flex-wrap items-center gap-2">
            <span
                class="rounded-full px-5 py-2 text-sm font-bold {{ $paket->status_badge_class }}">{{ $paket->status_label }}</span>
            @if ($paket->status === 'transit' && $paket->transit_tertahan)
                <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-900">Transit lebih dari 3
                    hari</span>
            @endif
        </div>
    </div>

    <div class="grid items-start gap-6 xl:grid-cols-2">
        <section class="rounded-lg border border-[#667085]/30 bg-white p-6" aria-labelledby="data-paket">
            <h2 id="data-paket" class="mb-6 text-xl font-bold">Data Paket</h2>
            <dl class="space-y-4 text-sm">
                <div class="grid grid-cols-[140px_minmax(0,1fr)] gap-3">
                    <dt class="text-[#667085]">Pengirim</dt>
                    <dd class="wrap-break-word font-bold">{{ $paket->pelanggan->nama }}</dd>
                </div>
                <div class="grid grid-cols-[140px_minmax(0,1fr)] gap-3">
                    <dt class="text-[#667085]">Penerima</dt>
                    <dd class="wrap-break-word font-bold">{{ $paket->penerima_nama }}</dd>
                </div>
                <div class="grid grid-cols-[140px_minmax(0,1fr)] gap-3">
                    <dt class="text-[#667085]">Telepon penerima</dt>
                    <dd class="wrap-break-word">{{ $paket->penerima_telepon }}</dd>
                </div>
                <div class="grid grid-cols-[140px_minmax(0,1fr)] gap-3">
                    <dt class="text-[#667085]">Alamat penerima</dt>
                    <dd class="wrap-break-word">{{ $paket->penerima_alamat ?? 'Tidak tersedia pada data historis' }}
                    </dd>
                </div>
                <div class="grid grid-cols-[140px_minmax(0,1fr)] gap-3">
                    <dt class="text-[#667085]">Kota tujuan</dt>
                    <dd class="wrap-break-word font-bold">{{ $paket->kota_tujuan }} · Zona {{ $paket->zona }}
                        @if ($paket->zona_manual)
                            <span class="mt-1 block text-xs font-medium text-amber-800">Zona manual</span>
                        @endif
                    </dd>
                </div>
                <div class="grid grid-cols-[140px_minmax(0,1fr)] gap-3">
                    <dt class="text-[#667085]">Layanan</dt>
                    <dd class="font-bold">{{ ucfirst($paket->layanan) }}</dd>
                </div>
                <div class="grid grid-cols-[140px_minmax(0,1fr)] gap-3">
                    <dt class="text-[#667085]">Berat aktual</dt>
                    <dd>{{ $paket->berat_kg !== null ? number_format((float) $paket->berat_kg, 2, ',', '.') . ' kg' : 'Belum tersedia' }}
                    </dd>
                </div>
                @if ($beratVolumetrik !== null)
                    <div class="grid grid-cols-[140px_minmax(0,1fr)] gap-3">
                        <dt class="text-[#667085]">Berat volumetrik</dt>
                        <dd>{{ number_format($beratVolumetrik, 6, ',', '.') }} kg</dd>
                    </div>
                @endif
                <div class="grid grid-cols-[140px_minmax(0,1fr)] gap-3">
                    <dt class="text-[#667085]">Berat ditagih</dt>
                    <dd class="font-bold">
                        {{ $paket->berat_tagih !== null ? $paket->berat_tagih . ' kg' : 'Belum tersedia' }}
                        @if ($beratVolumetrik !== null && $paket->berat_tagih !== null)
                            ({{ $beratVolumetrik > (float) $paket->berat_kg ? 'volumetrik' : 'aktual' }})
                        @endif
                    </dd>
                </div>
                @if ($paket->perlu_verifikasi)
                    <div class="rounded-lg bg-amber-50 p-3 text-amber-900">
                        <dt class="sr-only">Verifikasi berat</dt>
                        <dd>Berat paket perlu diverifikasi.</dd>
                    </div>
                @endif
                <div class="grid grid-cols-[140px_minmax(0,1fr)] gap-3">
                    <dt class="text-[#667085]">Tanggal masuk</dt>
                    <dd>{{ $paket->tanggal_masuk->format('d/m/Y') }}</dd>
                </div>
                <div class="grid grid-cols-[140px_minmax(0,1fr)] gap-3">
                    <dt class="text-[#667085]">Kurir</dt>
                    <dd>{{ $paket->kurir?->nama ?? 'Belum ditugaskan' }}</dd>
                </div>
                <div class="grid grid-cols-[140px_minmax(0,1fr)] gap-3">
                    <dt class="text-[#667085]">Jumlah gagal kirim</dt>
                    <dd>{{ $paket->jumlah_gagal }} kali</dd>
                </div>
            </dl>
        </section>

        <div class="space-y-6">
            <section class="rounded-lg border border-[#667085]/30 bg-white p-6" aria-labelledby="ubah-status">
                <h2 id="ubah-status" class="mb-5 text-xl font-bold">Status Paket</h2>
                @if ($paket->status === 'diterima' || ($paket->status === 'gagal_kirim' && $paket->jumlah_gagal === 2))
                    @php($isRetur = $paket->status === 'gagal_kirim')
                    <p class="mb-5 rounded-lg bg-[#F4F6FA] p-4 text-sm leading-relaxed">
                        {{ $isRetur ? 'Paket sudah dua kali gagal dikirim. Status berikutnya adalah Retur.' : 'Paket sudah diterima di hub. Lanjutkan status menjadi Transit.' }}
                    </p>
                    <form method="POST"
                        action="{{ route($isRetur ? 'admin.paket.retur' : 'admin.paket.transit', $paket) }}"
                        class="space-y-4">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label for="catatan" class="mb-2 block text-sm font-bold">Catatan (opsional)</label>
                            <textarea id="catatan" name="catatan" rows="3"
                                class="w-full rounded-lg border border-[#667085]/30 bg-[#F4F6FA]/40 px-4 py-3">{{ old('catatan') }}</textarea>
                            @error('catatan')
                                <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit"
                            class="w-full rounded-lg bg-[#344054] px-5 py-3 font-bold text-white">{{ $isRetur ? 'Ubah ke Retur' : 'Ubah ke Transit' }}</button>
                    </form>
                @elseif (in_array($paket->status, ['terkirim', 'retur'], true))
                    <p class="rounded-lg bg-[#F4F6FA] p-4 text-sm">Status {{ $paket->status_label }} bersifat final.
                    </p>
                @elseif ($paket->status === 'transit')
                    <p class="rounded-lg bg-[#F4F6FA] p-4 text-sm">Paket menunggu penugasan kepada kurir.</p><a
                        href="{{ route('admin.penugasan.create', $paket) }}"
                        class="mt-4 inline-block rounded-lg bg-[#344054] px-5 py-3 font-bold text-white">Tugaskan
                        Kurir</a>
                @elseif ($paket->status === 'gagal_kirim')
                    <p class="rounded-lg bg-[#F4F6FA] p-4 text-sm">Paket dapat dikirim ulang melalui penugasan kepada
                        kurir.</p><a href="{{ route('admin.penugasan.create', $paket) }}"
                        class="mt-4 inline-block rounded-lg bg-[#344054] px-5 py-3 font-bold text-white">Kirim Ulang</a>
                @else
                    <p class="rounded-lg bg-[#F4F6FA] p-4 text-sm">Paket sedang dibawa kurir. Hasil pengiriman
                        dilaporkan oleh kurir yang ditugaskan.</p>
                @endif
                @error('status')
                    <p role="alert" class="mt-4 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </section>

            <section class="rounded-lg border border-[#667085]/30 bg-white p-6" aria-labelledby="biaya-paket">
                <h2 id="biaya-paket" class="mb-5 text-xl font-bold">Biaya Paket</h2>
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between gap-3">
                        <dt>Tarif per kg</dt>
                        <dd class="font-bold">
                            {{ $paket->tarif_per_kg === null ? 'Belum diketahui' : 'Rp' . number_format($paket->tarif_per_kg, 0, ',', '.') }}
                        </dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt>Ongkos kirim</dt>
                        <dd class="font-bold">
                            {{ $paket->ongkir === null ? 'Belum diketahui' : 'Rp' . number_format($paket->ongkir, 0, ',', '.') }}
                        </dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt>Biaya COD</dt>
                        <dd class="font-bold">
                            {{ $paket->biaya_cod === null ? 'Belum diketahui' : 'Rp' . number_format($paket->biaya_cod, 0, ',', '.') }}
                        </dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt>Biaya asuransi</dt>
                        <dd class="font-bold">Rp{{ number_format($paket->biaya_asuransi, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between gap-3 border-t border-[#667085]/20 pt-4 font-bold">
                        <dt>Total bayar di loket</dt>
                        <dd>{{ $totalBayarLoket === null ? 'Belum diketahui' : 'Rp' . number_format($totalBayarLoket, 0, ',', '.') }}
                        </dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt>COD ditagih ke penerima</dt>
                        <dd class="font-bold">Rp{{ number_format($paket->nilai_cod, 0, ',', '.') }}</dd>
                    </div>
                </dl>
                <a href="{{ route('admin.paket.struk', $paket) }}"
                    class="mt-6 block rounded-lg border border-[#667085]/30 px-5 py-3 text-center font-bold">Lihat
                    Struk</a>
            </section>
        </div>
    </div>

    <section class="mt-10" aria-labelledby="riwayat-status">
        <h2 id="riwayat-status" class="mb-4 text-xl font-bold">Riwayat Status</h2>
        <div class="overflow-x-auto rounded-lg border border-[#667085]/30 bg-white">
            <table class="w-full min-w-175 text-left text-sm">
                <thead class="bg-[#344054] text-white">
                    <tr>
                        <th class="px-4 py-4 font-medium">Waktu</th>
                        <th class="px-4 py-4 font-medium">Perubahan</th>
                        <th class="px-4 py-4 font-medium">Pelaku</th>
                        <th class="px-4 py-4 font-medium">Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($paket->riwayat as $riwayat)
                        <tr class="border-t border-[#667085]/20 align-top">
                            <td class="whitespace-nowrap px-4 py-4">{{ $riwayat->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-4 py-4">
                                @if ($riwayat->status_dari)
                                    {{ $statusLabels[$riwayat->status_dari] ?? $riwayat->status_dari }} →
                                    {{ $statusLabels[$riwayat->status_ke] ?? $riwayat->status_ke }}
                                @else
                                    <span
                                        class="font-bold">{{ $statusLabels[$riwayat->status_ke] ?? $riwayat->status_ke }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-4">{{ ucfirst($riwayat->pelaku_peran) }} @if ($riwayat->user)
                                    ({{ $riwayat->user->nama }})
                                @endif
                            </td>
                            <td class="max-w-sm wrap-break-word px-4 py-4">{{ $riwayat->catatan ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-[#667085]">Belum ada riwayat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <a href="{{ route('admin.paket.index') }}" class="mt-6 inline-block text-sm font-bold underline">Kembali ke
        daftar
        paket</a>
</x-layouts.admin>
