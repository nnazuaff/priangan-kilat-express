<x-layouts.kurir title="Tugas Saya" subtitle="Antarkan paket, lalu catat hasil pengirimannya di sini.">
    <div class="k-list-head">
        <h2>Siap diantar</h2><span class="k-count">{{ $pakets->total() }} paket</span>
    </div>
    <section class="k-surface" aria-label="Paket yang ditugaskan">
        @forelse ($pakets as $paket)
            <article class="k-task">
                <div class="k-task-top">
                    <h2 class="k-resi">{{ $paket->no_resi }}</h2><span class="k-badge">Dikirim</span>
                </div>
                <div class="k-task-content">
                    <div class="k-task-body">
                        <x-kurir.icon name="pin" />
                        <div>
                            <p class="k-task-name">{{ $paket->penerima_nama }}</p>
                            <p class="k-task-address">
                                {{ $paket->penerima_alamat ?: 'Alamat belum tersedia' }}<br>{{ $paket->kota_tujuan }}
                            </p>
                        </div>
                    </div>
                    <div class="k-task-foot">
                        <p class="k-money">
                            <small>{{ $paket->nilai_cod > 0 ? 'Tagih COD' : 'Pembayaran' }}</small>{{ $paket->nilai_cod > 0 ? 'Rp' . number_format($paket->nilai_cod, 0, ',', '.') : 'Tanpa COD' }}
                        </p>
                        <a class="k-button k-button-secondary" href="{{ route('kurir.tugas.show', $paket) }}"
                            aria-label="Lihat tugas {{ $paket->no_resi }}">Lihat tugas<x-kurir.icon
                                name="arrow" /></a>
                    </div>
                </div>
            </article>
        @empty
            <div class="k-empty"><x-kurir.icon name="check" />
                <h2>Semua tugas sudah selesai</h2>
                <p>Belum ada paket yang perlu diantar. Penugasan baru dari Admin akan muncul di sini.</p>
            </div>
        @endforelse
    </section>
    <div class="k-pagination">{{ $pakets->links() }}</div>
</x-layouts.kurir>
