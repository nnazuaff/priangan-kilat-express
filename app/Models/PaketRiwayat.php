<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaketRiwayat extends Model
{
    protected $table = 'paket_riwayat';

    public const UPDATED_AT = null;

    protected $fillable = [
        'paket_id',
        'user_id',
        'kurir_id',
        'status_dari',
        'status_ke',
        'pelaku_peran',
        'catatan',
        'created_at',
    ];

    public function paket(): BelongsTo
    {
        return $this->belongsTo(Paket::class, 'paket_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kurir(): BelongsTo
    {
        return $this->belongsTo(Kurir::class, 'kurir_id');
    }
}
