<x-layouts.admin title="Daftar Paket">
    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin.paket.create') }}" class="rounded-lg bg-[#344054] px-5 py-3 font-bold text-white">
            Input Paket
        </a>
    </div>

    @php
        $adaFilter =
            !empty($filters['q']) ||
            !empty($filters['status']) ||
            !empty($filters['perlu_verifikasi']) ||
            !empty($filters['transit_tertahan']) ||
            !empty($filters['kurir_id']) ||
            !empty($filters['dari']) ||
            !empty($filters['sampai']);
    @endphp

    <form method="GET" action="{{ route('admin.paket.index') }}"
        class="mb-4 flex flex-wrap items-center gap-2 rounded-lg border border-[#667085]/30 bg-white p-3">

        <input name="q" type="search" value="{{ $filters['q'] ?? '' }}"
            placeholder="Cari resi / penerima / pengirim…"
            class="min-w-50 flex-1 rounded-lg border border-[#667085]/30 px-3 py-2 text-sm">

        <select name="status" class="rounded-lg border border-[#667085]/30 px-3 py-2 text-sm">
            <option value="">Semua status</option>
            @foreach ([
        'diterima' => 'Diterima',
        'transit' => 'Transit',
        'dikirim' => 'Dikirim',
        'terkirim' => 'Terkirim',
        'gagal_kirim' => 'Gagal Kirim',
        'retur' => 'Retur',
    ] as $val => $label)
                <option value="{{ $val }}" @selected(($filters['status'] ?? '') === $val)>{{ $label }}</option>
            @endforeach
        </select>

        <label for="perlu_verifikasi" class="sr-only">Verifikasi berat</label>
        <select id="perlu_verifikasi" name="perlu_verifikasi"
            class="rounded-lg border border-[#667085]/30 px-3 py-2 text-sm">
            <option value="">Semua kondisi berat</option>
            <option value="1" @selected(($filters['perlu_verifikasi'] ?? '') === '1')>Perlu verifikasi</option>
        </select>

        <select name="kurir_id" class="rounded-lg border border-[#667085]/30 px-3 py-2 text-sm">
            <option value="">Semua kurir</option>
            @foreach ($kurirs as $kurir)
                <option value="{{ $kurir->id }}" @selected(($filters['kurir_id'] ?? '') == $kurir->id)>
                    {{ $kurir->kode }} — {{ $kurir->nama }}
                </option>
            @endforeach
        </select>

        <input name="dari" type="date" value="{{ $filters['dari'] ?? '' }}" title="Tanggal dari"
            class="rounded-lg border border-[#667085]/30 px-3 py-2 text-sm">
        <input name="sampai" type="date" value="{{ $filters['sampai'] ?? '' }}" title="Tanggal sampai"
            class="rounded-lg border border-[#667085]/30 px-3 py-2 text-sm">

        <label class="inline-flex min-h-10 items-center gap-2 px-2 text-sm">
            <input type="checkbox" name="transit_tertahan" value="1" @checked(!empty($filters['transit_tertahan']))
                class="size-4 accent-[#344054]">
            Transit lebih dari 3 hari
        </label>

        <button type="submit" class="rounded-lg bg-[#344054] px-4 py-2 text-sm font-bold text-white">
            Cari
        </button>

        @if ($adaFilter)
            <a href="{{ route('admin.paket.index') }}" class="px-2 text-sm font-medium underline">
                Reset
            </a>
        @endif
    </form>

    <p class="mb-4 text-sm text-[#667085]">
        {{ $pakets->total() }} paket{{ $adaFilter ? ' (terfilter)' : '' }}
    </p>

    <div class="overflow-x-auto rounded-lg border border-[#667085]/30 bg-white">
        <table class="w-full min-w-225 text-left text-sm">
            <thead class="bg-[#344054] text-white">
                <tr>
                    <th class="px-4 py-4 font-medium">No. Resi</th>
                    <th class="px-4 py-4 font-medium">Tanggal Masuk</th>
                    <th class="px-4 py-4 font-medium">Pengirim</th>
                    <th class="px-4 py-4 font-medium">Penerima</th>
                    <th class="px-4 py-4 font-medium">Kota Tujuan</th>
                    <th class="px-4 py-4 font-medium">Status</th>
                    <th class="px-4 py-4 font-medium">Kurir</th>
                    <th class="px-4 py-4 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pakets as $paket)
                    <tr class="border-t border-[#667085]/20 align-top">
                        <td class="whitespace-nowrap px-4 py-4 font-medium">
                            <p>{{ $paket->no_resi }}</p>
                            @if ($paket->perlu_verifikasi)
                                <span
                                    class="mt-2 inline-block rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-900"
                                    title="Berat paket belum tersedia">Perlu verifikasi</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-4 py-4">{{ $paket->tanggal_masuk->format('d/m/Y') }}</td>
                        <td class="px-4 py-4">{{ $paket->pelanggan->nama }}</td>
                        <td class="px-4 py-4">{{ $paket->penerima_nama }}</td>
                        <td class="px-4 py-4">{{ $paket->kota_tujuan }}</td>
                        <td class="px-4 py-4">
                            <span
                                class="inline-block whitespace-nowrap rounded-full px-3 py-1 text-xs font-bold {{ $paket->status_badge_class }}">
                                {{ $paket->status_label }}
                            </span>
                            @if ($paket->status === 'transit' && $paket->transit_tertahan)
                                <p class="mt-2 text-xs font-bold text-amber-900">Transit lebih dari 3 hari</p>
                            @endif
                        </td>
                        <td class="px-4 py-4">{{ $paket->kurir?->nama ?? '—' }}</td>
                        <td class="px-4 py-4">
                            <a href="{{ route('admin.paket.show', $paket) }}"
                                class="inline-block rounded-lg border border-[#667085]/30 px-4 py-2 font-medium">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-10 text-center text-[#667085]">
                            Tidak ada paket yang cocok dengan filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $pakets->links() }}</div>
</x-layouts.admin>
