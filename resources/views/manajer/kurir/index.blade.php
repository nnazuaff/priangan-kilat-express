<x-layouts.manajer title="Data Kurir">
    <p class="mb-6 text-sm text-[#667085]">Lihat kontak, status keaktifan, dan paket yang sedang dibawa kurir. Perubahan
        data dan akun dikelola oleh Admin.</p>

    <form method="GET" action="{{ route('manajer.kurir.index') }}"
        class="mb-6 flex flex-wrap items-end gap-3 rounded-lg border border-[#667085]/30 bg-white p-4">
        <div class="min-w-0 flex-1 sm:max-w-md">
            <label for="q" class="mb-2 block text-sm font-bold">Cari kurir</label>
            <input id="q" name="q" type="search" maxlength="100" value="{{ $q }}"
                placeholder="Kode, nama, atau telepon" class="w-full rounded-lg border border-[#667085]/30 px-4 py-3">
        </div>
        <button type="submit" class="rounded-lg bg-[#344054] px-5 py-3 font-bold text-white">Cari</button>
        @if ($q !== '')
            <a href="{{ route('manajer.kurir.index') }}" class="px-3 py-3 text-sm font-medium underline">Hapus
                pencarian</a>
        @endif
    </form>

    <p class="mb-4 text-sm text-[#667085]">{{ number_format($kurirs->total(), 0, ',', '.') }}
        kurir{{ $q !== '' ? ' ditemukan' : ' tercatat' }}. Kurir nonaktif tetap ditampilkan.</p>
    <div class="overflow-x-auto rounded-lg border border-[#667085]/30 bg-white">
        <table class="w-full min-w-190 text-left text-sm">
            <thead class="bg-[#344054] text-white">
                <tr>
                    <th scope="col" class="px-4 py-4 font-medium">Kode</th>
                    <th scope="col" class="px-4 py-4 font-medium">Nama</th>
                    <th scope="col" class="px-4 py-4 font-medium">Telepon</th>
                    <th scope="col" class="px-4 py-4 font-medium">Status</th>
                    <th scope="col" class="px-4 py-4 font-medium">Dikirim</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kurirs as $kurir)
                    <tr class="border-t border-[#667085]/20 align-top">
                        <td class="px-4 py-4">{{ $kurir->kode }}</td>
                        <td class="px-4 py-4">{{ $kurir->nama }}</td>
                        <td class="whitespace-nowrap px-4 py-4">{{ $kurir->telepon }}</td>
                        <td class="px-4 py-4">
                            <span @class([
                                'inline-block rounded-full px-3 py-1 text-xs font-bold',
                                'bg-green-50 text-green-800' => $kurir->aktif,
                                'bg-gray-100 text-gray-600' => !$kurir->aktif,
                            ])>{{ $kurir->aktif ? 'Aktif' : 'Nonaktif' }}</span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-4">{{ $kurir->paket_dikirim_count }} / 20</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-[#667085]">
                            {{ $q !== '' ? 'Tidak ada kurir yang cocok. Coba kode atau nama lain.' : 'Belum ada data kurir.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $kurirs->links() }}</div>
</x-layouts.manajer>
