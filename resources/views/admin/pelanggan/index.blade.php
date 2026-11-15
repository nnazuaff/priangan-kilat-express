<x-layouts.admin title="Data Pelanggan">
    <div class="mb-6 flex justify-end">
        <a href="{{ route('admin.pelanggan.create') }}" class="rounded-lg bg-[#344054] px-5 py-3 font-bold text-white">
            Tambah Pelanggan
        </a>
    </div>

    <div class="overflow-x-auto rounded-lg border border-[#667085]/30 bg-white">
        <table class="w-full min-w-190 text-left text-sm">
            <thead class="bg-[#344054] text-white">
                <tr>
                    <th class="px-4 py-4 font-medium">No.</th>
                    <th class="px-4 py-4 font-medium">Nama</th>
                    <th class="px-4 py-4 font-medium">Telepon</th>
                    <th class="px-4 py-4 font-medium">Alamat</th>
                    <th class="px-4 py-4 font-medium">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($pelanggans as $pelanggan)
                    <tr class="border-t border-[#667085]/20 align-top">
                        <td class="px-4 py-4">
                            {{ $pelanggans->firstItem() + $loop->index }}
                        </td>
                        <td class="px-4 py-4">
                            {{ $pelanggan->nama }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-4">
                            {{ $pelanggan->telepon }}
                        </td>
                        <td class="max-w-sm wrap-break-word px-4 py-4">
                            {{ $pelanggan->alamat }}
                        </td>
                        <td class="px-4 py-4">
                            <a href="{{ route('admin.pelanggan.edit', $pelanggan) }}"
                                class="inline-block rounded-lg border border-[#667085]/30 px-4 py-2 font-medium">
                                Ubah
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-[#667085]">
                            Belum ada pelanggan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $pelanggans->links() }}
    </div>
</x-layouts.admin>
