<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WasteCategory extends Model
{
    protected $table = 'waste_categories';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Relasi dengan laporan lama (waste_reports).
     */
    public function reports(): HasMany
    {
        return $this->hasMany(WasteReport::class);
    }

    /**
     * Relasi dengan pengaduan Palopo GreenCare.
     */
    public function pengaduans(): HasMany
    {
        return $this->hasMany(Pengaduan::class, 'kategori_id');
    }
}
