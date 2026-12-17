<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WhatsAppOtp extends Model
{
    /**
     * Nama tabel database.
     */
    protected $table = 'whatsapp_otps';

    /**
     * Kolom yang dapat diisi.
     */
    protected $fillable = [
        'user_id',
        'phone',
        'code_hash',
        'expires_at',
        'attempts',
        'verified_at',
        'last_sent_at',
    ];

    /**
     * Konversi tipe data.
     */
    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'verified_at' => 'datetime',
            'last_sent_at' => 'datetime',
            'attempts' => 'integer',
        ];
    }

    /**
     * Relasi dengan pengguna.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
