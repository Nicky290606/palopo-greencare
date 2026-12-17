<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'password',
    'role',
    'phone',
    'phone_verified_at',
    'google_id',
    'facebook_id',
    'status_akun',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

  protected function casts(): array
{
    return [
        'email_verified_at' => 'datetime',
        'phone_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}

    public function wasteReports(): HasMany
    {
        return $this->hasMany(WasteReport::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(ReportAssignment::class, 'assigned_to');
    }

    public function assignedReports(): HasMany
    {
        return $this->hasMany(ReportAssignment::class, 'assigned_by');
    }

    public function statusChanges(): HasMany
    {
        return $this->hasMany(ReportStatusHistory::class, 'changed_by');
    }

    /**
 * Pengaduan yang dibuat oleh masyarakat.
 */
public function pengaduanSaya(): HasMany
{
    return $this->hasMany(Pengaduan::class, 'user_id');
}

/**
 * Pengaduan yang ditugaskan kepada petugas.
 */
public function pengaduanDitugaskan(): HasMany
{
    return $this->hasMany(Pengaduan::class, 'petugas_id');
}
}
