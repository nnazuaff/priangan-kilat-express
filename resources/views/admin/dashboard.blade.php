<x-layouts.admin title="Dashboard Admin">
    @php
        $kartu = [
            [
                'judul' => 'Perlu verifikasi',
                'jumlah' => $perluVerifikasi,
                'keterangan' => 'Paket dengan berat belum diketahui.',
                'tujuan' => route('admin.paket.index', ['perlu_verifikasi' => 1]),
                'aksi' => 'Lihat paket tanpa berat',
            ],
            [
                'judul' => 'Siap ditugaskan',
                'jumlah' => $siapDitugaskan,
                'keterangan' => 'Paket Transit atau masih bisa dikirim ulang.',
                'tujuan' => route('admin.penugasan.index'),
                'aksi' => 'Buka penugasan',
            ],
            [
                'judul' => 'Transit lebih dari 3 hari',
                'jumlah' => $transitTertahan,
                'keterangan' => 'Paket masih Transit lebih dari 72 jam.',
                'tujuan' => route('admin.paket.index', ['transit_tertahan' => 1]),
                'aksi' => 'Lihat paket tertahan',
            ],
            [
                'judul' => 'COD belum disetor',
                'jumlah' => $codBelumDisetor,
                'keterangan' => 'Paket COD Terkirim yang menunggu setoran.',
                'tujuan' => route('admin.setoran.index', ['setoran' => 'belum']),
                'aksi' => 'Buka daftar setoran',
            ],
        ];
    @endphp

    <div class="mb-6 flex flex-wrap items-center gap-3">
        <a href="{{ route('admin.paket.create') }}"
            class="rounded-lg bg-[#344054] px-5 py-3 font-bold text-white hover:bg-[#26354b]">Input Paket</a>
        <a href="{{ route('admin.paket.index') }}"
            class="rounded-lg border border-[#667085]/30 bg-white px-5 py-3 font-semibold hover:border-[#344054]">Daftar
            Paket</a>
    </div>

    <ul class="grid gap-4 sm:grid-cols-2 2xl:grid-cols-4" aria-label="Ringkasan pekerjaan">
        @foreach ($kartu as $item)
            <li>
                <a href="{{ $item['tujuan'] }}"
                    class="group flex h-full min-w-0 flex-col rounded-lg border border-[#667085]/30 bg-white p-5
                        hover:border-[#344054] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#344054]">
                    <h2 class="text-sm font-semibold">{{ $item['judul'] }}</h2>
                    <p class="mt-2 text-3xl font-bold tabular-nums">{{ number_format($item['jumlah'], 0, ',', '.') }}
                    </p>
                    <p class="mt-2 grow text-sm text-[#667085]">{{ $item['keterangan'] }}</p>
                    <span class="mt-5 text-sm font-semibold group-hover:underline">
                        {{ $item['aksi'] }} <span aria-hidden="true">→</span>
                    </span>
                </a>
            </li>
        @endforeach
    </ul>
</x-layouts.admin>
