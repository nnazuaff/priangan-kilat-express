<x-layouts.manajer title="Data Pelanggan">
    <p class="mb-6 text-sm text-[#667085]">Lihat data pengirim yang tercatat. Penambahan dan perubahan data dikelola oleh
        Admin.</p>

    <form method="GET" action="{{ route('manajer.pelanggan.index') }}"
        class="mb-6 flex flex-wrap items-end gap-3 rounded-lg border border-[#667085]/30 bg-white p-4">
        <div class="min-w-0 flex-1 sm:max-w-md">
            <label for="q" class="mb-2 block text-sm font-bold">Cari pelanggan</label>
            <input id="q" name="q" type="search" maxlength="100" value="{{ $q }}"
                placeholder="Nama, telepon, atau alamat" class="w-full rounded-lg border border-[#667085]/30 px-4 py-3">
        </div>
        <button type="submit" class="rounded-lg bg-[#344054] px-5 py-3 font-bold text-white">Cari</button>
        @if ($q !== '')
            <a href="{{ route('manajer.pelanggan.index') }}" class="px-3 py-3 text-sm font-medium underline">Hapus
                pencarian</a>
        @endif
    </form>

    <p class="mb-4 text-sm text-[#667085]">{{ number_format($pelanggans->total(), 0, ',', '.') }}
        pelanggan{{ $q !== '' ? ' ditemukan' : ' tercatat' }}.</p>
    <div class="overflow-x-auto rounded-lg border border-[#667085]/30 bg-white">
        <table class="w-full min-w-190 text-left text-sm">
            <thead class="bg-[#344054] text-white">
                <tr>
                    <th scope="col" class="px-4 py-4 font-medium">No.</th>
                    <th scope="col" class="px-4 py-4 font-medium">Nama</th>
                    <th scope="col" class="px-4 py-4 font-medium">Telepon</th>
                    <th scope="col" class="px-4 py-4 font-medium">Alamat</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pelanggans as $pelanggan)
                    <tr class="border-t border-[#667085]/20 align-top">
                        <td class="px-4 py-4">{{ $pelanggans->firstItem() + $loop->index }}</td>
                        <td class="px-4 py-4">{{ $pelanggan->nama }}</td>
                        <td class="whitespace-nowrap px-4 py-4">{{ $pelanggan->telepon }}</td>
                        <td class="max-w-sm wrap-break-word px-4 py-4">{{ $pelanggan->alamat }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-10 text-center text-[#667085]">
                            {{ $q !== '' ? 'Tidak ada pelanggan yang cocok. Coba nama atau nomor telepon lain.' : 'Belum ada data pelanggan.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $pelanggans->links() }}</div>
</x-layouts.manajer>
