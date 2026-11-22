<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cek Resi — Priangan Kilat Express</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F4F6FA] p-6 font-sans text-[#344054]">
    <main class="mx-auto max-w-3xl rounded-lg border border-[#667085]/20 bg-white p-8">

        {{-- Header --}}
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold">Cek Resi</h1>
                <p class="mt-1 text-sm text-[#667085]">Priangan Kilat Express</p>
            </div>
        </div>

        {{-- Form --}}
        <form method="GET" action="{{ route('cek-resi') }}" class="mt-8 flex flex-wrap gap-3">
            <label for="resi" class="sr-only">Nomor resi</label>
            <input id="resi" name="resi" type="text" maxlength="20" value="{{ $resi }}"
                placeholder="PKE-261116-0001" required autofocus
                class="min-w-0 flex-1 rounded-lg border border-[#667085]/30 px-4 py-3 text-base">
            <button type="submit" class="rounded-lg bg-[#344054] px-5 py-3 font-bold text-white">
                Cek Resi
            </button>
        </form>

        @error('resi')
            <p role="alert" class="mt-3 text-sm text-red-700">{{ $message }}</p>
        @enderror

        {{-- Tidak ditemukan --}}
        @if ($dicari && $hasil === null)
            <p role="status" class="mt-8 rounded-lg bg-amber-50 p-4 text-amber-900">
                Nomor resi tidak ditemukan.
            </p>
        @endif

        {{-- Hasil --}}
        @if ($hasil !== null)
            @php
                $steps = [
                    ['key' => 'diterima', 'label' => 'Diterima'],
                    ['key' => 'transit', 'label' => 'Transit'],
                    ['key' => 'dikirim', 'label' => 'Dikirim'],
                    ['key' => 'terkirim', 'label' => 'Terkirim'],
                ];
                $statusNow = $hasil['status'];
                $isProblem = in_array($statusNow, ['gagal_kirim', 'retur'], true);
                $reachedIndex = 0;
                foreach ($steps as $i => $step) {
                    if ($step['key'] === $statusNow) {
                        $reachedIndex = $i;
                        break;
                    }
                }
                if ($isProblem) {
                    $reachedIndex = 2; // sudah sampai Dikirim
                }
                $isFinal = $statusNow === 'terkirim' || $statusNow === 'retur';
            @endphp

            {{-- Kartu status besar --}}
            <section class="mt-8 rounded-lg border border-[#667085]/30 bg-white p-6">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="text-sm text-[#667085]">Nomor Resi</p>
                        <p class="mt-1 text-xl font-bold tracking-wide">{{ $hasil['nomor_resi'] }}</p>
                    </div>
                    <span class="rounded-full px-5 py-2 text-sm font-bold {{ $hasil['status_badge_class'] }}">
                        {{ $hasil['status_label'] }}
                    </span>
                </div>

                {{-- Indikator progres --}}
                @if (!$isProblem)
                    <div class="mt-8">
                        <ol class="flex items-start justify-between gap-2">
                            @foreach ($steps as $i => $step)
                                @php
                                    $done = $i <= $reachedIndex;
                                    $current = $i === $reachedIndex && !$isFinal;
                                @endphp
                                <li class="flex flex-1 flex-col items-center gap-2 text-center">
                                    <span @class([
                                        'flex h-9 w-9 items-center justify-center rounded-full text-sm font-bold',
                                        'bg-[#344054] text-white' => $done,
                                        'bg-[#667085]/15 text-[#667085]' => !$done,
                                    ])>
                                        @if ($done && !$current)
                                            ✓
                                        @else
                                            {{ $i + 1 }}
                                        @endif
                                    </span>
                                    <span @class([
                                        'text-xs font-medium',
                                        'text-[#344054]' => $done,
                                        'text-[#667085]' => !$done,
                                    ])>{{ $step['label'] }}</span>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endif

                {{-- Pesan status --}}
                <p class="mt-6 rounded-lg bg-[#F4F6FA] p-4 text-sm">
                    @switch($statusNow)
                        @case('diterima')
                            Paket sudah diterima di hub dan sedang menunggu proses selanjutnya.
                        @break

                        @case('transit')
                            Paket berada dalam proses transit sebelum ditugaskan kepada kurir.
                        @break

                        @case('dikirim')
                            Paket sedang dibawa kurir menuju alamat penerima.
                        @break

                        @case('terkirim')
                            Paket telah diterima oleh penerima. Status final.
                        @break

                        @case('gagal_kirim')
                            Pengiriman belum berhasil. Admin akan memproses tindak lanjut sesuai batas percobaan pengiriman.
                        @break

                        @case('retur')
                            Paket dikembalikan ke pengirim. Status final.
                        @break

                        @default
                            Status paket sedang diperbarui.
                    @endswitch
                </p>

                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-sm text-[#667085]">Telepon penerima</p>
                        <p class="mt-1 font-bold">{{ $hasil['telepon_samar'] }}</p>
                    </div>
                </div>
            </section>

            {{-- Riwayat --}}
            <section class="mt-8">
                <h2 class="mb-3 text-xl font-bold">Riwayat Status</h2>
                <div class="overflow-x-auto rounded-lg border border-[#667085]/30">
                    <table class="w-full min-w-[450px] text-left text-sm">
                        <thead class="bg-[#344054] text-white">
                            <tr>
                                <th class="p-4 font-medium">Waktu</th>
                                <th class="p-4 font-medium">Status</th>
                                <th class="p-4 font-medium">Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($hasil['riwayat'] as $row)
                                <tr class="border-t border-[#667085]/20 align-top">
                                    <td class="whitespace-nowrap p-4">{{ $row['waktu'] }}</td>
                                    <td class="whitespace-nowrap p-4 font-medium">{{ $row['status'] }}</td>
                                    <td class="p-4">{{ $row['catatan'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="p-6 text-center text-[#667085]">
                                        Belum ada riwayat tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        @endif

    </main>
</body>

</html>
