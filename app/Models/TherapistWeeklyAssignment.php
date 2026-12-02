<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TherapistWeeklyAssignment extends Model
{
    protected $fillable = ['therapist_id', 'year', 'month', 'week_number'];

    protected $casts = [
        'therapist_id' => 'integer',
        'year' => 'integer',
        'month' => 'integer',
        'week_number' => 'integer',
    ];

    public function therapist(): BelongsTo
    {
        return $this->belongsTo(Therapists::class, 'therapist_id');
    }
}
