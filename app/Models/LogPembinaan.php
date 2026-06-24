<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogPembinaan extends Model
{
    protected $table = 'log_pembinaans';

    protected $fillable = [
        'kasus_pembinaan_id',
        'tanggal',
        'tindakan',
        'hasil',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function kasus(): BelongsTo
    {
        return $this->belongsTo(KasusPembinaan::class, 'kasus_pembinaan_id');
    }
}
