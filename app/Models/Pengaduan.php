<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengaduan extends Model
{
    protected $table = 'pengaduans';

    protected $fillable = [
        'user_id',
        'kategori_id',
        'judul',
        'kategori',
        'deskripsi',
        'lokasi',
        'foto',
        'status',
        'petugas_id',
        'catatan_petugas',
    ];

    /**
     * Relasi dengan masyarakat yang membuat pengaduan.
     */
    public function masyarakat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi dengan petugas yang menangani pengaduan.
     */
    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    /**
     * Relasi dengan kategori master.
     */
    public function kategoriMaster(): BelongsTo
    {
        return $this->belongsTo(WasteCategory::class, 'kategori_id');
    }
}
