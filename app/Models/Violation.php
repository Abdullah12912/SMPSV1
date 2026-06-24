<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Violation extends Model
{
    use LogsActivity;

    protected $fillable = [
        'santri_id',
        'violation_type_id',
        'date',
        'notes',
        'attendance_id',
        'sanksi_id',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['violation_type_id', 'date', 'notes', 'sanksi_id'])
            ->logOnlyDirty()
            ->useLogName('violation');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Santri::class, 'santri_id');
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(ViolationType::class, 'violation_type_id');
    }

    public function attendance(): BelongsTo
    {
        return $this->belongsTo(Attendance::class, 'attendance_id');
    }

    public function sanksi(): BelongsTo
    {
        return $this->belongsTo(Sanksi::class, 'sanksi_id');
    }
}
