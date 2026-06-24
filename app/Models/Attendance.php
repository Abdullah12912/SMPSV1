<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Attendance extends Model
{
    use LogsActivity;

    protected $fillable = [
        'activity_session_id',
        'santri_id',
        'status',
        'musyrif_id',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status', 'musyrif_id'])
            ->logOnlyDirty()
            ->useLogName('attendance');
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(ActivitySession::class, 'activity_session_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Santri::class, 'santri_id');
    }

    public function musyrif(): BelongsTo
    {
        return $this->belongsTo(User::class, 'musyrif_id');
    }

    public function violation(): HasOne
    {
        return $this->hasOne(Violation::class);
    }
}
