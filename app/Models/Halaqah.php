<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Halaqah extends Model
{
    protected $fillable = [
        'santri_id',
        'jenis',
        'tanggal',
        'ziyadah_pages',
        'murajaah_pages',
        'catatan',
        'musyrif_id',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'ziyadah_pages' => 'decimal:2',
        'murajaah_pages' => 'decimal:2',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Santri::class, 'santri_id');
    }

    public function musyrif(): BelongsTo
    {
        return $this->belongsTo(User::class, 'musyrif_id');
    }
}
