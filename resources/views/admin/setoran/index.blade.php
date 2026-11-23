<x-layouts.admin title="Setoran COD">
    <p class="mb-6 text-sm text-[#667085]">Setoran dicatat untuk seluruh nilai COD paket Terkirim. Biaya COD sudah
        dibayar pengirim di loket; nilai setoran tidak dipotong biaya tersebut.</p>
    @if ($errors->any())
        <ul role="alert" class="mb-6 list-disc rounded-lg bg-red-50 p-6 text-red-800">
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    @endif
    <form method="GET" class="mb-6 flex flex-wrap gap-3 rounded-lg border border-[#667085]/30 bg-white p-4">
        <div><label for="kurir_id" class="mb-1 block text-sm">Kurir</label><select id="kurir_id" name="kurir_id"
                class="rounded-lg border p-3">
                <option value="">Semua Kurir</option>
                @foreach ($kurirs as $kurir)
                    <option value="{{ $kurir->id }}" @selected(request('kurir_id') == $kurir->id)>{{ $kurir->kode }} —
                        {{ $kurir->nama }}</option>
                @endforeach
            </select>
        </div>
        <div><label for="setoran" class="mb-1 block text-sm">Status setoran</label><select id="setoran"
                name="setoran" class="rounded-lg border p-3">
                @foreach (['belum' => 'Belum disetor', 'sudah' => 'Sudah disetor', 'semua' => 'Semua'] as $key => $label)
                    <option value="{{ $key }}" @selected($setoran === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button class="self-end rounded-lg bg-[#344054] px-5 py-3 font-bold text-white">Tampilkan</button>
    </form>
    <p class="mb-6 text-lg font-bold">Total nilai COD sesuai filter: Rp{{ number_format($total, 0, ',', '.') }}</p>
    <div class="overflow-x-auto rounded-lg border border-[#667085]/30 bg-white">
        <table class="w-full min-w-200 text-left text-sm">
            <thead class="bg-[#344054] text-white">
                <tr>
                    @foreach (['Resi', 'Kurir', 'Tanggal Masuk', 'Nilai COD', 'Setoran', 'Aksi'] as $head)
                        <th class="px-4 py-4">{{ $head }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse ($pakets as $paket)
                    <tr class="border-t border-[#667085]/20">
                        <td class="px-4 py-4"><a href="{{ route('admin.paket.show', $paket) }}"
                                class="underline">{{ $paket->no_resi }}</a></td>
                        <td class="px-4 py-4">{{ $paket->kurir?->kode ?? 'Tidak tersedia' }}</td>
                        <td class="px-4 py-4">{{ $paket->tanggal_masuk->format('d/m/Y') }}</td>
                        <td class="px-4 py-4">Rp{{ number_format($paket->nilai_cod, 0, ',', '.') }}</td>
                        <td class="px-4 py-4">
                            @if ($paket->disetor_pada)
                                <span class="text-green-700">Sudah disetor</span>
                                <p class="mt-1 text-xs">{{ $paket->disetor_pada->format('d/m/Y H:i') }} ·
                                {{ $paket->penyetor?->nama ?? 'Data historis' }}</p>@else<span
                                    class="text-amber-700">Belum disetor</span>
                            @endif
                        </td>
                        <td class="px-4 py-4">
                            @if (!$paket->disetor_pada)
                                <form method="POST" action="{{ route('admin.setoran.store', $paket) }}">@csrf
                                    @method('PATCH')<button
                                        class="rounded-lg bg-[#344054] px-4 py-2 font-bold text-white">Catat Sudah
                                    Disetor</button></form>@else<span>—</span>
                            @endif
                        </td>
                </tr>@empty<tr>
                        <td colspan="6" class="px-4 py-10 text-center text-[#667085]">Tidak ada paket COD yang sesuai
                            filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $pakets->links() }}</div>
</x-layouts.admin>
