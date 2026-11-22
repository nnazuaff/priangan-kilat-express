<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\TarifZona;
use App\Services\PaketService;
use App\Services\PusatWilayahService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaketController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:diterima,transit,dikirim,terkirim,gagal_kirim,retur'],
            'perlu_verifikasi' => ['nullable', Rule::in(['1'])],
            'transit_tertahan' => ['nullable', Rule::in(['1'])],
            'kurir_id' => ['nullable', 'integer', 'exists:kurir,id'],
            'dari' => ['nullable', 'date_format:Y-m-d'],
            'sampai' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $query = Paket::with(['pelanggan', 'kurir'])
            ->withExists('riwayatTransitTertahan as transit_tertahan');

        if (!empty($filters['q'])) {
            $q = trim($filters['q']);
            $query->where(function ($sub) use ($q) {
                $sub->where('no_resi', 'like', "%{$q}%")
                    ->orWhere('penerima_nama', 'like', "%{$q}%")
                    ->orWhere('penerima_telepon', 'like', "%{$q}%")
                    ->orWhereHas('pelanggan', fn($p) => $p->where('nama', 'like', "%{$q}%"));
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['perlu_verifikasi'])) {
            $query->perluVerifikasi();
        }

        if (!empty($filters['transit_tertahan'])) {
            $query->transitTertahan();
        }

        if (!empty($filters['kurir_id'])) {
            $query->where('kurir_id', $filters['kurir_id']);
        }

        if (!empty($filters['dari'])) {
            $query->whereDate('tanggal_masuk', '>=', $filters['dari']);
        }

        if (!empty($filters['sampai'])) {
            $query->whereDate('tanggal_masuk', '<=', $filters['sampai']);
        }

        $pakets = $query->orderByDesc('tanggal_masuk')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();   // ← penting: pagination bawa filter

        $kurirs = \App\Models\Kurir::orderBy('kode')->get(['id', 'kode', 'nama']);

        return view('admin.paket.index', compact('pakets', 'kurirs', 'filters'));
    }

    public function create(): View
    {
        $pelanggans = Pelanggan::orderBy('nama')->get();
        $tarifs = TarifZona::orderBy('zona')->pluck('harga_per_kg', 'zona');

        return view('admin.paket.create', compact('pelanggans', 'tarifs'));
    }

    public function cekZona(Request $request, PusatWilayahService $wilayah): JsonResponse
    {
        $data = $request->validate([
            'kota' => ['required', 'string', 'max:100'],
        ], ['kota.required' => 'Isi kota tujuan sebelum mengecek zona.']);
        $zona = $wilayah->cariZona($data['kota']);

        return response()->json([
            'zona' => $zona,
            'manual' => $zona === null,
            'pesan' => $zona === null
                ? 'Layanan tidak tersedia atau kota tidak dikenali. Pilih zona secara manual.'
                : 'Zona ' . $zona . ' ditemukan dari Pusat Wilayah.',
        ]);
    }

    public function store(Request $request, PaketService $service): RedirectResponse
    {
        $data = $request->validate([
            'pelanggan_id' => ['required', 'integer', Rule::exists('pelanggan', 'id')],
            'penerima_nama' => ['required', 'string', 'max:100'],
            'penerima_telepon' => ['required', 'string', 'digits_between:10,15'],
            'penerima_alamat' => ['required', 'string'],
            'kota_tujuan' => ['required', 'string', 'max:100'],
            'berat_kg' => ['required', 'numeric', 'gt:0', 'decimal:0,2', 'max:999999.99'],
            'panjang_cm' => ['nullable', 'required_with:lebar_cm,tinggi_cm', 'numeric', 'gt:0', 'decimal:0,2', 'max:9999.99'],
            'lebar_cm' => ['nullable', 'required_with:panjang_cm,tinggi_cm', 'numeric', 'gt:0', 'decimal:0,2', 'max:9999.99'],
            'tinggi_cm' => ['nullable', 'required_with:panjang_cm,lebar_cm', 'numeric', 'gt:0', 'decimal:0,2', 'max:9999.99'],
            'layanan' => ['required', Rule::in(['reguler', 'express'])],
            'nilai_cod' => ['nullable', 'integer', 'min:0', 'max:2147483647'],
            'asuransikan' => ['sometimes', 'boolean'],
            'nilai_barang' => [Rule::excludeIf(fn() => !$request->boolean('asuransikan')), 'required', 'integer', 'min:1', 'max:2147483647'],
            'zona' => ['nullable', 'integer', Rule::in([1, 2, 3])],
        ], [
            'required' => ':attribute wajib diisi.',
            'required_with' => 'Isi ketiga dimensi jika salah satunya diisi.',
            'string' => ':attribute harus berupa teks.',
            'integer' => ':attribute harus berupa bilangan bulat.',
            'numeric' => ':attribute harus berupa angka.',
            'pelanggan_id.exists' => 'Pilih pengirim dari data pelanggan yang tersedia.',
            'penerima_telepon.digits_between' => 'Telepon penerima hanya boleh berisi angka, sepanjang 10–15 digit.',
            'berat_kg.gt' => 'Berat paket harus lebih dari 0 kg.',
            'berat_kg.decimal' => 'Berat paket maksimal dua angka di belakang koma.',
            'berat_kg.max' => 'Berat paket melampaui kapasitas kolom database.',
            'nilai_cod.min' => 'Nilai COD tidak boleh negatif.',
            'nilai_cod.max' => 'Nilai COD melampaui kapasitas kolom database.',
            'nilai_barang.min' => 'Nilai barang harus lebih dari Rp0.',
            'nilai_barang.max' => 'Nilai barang melampaui kapasitas kolom database.',
            'zona.in' => 'Zona manual harus 1, 2, atau 3.',
            'layanan.in' => 'Layanan harus Reguler atau Express.',
        ], [
            'pelanggan_id' => 'Pengirim',
            'penerima_nama' => 'Nama penerima',
            'penerima_telepon' => 'Telepon penerima',
            'penerima_alamat' => 'Alamat penerima',
            'kota_tujuan' => 'Kota tujuan',
            'berat_kg' => 'Berat paket',
            'panjang_cm' => 'Panjang',
            'lebar_cm' => 'Lebar',
            'tinggi_cm' => 'Tinggi',
            'nilai_cod' => 'Nilai COD',
            'asuransikan' => 'Pilihan asuransi',
            'nilai_barang' => 'Nilai barang',
            'layanan' => 'Layanan',
            'zona' => 'Zona manual',
        ]);

        $paket = $service->buat($data, $request->user());

        return redirect()->route('admin.paket.struk', $paket)
            ->with('success', 'Paket berhasil dicatat. Nomor resi: ' . $paket->no_resi);
    }

    public function show(Paket $paket): View
    {
        $paket->load(['pelanggan', 'kurir', 'pembuat', 'riwayat.user']);
        $paket->loadExists('riwayatTransitTertahan as transit_tertahan');

        return view('admin.paket.show', compact('paket'));
    }

    public function struk(Paket $paket): View
    {
        $paket->load(['pelanggan', 'pembuat']);

        return view('admin.paket.struk', compact('paket'));
    }

    public function transit(Request $request, Paket $paket, PaketService $service): RedirectResponse
    {
        return $this->ubahStatus($request, $paket, $service, 'transit');
    }

    public function retur(Request $request, Paket $paket, PaketService $service): RedirectResponse
    {
        return $this->ubahStatus($request, $paket, $service, 'retur');
    }

    private function ubahStatus(Request $request, Paket $paket, PaketService $service, string $tujuan): RedirectResponse
    {
        $data = $request->validate(['catatan' => ['nullable', 'string']]);
        $service->ubahStatus($paket, $request->user(), $tujuan, $data['catatan'] ?? null);

        return redirect()->route('admin.paket.show', $paket)
            ->with('success', 'Status paket berhasil diubah menjadi ' . ucfirst($tujuan) . '.');
    }
}
