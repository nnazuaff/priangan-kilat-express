<x-layouts.admin title="Daftar Paket">
    <div class="mb-6 flex justify-end">
        <a href="{{ route('admin.paket.create') }}" class="rounded-lg bg-[#344054] px-5 py-3 font-bold text-white">
            Input Paket
        </a>
    </div>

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
                        <td class="whitespace-nowrap px-4 py-4 font-medium">{{ $paket->no_resi }}</td>
                        <td class="whitespace-nowrap px-4 py-4">{{ $paket->tanggal_masuk->format('d/m/Y') }}</td>
                        <td class="px-4 py-4">{{ $paket->pelanggan->nama }}</td>
                        <td class="px-4 py-4">{{ $paket->penerima_nama }}</td>
                        <td class="px-4 py-4">{{ $paket->kota_tujuan }}</td>
                        <td class="px-4 py-4">
                            <span
                                class="inline-block whitespace-nowrap rounded-full px-3 py-1 text-xs font-bold {{ $paket->status_badge_class }}">
                                {{ $paket->status_label }}
                            </span>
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
                        <td colspan="8" class="px-4 py-10 text-center text-[#667085]">Belum ada paket.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $pakets->links() }}</div>
</x-layouts.admin>
