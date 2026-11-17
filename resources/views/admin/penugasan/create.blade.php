<x-layouts.admin title="Penugasan Kurir">

    <div class="grid items-start gap-8 xl:grid-cols-2">

        {{-- Informasi paket --}}
        <section class="rounded-lg border border-[#667085]/30 bg-white p-8">

            <h2 class="mb-6 text-xl font-bold">
                Informasi Paket
            </h2>

            <dl class="space-y-5 text-sm">

                <div>
                    <dt class="mb-1 text-[#667085]">
                        Nomor Resi
                    </dt>

                    <dd class="font-bold">
                        {{ $paket->no_resi }}
                    </dd>
                </div>

                <div>
                    <dt class="mb-1 text-[#667085]">
                        Pengirim
                    </dt>

                    <dd class="font-semibold">
                        {{ $paket->pelanggan->nama }}
                    </dd>
                </div>

                <div>
                    <dt class="mb-1 text-[#667085]">
                        Penerima
                    </dt>

                    <dd class="font-semibold">
                        {{ $paket->penerima_nama }}
                    </dd>
                </div>

                <div>
                    <dt class="mb-1 text-[#667085]">
                        Kota Tujuan
                    </dt>

                    <dd class="font-semibold">
                        {{ $paket->kota_tujuan }}
                    </dd>
                </div>

                <div>
                    <dt class="mb-1 text-[#667085]">
                        Status Saat Ini
                    </dt>

                    <dd>
                        <span
                            class="inline-block rounded-full px-3 py-1 text-xs font-bold {{ $paket->status_badge_class }}">
                            {{ $paket->status_label }}
                        </span>
                    </dd>
                </div>

                @if ($paket->status === 'gagal_kirim')
                    <div>
                        <dt class="mb-1 text-[#667085]">
                            Jumlah Gagal Kirim
                        </dt>

                        <dd class="font-semibold">
                            {{ $paket->jumlah_gagal }} dari 2 kali
                        </dd>
                    </div>

                    <div>
                        <dt class="mb-1 text-[#667085]">
                            Kurir Sebelumnya
                        </dt>

                        <dd class="font-semibold">
                            {{ $paket->kurir?->nama ?? 'Tidak tersedia' }}
                        </dd>
                    </div>
                @endif

            </dl>
        </section>

        {{-- Form penugasan --}}
        <section class="rounded-lg border border-[#667085]/30 bg-white p-8">

            <h2 class="mb-6 text-xl font-bold">
                Pilih Kurir
            </h2>

            @error('paket')
                <p role="alert" class="mb-5 rounded-lg bg-red-50 p-4 text-sm text-red-700">
                    {{ $message }}
                </p>
            @enderror

            <form method="POST" action="{{ route('admin.penugasan.store', $paket) }}" class="space-y-6">
                @csrf

                <div>
                    <label for="kurir_id" class="mb-2 block font-bold">
                        Kurir
                    </label>

                    <select id="kurir_id" name="kurir_id" required
                        class="w-full rounded-lg border border-[#667085]/30 bg-[#F4F6FA]/40 px-4 py-3">
                        <option value="">
                            Pilih kurir
                        </option>

                        @foreach ($kurirs as $kurir)
                            <option value="{{ $kurir->id }}" @selected(old('kurir_id') == $kurir->id)
                                @disabled($kurir->paket_dikirim_count >= 20)>
                                {{ $kurir->kode }}
                                - {{ $kurir->nama }}
                                ({{ $kurir->paket_dikirim_count }}/20)
                                {{ $kurir->paket_dikirim_count >= 20 ? '- Penuh' : '' }}
                            </option>
                        @endforeach
                    </select>

                    @error('kurir_id')
                        <p class="mt-2 text-sm text-red-700">
                            {{ $message }}
                        </p>
                    @enderror

                    <p class="mt-2 text-sm text-[#667085]">
                        Hanya kurir aktif yang ditampilkan.
                        Kapasitas maksimal 20 paket berstatus Dikirim.
                    </p>
                </div>

                <div>
                    <label for="catatan" class="mb-2 block font-bold">
                        Catatan (Opsional)
                    </label>

                    <textarea id="catatan" name="catatan" rows="4" maxlength="1000"
                        class="w-full rounded-lg border border-[#667085]/30 bg-[#F4F6FA]/40 px-4 py-3">{{ old('catatan') }}</textarea>

                    @error('catatan')
                        <p class="mt-2 text-sm text-red-700">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="rounded-lg bg-[#F4F6FA] p-4 text-sm leading-relaxed">
                    Setelah penugasan berhasil, status paket
                    otomatis berubah menjadi
                    <strong>Dikirim</strong>
                    dan perubahan dicatat dalam riwayat.
                </div>

                <div class="flex justify-end gap-3 pt-4">

                    <a href="{{ route('admin.penugasan.index') }}"
                        class="rounded-lg border border-[#667085]/30 px-5 py-3 font-bold">
                        Batal
                    </a>

                    <button type="submit" class="rounded-lg bg-[#344054] px-5 py-3 font-bold text-white">
                        {{ $paket->status === 'gagal_kirim' ? 'Kirim Ulang' : 'Tugaskan Paket' }}
                    </button>

                </div>
            </form>
        </section>

    </div>

</x-layouts.admin>
