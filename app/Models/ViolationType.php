<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ViolationType extends Model
{
    protected $fillable = [
        'name',
        'discipline_points',
        'sdi_penalty',
        'severity',
        'is_automatic',
    ];

    protected $casts = [
        'discipline_points' => 'integer',
        'sdi_penalty' => 'integer',
        'is_automatic' => 'boolean',
    ];

    public function violations(): HasMany
    {
        return $this->hasMany(Violation::class);
    }
}
