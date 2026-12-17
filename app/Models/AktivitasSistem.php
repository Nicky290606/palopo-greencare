<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AktivitasSistem extends Model
{
    protected $table = 'aktivitas_sistems';

    protected $fillable = [
        'user_id',
        'nama_pengguna',
        'aktivitas',
        'modul',
        'deskripsi',
        'subject_type',
        'subject_id',
        'ip_address',
        'user_agent',
        'data_lama',
        'data_baru',
    ];

    protected function casts(): array
    {
        return [
            'data_lama' => 'array',
            'data_baru' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            \App\Models\User::class
        );
    }
}
