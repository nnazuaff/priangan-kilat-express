<?php

namespace App\Services;

use App\Models\Kurir;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\TarifZona;
use App\Models\User;
use App\Support\CsvUkk;
use Illuminate\Database\QueryException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class ImporCsvService
{
    public function __construct(private PusatWilayahService $wilayah) {}

    public function impor(UploadedFile $fileKurir, UploadedFile $filePelanggan, UploadedFile $filePaket, User $admin, array $zonaManual = []): array
    {
        abort_unless($admin->isAdmin(), 403);
        $files = ['kurir' => $fileKurir, 'pelanggan' => $filePelanggan, 'paket' => $filePaket];
        $headers = [
            'kurir' => ['kode', 'nama', 'telepon'],
            'pelanggan' => ['nama', 'telepon', 'alamat', 'kota'],
            'paket' => ['no_resi', 'tanggal_terima', 'pengirim', 'penerima', 'telepon_penerima', 'kota_tujuan', 'berat_kg', 'layanan', 'status', 'kode_kurir', 'nilai_cod'],
        ];
        $records = [];
        // Periksa struktur ketiga file sebelum menulis data master.
        foreach ($files as $jenis => $file) {
            try {
                $records[$jenis] = CsvUkk::baca($file->getRealPath(), $headers[$jenis]);
            } catch (RuntimeException $e) {
                throw ValidationException::withMessages([$jenis === 'paket' ? 'paket_csv' : $jenis.'_csv' => $e->getMessage()]);
            }
        }
        $tarifAwal = CsvUkk::tarifAwal();
        if (TarifZona::whereIn('zona', [1, 2, 3])->count() !== 3) {
            throw ValidationException::withMessages(['paket_csv' => 'Jalankan seeder tarif awal sebelum impor.']);
        }
        $kota = [];
        foreach ($records['paket'] as $record) {
            if ($record['data'] && ! Paket::where('no_resi', $record['data']['no_resi'])->exists()) {
                $nama = CsvUkk::nama($record['data']['kota_tujuan']);
                $key = Str::slug($nama);
                if (isset($kota[$key]) && $kota[$key] !== $nama) {
                    throw ValidationException::withMessages(['paket_csv' => 'Nama kota tidak dapat dipetakan secara unik. Periksa penulisannya.']);
                }
                if ($nama !== '' && $key !== '') {
                    $kota[$key] = $nama;
                }
            }
        }
        if (count($kota) > 50) {
            throw ValidationException::withMessages(['paket_csv' => 'Maksimal 50 kota berbeda per unggahan untuk membatasi panggilan layanan.']);
        }
        $zonaApi = $this->wilayah->cariBanyak($kota);
        $hasil = ['kota_manual' => []];
        foreach ($records as $jenis => $baris) {
            $hasil[$jenis] = ['sukses' => 0, 'duplikat' => 0, 'gagal' => 0, 'pesan' => []];
            foreach ($baris as $record) {
                try {
                    if ($record['data'] === null) {
                        throw new RuntimeException('Jumlah kolom tidak sesuai header.');
                    }
                    $row = $record['data'];
                    $inserted = DB::transaction(function () use ($jenis, $row, $admin, $tarifAwal, $zonaApi, $zonaManual, &$hasil) {
                        return match ($jenis) {
                            'kurir' => $this->kurir($row),
                            'pelanggan' => $this->pelanggan($row),
                            'paket' => $this->paket($row, $admin, $tarifAwal, $zonaApi, $zonaManual, $hasil),
                        };
                    }, 5);
                    $hasil[$jenis][$inserted ? 'sukses' : 'duplikat']++;
                    if (! $inserted) {
                        $hasil[$jenis]['pesan'][] = 'Baris '.$record['baris'].': data sudah ada, dilewati.';
                    }
                } catch (ValidationException $e) {
                    $hasil[$jenis]['gagal']++;
                    foreach ($e->errors() as $field => $messages) {
                        foreach ($messages as $message) {
                            $hasil[$jenis]['pesan'][] = 'Baris '.$record['baris'].' ('.$field.'): '.$message;
                        }
                    }
                } catch (QueryException $e) {
                    report($e);
                    $hasil[$jenis]['gagal']++;
                    $hasil[$jenis]['pesan'][] = 'Baris '.$record['baris'].': penyimpanan gagal. Periksa data dan relasi; rincian dicatat pada log server.';
                } catch (\InvalidArgumentException|RuntimeException $e) {
                    $hasil[$jenis]['gagal']++;
                    $hasil[$jenis]['pesan'][] = 'Baris '.$record['baris'].': '.$e->getMessage();
                } catch (Throwable $e) {
                    report($e);
                    $hasil[$jenis]['gagal']++;
                    $hasil[$jenis]['pesan'][] = 'Baris '.$record['baris'].': penyimpanan gagal. Periksa relasi/data sumber; rincian teknis dicatat pada log server.';
                }
            }
        }

        return $hasil;
    }

    private function kurir(array $row): bool
    {
        $data = ['kode' => Str::upper($row['kode']), 'nama' => CsvUkk::nama($row['nama']), 'telepon' => CsvUkk::telepon($row['telepon'])];
        Validator::make($data, ['kode' => 'required|string|max:10', 'nama' => 'required|string|max:50', 'telepon' => 'required|digits_between:10,15'])->validate();
        if (Kurir::where('kode', $data['kode'])->exists()) {
            return false;
        }
        Kurir::create($data + ['aktif' => true]);

        return true;
    }

    private function pelanggan(array $row): bool
    {
        Validator::make($row, ['alamat' => 'required|string', 'kota' => 'nullable|string|max:100'])->validate();
        $nama = CsvUkk::nama($row['nama']);
        $telepon = CsvUkk::telepon($row['telepon']);
        $alamat = trim($row['alamat']);
        $kota = CsvUkk::nama($row['kota']);
        if ($kota !== '' && ! Str::endsWith(Str::lower($alamat), Str::lower($kota))) {
            $alamat .= ', '.$kota;
        }
        $data = compact('nama', 'telepon', 'alamat');
        Validator::make($data, ['nama' => 'required|string|max:50', 'telepon' => 'required|digits_between:10,15', 'alamat' => 'required|string'])->validate();
        $exists = Pelanggan::all(['nama', 'telepon'])->contains(fn ($p) => CsvUkk::nama($p->nama) === $nama && CsvUkk::telepon($p->telepon) === $telepon);
        if ($exists) {
            return false;
        }
        Pelanggan::create($data);

        return true;
    }

    private function paket(array $row, User $admin, array $tarifs, array $api, array $manual, array &$hasil): bool
    {
        if (Paket::where('no_resi', $row['no_resi'])->exists()) {
            return false;
        }
        $data = [
            'no_resi' => $row['no_resi'], 'tanggal_masuk' => $row['tanggal_terima'],
            'penerima_nama' => CsvUkk::nama($row['penerima']),
            'penerima_telepon' => CsvUkk::telepon($row['telepon_penerima']),
            'kota_tujuan' => CsvUkk::nama($row['kota_tujuan']),
            'berat_kg' => $row['berat_kg'] === '' ? null : $row['berat_kg'],
            'layanan' => Str::lower($row['layanan']),
            'status' => Str::lower(str_replace(' ', '_', $row['status'])),
            'nilai_cod' => $row['nilai_cod'],
        ];
        Validator::make($data, [
            'no_resi' => ['required', 'string', 'max:20', 'regex:/^PKE-[0-9]{6}-[0-9]{4,}$/D'],
            'tanggal_masuk' => 'required|date_format:Y-m-d', 'penerima_nama' => 'required|string|max:100',
            'penerima_telepon' => 'required|digits_between:10,15', 'kota_tujuan' => 'required|string|max:100',
            'berat_kg' => 'nullable|numeric|gt:0|decimal:0,2|max:999999.99',
            'layanan' => 'required|in:reguler,express', 'status' => 'required|in:diterima,transit,dikirim,terkirim,gagal_kirim,retur',
            'nilai_cod' => 'required|integer|min:0|max:2147483647',
        ])->validate();
        $pengirim = Pelanggan::all(['id', 'nama'])->filter(fn ($p) => CsvUkk::nama($p->nama) === CsvUkk::nama($row['pengirim']));
        if ($pengirim->count() !== 1) {
            throw new RuntimeException('Pengirim tidak ditemukan atau namanya ambigu; cocokkan data pelanggan.');
        }
        // Gunakan lock yang sama dengan penugasan agar impor tidak melewati kapasitas.
        $kurir = $row['kode_kurir'] !== ''
            ? Kurir::where('kode', Str::upper($row['kode_kurir']))->lockForUpdate()->first()
            : null;
        if (($row['kode_kurir'] !== '' && ! $kurir) || ($data['status'] === 'dikirim' && ! $kurir)
            || ($data['status'] === 'terkirim' && (int) $data['nilai_cod'] > 0 && ! $kurir)) {
            throw new RuntimeException('Kode kurir tidak ditemukan; impor master kurir terlebih dahulu.');
        }
        if ($data['status'] === 'dikirim') {
            if (! $kurir->aktif) {
                throw new RuntimeException('Kurir nonaktif tidak dapat menerima paket berstatus Dikirim.');
            }
            if ($kurir->paket()->where('status', 'dikirim')->lockForUpdate()->get(['id'])->count() >= 20) {
                throw new RuntimeException('Kurir sudah membawa maksimal 20 paket berstatus Dikirim.');
            }
        }
        $gagal = $data['status'] === 'retur' ? 2 : 0;
        if ($data['status'] === 'gagal_kirim') {
            $gagal = $row['jumlah_gagal'] ?? null;
            Validator::make(['jumlah_gagal' => $gagal], ['jumlah_gagal' => 'required|integer|between:1,2'])->validate();
        }
        $key = Str::slug($data['kota_tujuan']);
        if ($key === '') {
            throw new RuntimeException('Nama kota tidak valid.');
        }
        $zonaApi = $api[$key] ?? null;
        $zona = $zonaApi ?? ($manual[$key] ?? null);
        if (! in_array((string) $zona, ['1', '2', '3'], true)) {
            $hasil['kota_manual'][$key] = $data['kota_tujuan'];
            throw new RuntimeException('Zona '.$data['kota_tujuan'].' belum tersedia. Pilih zona manual pada ringkasan lalu unggah ulang file yang sama.');
        }
        $zona = (int) $zona;
        $biaya = BiayaPaketService::hitung($data['berat_kg'], $data['layanan'], $tarifs[$zona], (int) $data['nilai_cod']);
        $paket = Paket::create($data + $biaya + [
            'pelanggan_id' => $pengirim->first()->id, 'kurir_id' => $kurir?->id,
            'dibuat_oleh' => $admin->id, 'penerima_alamat' => null,
            'zona' => $zona, 'zona_manual' => $zonaApi === null,
            'tarif_per_kg' => $tarifs[$zona], 'perlu_verifikasi' => $data['berat_kg'] === null,
            'jumlah_gagal' => $gagal,
            'disetor_pada' => $data['status'] === 'terkirim' && (int) $data['nilai_cod'] > 0 ? now() : null,
        ]);
        $paket->riwayat()->create([
            'user_id' => $admin->id, 'kurir_id' => $kurir?->id, 'status_ke' => $data['status'],
            'pelaku_peran' => 'sistem',
            'catatan' => 'Data historis diimpor; waktu catatan adalah waktu impor, bukan waktu pengantaran. Harga direkonstruksi dari tarif awal.',
        ]);

        return true;
    }
}
