<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class KasusPembinaan extends Model
{
    use LogsActivity;

    protected $table = 'kasus_pembinaans';

    protected $fillable = [
        'santri_id',
        'judul_kasus',
        'permasalahan',
        'status',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status', 'judul_kasus', 'permasalahan'])
            ->logOnlyDirty()
            ->useLogName('kasus_pembinaan');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Santri::class, 'santri_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(LogPembinaan::class, 'kasus_pembinaan_id');
    }
}
