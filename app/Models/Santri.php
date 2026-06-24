<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Santri extends Model
{
    protected $fillable = [
        'nis',
        'nama',
        'nama_panggilan',
        'tempat_lahir',
        'tanggal_lahir',
        'jenjang',
        'kelas',
        'nama_wali',
        'nomor_wali',
        'target_ziyadah_harian',
        'target_murajaah_harian',
        'is_active',
        'left_at'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'target_ziyadah_harian' => 'decimal:2',
        'target_murajaah_harian' => 'decimal:2',
        'is_active' => 'boolean',
        'left_at' => 'datetime',
    ];

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function violations(): HasMany
    {
        return $this->hasMany(Violation::class);
    }

    public function halaqahs(): HasMany
    {
        return $this->hasMany(Halaqah::class);
    }

    public function perizinans(): HasMany
    {
        return $this->hasMany(Perizinan::class);
    }

    public function kasusPembinaans(): HasMany
    {
        return $this->hasMany(KasusPembinaan::class);
    }

    public function sanksis(): HasMany
    {
        return $this->hasMany(Sanksi::class);
    }
}
