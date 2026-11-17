<x-layouts.admin title="Penugasan Kurir">

    <div class="mb-6">
        <p class="text-sm text-[#667085]">
            Daftar paket yang siap ditugaskan kepada kurir.
            Hanya paket Transit dan Gagal Kirim yang memenuhi
            syarat pengiriman ulang yang ditampilkan.
        </p>
    </div>

    <div class="overflow-x-auto rounded-lg border border-[#667085]/30 bg-white">

        <table class="w-full min-w-225 text-left text-sm">
            <thead class="bg-[#344054] text-white">
                <tr>
                    <th class="px-4 py-4 font-medium">
                        No. Resi
                    </th>
                    <th class="px-4 py-4 font-medium">
                        Pengirim
                    </th>
                    <th class="px-4 py-4 font-medium">
                        Penerima
                    </th>
                    <th class="px-4 py-4 font-medium">
                        Kota Tujuan
                    </th>
                    <th class="px-4 py-4 font-medium">
                        Status
                    </th>
                    <th class="px-4 py-4 font-medium">
                        Gagal Kirim
                    </th>
                    <th class="px-4 py-4 font-medium">
                        Aksi
                    </th>
                </tr>
            </thead>

            <tbody>
                @forelse ($pakets as $paket)
                    <tr class="border-t border-[#667085]/20">

                        <td class="px-4 py-4 font-medium">
                            {{ $paket->no_resi }}
                        </td>

                        <td class="px-4 py-4">
                            {{ $paket->pelanggan->nama }}
                        </td>

                        <td class="px-4 py-4">
                            {{ $paket->penerima_nama }}
                        </td>

                        <td class="px-4 py-4">
                            {{ $paket->kota_tujuan }}
                        </td>

                        <td class="px-4 py-4">
                            <span
                                class="inline-block whitespace-nowrap rounded-full px-3 py-1 text-xs font-bold {{ $paket->status_badge_class }}">
                                {{ $paket->status_label }}
                            </span>
                        </td>

                        <td class="px-4 py-4">
                            {{ $paket->jumlah_gagal }} / 2
                        </td>

                        <td class="px-4 py-4">
                            <a href="{{ route('admin.penugasan.create', $paket) }}"
                                class="inline-block whitespace-nowrap rounded-lg bg-[#344054] px-4 py-2 font-medium text-white">
                                {{ $paket->status === 'gagal_kirim' ? 'Kirim Ulang' : 'Tugaskan' }}
                            </a>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-[#667085]">
                            Tidak ada paket yang menunggu penugasan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $pakets->links() }}
    </div>

</x-layouts.admin>
