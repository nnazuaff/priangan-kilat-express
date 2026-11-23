<x-layouts.kurir title="COD Saya" subtitle="Semua paket COD yang sudah kamu antarkan, beserta status setorannya.">
    <section class="k-cod-total" aria-label="Total COD belum disetor">
        <p>Total yang perlu disetor</p><strong>Rp{{ number_format($totalBelumDisetor, 0, ',', '.') }}</strong>
        <p class="k-cod-explain">Setorkan seluruh nilai COD kepada Admin. Biaya COD sudah dibayar pengirim di loket,
            sehingga tidak dipotong dari uang setoran.</p>
    </section>
    <div class="k-list-head">
        <h2>Paket COD Terkirim</h2><span class="k-count">{{ $pakets->total() }} paket</span>
    </div>
    <section class="k-surface" aria-label="Paket COD yang sudah diantarkan">
        @forelse ($pakets as $paket)
            <article class="k-cod-row">
                <div>
                    <h2 class="k-resi">{{ $paket->no_resi }}</h2>
                    <p class="k-task-name">{{ $paket->penerima_nama }}</p>
                </div>
                <div class="k-cod-meta"><span
                        @class([
                            'k-badge',
                            'k-badge-settled' => $paket->disetor_pada !== null,
                        ])>{{ $paket->disetor_pada ? 'Sudah disetor' : 'Belum disetor' }}</span>
                    <p class="k-money">Rp{{ number_format($paket->nilai_cod, 0, ',', '.') }}</p>
                </div>
            </article>
        @empty
            <div class="k-empty"><x-kurir.icon name="check" />
                <h2>Belum ada paket COD Terkirim</h2>
                <p>Paket COD yang berhasil kamu antarkan akan muncul di sini. Pencatatan setoran dilakukan oleh Admin.
                </p>
            </div>
        @endforelse
    </section>
    <div class="k-pagination">{{ $pakets->links() }}</div>
</x-layouts.kurir>
