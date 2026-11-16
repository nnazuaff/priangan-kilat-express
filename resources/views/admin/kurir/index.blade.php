<x-layouts.admin title="Data Kurir">
    <div class="mb-6 flex justify-end">
        <a href="{{ route('admin.kurir.create') }}" class="rounded-lg bg-[#344054] px-5 py-3 font-bold text-white">
            Tambah Kurir
        </a>
    </div>

    @error('kurir')
        <p role="alert" class="mb-6 rounded-lg bg-red-50 p-4 text-red-800">
            {{ $message }}
        </p>
    @enderror

    <div class="overflow-x-auto rounded-lg border border-[#667085]/30 bg-white">
        <table class="w-full min-w-225 text-left text-sm">
            <thead class="bg-[#344054] text-white">
                <tr>
                    <th class="px-4 py-4 font-medium">Akun</th>
                    <th class="px-4 py-4 font-medium">Kode</th>
                    <th class="px-4 py-4 font-medium">Nama</th>
                    <th class="px-4 py-4 font-medium">Telepon</th>
                    <th class="px-4 py-4 font-medium">Status</th>
                    <th class="px-4 py-4 font-medium">Dikirim</th>
                    <th class="px-4 py-4 font-medium">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($kurirs as $kurir)
                    <tr class="border-t border-[#667085]/20 align-top">
                        <td class="px-4 py-4">
                            @if ($kurir->user_id)
                                <span class="font-medium text-green-700">
                                    Aktif
                                </span>
                            @else
                                <span class="text-[#667085]">
                                    Belum dibuat
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-4">{{ $kurir->kode }}</td>
                        <td class="px-4 py-4">{{ $kurir->nama }}</td>
                        <td class="whitespace-nowrap px-4 py-4">
                            {{ $kurir->telepon }}
                        </td>

                        <td class="px-4 py-4">
                            <span @class([
                                'inline-block rounded-full px-3 py-1 text-xs font-bold',
                                'bg-green-50 text-green-800' => $kurir->aktif,
                                'bg-gray-100 text-gray-600' => !$kurir->aktif,
                            ])>
                                {{ $kurir->aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>

                        <td class="whitespace-nowrap px-4 py-4">
                            {{ $kurir->paket_dikirim_count }} / 20
                        </td>

                        <td class="px-4 py-4">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('admin.kurir.edit', $kurir) }}"
                                    class="rounded-lg border border-[#667085]/30 px-4 py-2 font-medium">
                                    Ubah
                                </a>
                                @if ($kurir->user_id)
                                    <a href="{{ route('admin.kurir.akun.edit-password', $kurir) }}"
                                        class="inline-block rounded-lg border border-[#667085]/30 px-4 py-2 text-sm font-medium">
                                        Reset Password
                                    </a>
                                @else
                                    <a href="{{ route('admin.kurir.akun.create', $kurir) }}"
                                        class="inline-block rounded-lg border border-[#667085]/30 px-4 py-2 text-sm font-medium">
                                        Buat Akun
                                    </a>
                                @endif
                                @if ($kurir->aktif)
                                    <form method="POST" action="{{ route('admin.kurir.nonaktifkan', $kurir) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" @disabled($kurir->paket_dikirim_count > 0)
                                            class="rounded-lg border border-[#667085]/30 px-4 py-2 font-medium disabled:cursor-not-allowed disabled:opacity-40">
                                            Nonaktifkan
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.kurir.aktifkan', $kurir) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="rounded-lg border border-green-300 bg-green-50 px-4 py-2 font-medium text-green-700">
                                            Aktifkan
                                        </button>
                                    </form>
                                @endif
                            </div>

                            @if ($kurir->aktif && $kurir->paket_dikirim_count > 0)
                                <p class="mt-2 text-xs text-[#667085]">
                                    Masih membawa paket Dikirim.
                                </p>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-[#667085]">
                            Belum ada data kurir.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $kurirs->links() }}
    </div>
</x-layouts.admin>
