<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TherapistDailyAvailability extends Model
{
    protected $table = 'therapist_daily_availabilities';

    protected $fillable = ['therapist_id', 'availability_date', 'status'];

    protected $casts = [
        'availability_date' => 'date',
    ];

    public function therapist(): BelongsTo
    {
        return $this->belongsTo(Therapists::class, 'therapist_id');
    }
}
