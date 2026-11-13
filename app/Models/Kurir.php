<?php

namespace App\Models;

use App\Models\Paket;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kurir extends Model
{
    protected $table = 'kurir';

    protected $fillable = [
        'user_id',
        'kode',
        'nama',
        'telepon',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function paket(): HasMany
    {
        return $this->hasMany(Paket::class, 'kurir_id');
    }
}
