<x-layouts.admin title="Impor Data Awal CSV">
    <p class="mb-6 text-sm text-[#667085]">Unggah kurir.csv, pelanggan.csv, dan paket_historis.csv dari folder Data_Awal.
        Berkas master tarif dan data demo bukan untuk formulir ini.</p>
    <section aria-labelledby="proses-impor" class="mb-6 rounded-lg border border-[#667085]/30 bg-white p-6">
        <h2 id="proses-impor" class="mb-3 text-xl font-bold">Proses Impor</h2>
        <ol class="list-decimal space-y-2 pl-5 text-sm">
            <li>Pilih ketiga berkas CSV. Sistem memeriksa kolom berkas sebelum mulai menyimpan data.</li>
            <li>Data kurir dan pelanggan diproses lebih dahulu, lalu paket historis. Nama dan nomor telepon dirapikan;
                nomor resi dan tanggal penerimaan historis tetap dipertahankan.</li>
            <li>Zona kota tujuan diperiksa melalui Pusat Wilayah. Jika zona tidak tersedia, pilih zona manual pada hasil
                impor lalu unggah kembali ketiga berkas yang sama. Data yang sudah berhasil masuk tidak digandakan.</li>
            <li>Periksa hasil setiap berkas dan buka rincian baris untuk mengetahui data yang dilewati atau gagal.</li>
        </ol>
        <p class="mt-4 text-sm text-[#667085]"><strong class="text-[#344054]">Berat historis kosong:</strong> paket tetap
            diimpor dan diberi tanda <strong>perlu verifikasi</strong>. Berat dan ongkir disimpan sebagai belum
            diketahui, tanpa menebak berat atau menganggap ongkirnya Rp0. Tanda ini dapat dilihat pada detail paket dan
            struk.</p>
        <p class="mt-3 text-sm text-[#667085]">Data wajib lain yang kosong atau tidak valid akan menyebabkan baris
            tersebut gagal dan dilaporkan. Resi ganda dilewati agar satu paket tidak tercatat dua kali. Baris lain yang
            valid tetap diproses.</p>
    </section>
    @if ($errors->any())
        <ul role="alert" class="mb-6 list-disc rounded-lg bg-red-50 p-6 text-red-800">
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    @endif
    <form method="POST" action="{{ route('admin.impor.store') }}" enctype="multipart/form-data"
        class="space-y-6 rounded-lg border border-[#667085]/30 bg-white p-8">
        @csrf
        @foreach (['kurir_csv' => 'Kurir', 'pelanggan_csv' => 'Pelanggan', 'paket_csv' => 'Paket Historis'] as $field => $label)
            <div><label for="{{ $field }}" class="mb-2 block font-bold">{{ $label }} (.csv)</label><input
                    id="{{ $field }}" name="{{ $field }}" type="file" accept=".csv,text/csv" required
                    class="block w-full rounded-lg border border-[#667085]/30 p-3"></div>
        @endforeach
        @if (session('hasil_impor.kota_manual'))
            <fieldset class="space-y-4 rounded-lg bg-amber-50 p-6">
                <legend class="font-bold">Zona Manual</legend>
                <p class="text-sm">Kota berikut belum memperoleh zona dari layanan. Pilih zona dan unggah kembali tiga
                    file yang sama. Data yang sudah berhasil masuk tidak akan digandakan.</p>
                @foreach (session('hasil_impor.kota_manual') as $key => $city)
                    <div><label for="zona-{{ $key }}" class="mb-1 block">{{ $city }}</label><select
                            id="zona-{{ $key }}" name="zona_manual[{{ $key }}]" required
                            class="w-full rounded-lg border p-3">
                            <option value="">Pilih zona</option>
                            @foreach ([1 => 'Bandung Raya', 2 => 'Jawa Barat lainnya', 3 => 'Luar Jawa Barat'] as $zone => $name)
                                <option value="{{ $zone }}" @selected(old('zona_manual.' . $key) == $zone)>{{ $zone }} —
                                    {{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endforeach
            </fieldset>
        @endif
        <button class="rounded-lg bg-[#344054] px-6 py-3 font-bold text-white">Impor Data</button>
    </form>
    @if ($hasil = session('hasil_impor'))
        <section role="status" class="mt-8 space-y-6">
            <h2 class="text-xl font-bold">Hasil Impor</h2>
            <p class="text-sm text-[#667085]">Ditambahkan berarti data tersimpan, termasuk paket tanpa berat yang
                bertanda perlu verifikasi. Dilewati berarti data sudah ada atau duplikat. Gagal berarti baris belum
                tersimpan dan alasannya tercantum pada rincian.</p>
            @foreach (['kurir' => 'Kurir', 'pelanggan' => 'Pelanggan', 'paket' => 'Paket'] as $type => $name)
                <div class="rounded-lg border border-[#667085]/30 bg-white p-6">
                    <h3 class="font-bold">{{ $name }}</h3>
                    <p class="mt-2">Ditambahkan: {{ $hasil[$type]['sukses'] }} · Dilewati:
                        {{ $hasil[$type]['duplikat'] }} · Gagal: {{ $hasil[$type]['gagal'] }}</p>
                    @if ($hasil[$type]['pesan'])
                        <details class="mt-4">
                            <summary class="cursor-pointer font-medium">Rincian baris</summary>
                            <ul class="mt-3 max-h-80 list-disc space-y-2 overflow-y-auto pl-5 text-sm">
                                @foreach ($hasil[$type]['pesan'] as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        </details>
                    @endif
                </div>
            @endforeach
        </section>
    @endif
</x-layouts.admin>
