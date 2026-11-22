<?php

namespace App\Models;

use App\Services\BiayaPaketService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Paket extends Model
{
    protected $table = 'paket';

    protected $fillable = [
        'no_resi',
        'pelanggan_id',
        'zona',
        'kurir_id',
        'dibuat_oleh',
        'disetor_oleh',
        'tanggal_masuk',
        'penerima_nama',
        'penerima_telepon',
        'penerima_alamat',
        'kota_tujuan',
        'zona_manual',
        'berat_kg',
        'panjang_cm',
        'lebar_cm',
        'tinggi_cm',
        'berat_tagih',
        'perlu_verifikasi',
        'layanan',
        'tarif_per_kg',
        'ongkir',
        'nilai_cod',
        'biaya_cod',
        'nilai_barang',
        'biaya_asuransi',
        'status',
        'jumlah_gagal',
        'disetor_pada',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date',
            'zona_manual' => 'boolean',
            'berat_kg' => 'decimal:2',
            'panjang_cm' => 'decimal:2',
            'lebar_cm' => 'decimal:2',
            'tinggi_cm' => 'decimal:2',
            'perlu_verifikasi' => 'boolean',
            'disetor_pada' => 'datetime',
            'jumlah_gagal' => 'integer',
        ];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function tarifZona(): BelongsTo
    {
        return $this->belongsTo(TarifZona::class, 'zona', 'zona');
    }

    public function kurir(): BelongsTo
    {
        return $this->belongsTo(Kurir::class, 'kurir_id');
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function penyetor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disetor_oleh');
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(PaketRiwayat::class, 'paket_id')->latest('id');
    }

    public function riwayatTransitTertahan(): HasMany
    {
        return $this->hasMany(PaketRiwayat::class, 'paket_id')
            ->where('status_dari', 'diterima')
            ->where('status_ke', 'transit')
            ->where('pelaku_peran', 'admin')
            ->where('created_at', '<', now()->subHours(72));
    }

    public function scopePerluVerifikasi(Builder $query): Builder
    {
        return $query->where('perlu_verifikasi', true);
    }

    public function scopeSiapDitugaskan(Builder $query): Builder
    {
        return $query->where(function (Builder $query) {
            $query->where('status', 'transit')
                ->orWhere(function (Builder $query) {
                    $query->where('status', 'gagal_kirim')->where('jumlah_gagal', '<', 2);
                });
        });
    }

    public function scopeTransitTertahan(Builder $query): Builder
    {
        return $query->where('status', 'transit')->whereHas('riwayatTransitTertahan');
    }

    public function scopeCodTerkirim(Builder $query): Builder
    {
        return $query->where('status', 'terkirim')->where('nilai_cod', '>', 0);
    }

    public function getBeratVolumetrikAttribute(): ?float
    {
        $volume = BiayaPaketService::volumeDimensi($this->panjang_cm, $this->lebar_cm, $this->tinggi_cm);

        return $volume === null ? null : $volume / BiayaPaketService::PEMBAGI_VOLUME;
    }

    public function getTotalBayarLoketAttribute(): ?int
    {
        if ($this->ongkir === null || $this->biaya_cod === null) {
            return null;
        }

        return $this->ongkir + $this->biaya_cod + $this->biaya_asuransi;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'diterima' => 'Diterima',
            'transit' => 'Transit',
            'dikirim' => 'Dikirim',
            'terkirim' => 'Terkirim',
            'gagal_kirim' => 'Gagal Kirim',
            'retur' => 'Retur',
            default => ucfirst((string) $this->status),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'diterima' => 'bg-[#E8EEF9] text-[#31528F]',
            'dikirim' => 'bg-[#42E8FF]/12 text-[#235BC1]',
            'transit' => 'bg-[#FFB700]/[0.265] text-[#D37F06]',
            'gagal_kirim' => 'bg-[#F9E8E8] text-[#8F3131]',
            'terkirim' => 'bg-[#E8F9F2] text-[#318F40]',
            'retur' => 'bg-[#EDE8F9] text-[#6E318F]',
            default => 'bg-[#E8EEF9] text-[#31528F]',
        };
    }
}
