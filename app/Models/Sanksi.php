<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Sanksi extends Model
{
    use LogsActivity;

    protected $table = 'sanksis';

    protected $fillable = [
        'santri_id',
        'kategori',
        'tanggal',
        'keterangan',
        'musyrif_id',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['santri_id', 'kategori', 'tanggal', 'keterangan'])
            ->logOnlyDirty()
            ->useLogName('sanksi');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Santri::class, 'santri_id');
    }

    public function musyrif(): BelongsTo
    {
        return $this->belongsTo(User::class, 'musyrif_id');
    }

    public function violations(): HasMany
    {
        return $this->hasMany(Violation::class, 'sanksi_id');
    }
}
