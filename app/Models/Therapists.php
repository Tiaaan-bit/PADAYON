<?php

namespace App\Models;

use App\Models\TherapistFeedback;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\TherapistDailyAvailability;

class Therapists extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'therapists';

    protected $fillable = ['name', 'email', 'password', 'description', 'specialty', 'status', 'image'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'password' => 'hashed',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function feedbacks(): HasMany
    {
        return $this->hasMany(TherapistFeedback::class, 'therapist_id');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(UsersAppointments::class, 'therapist_id');
    }

    public function weeklyAssignments(): HasMany
    {
        return $this->hasMany(TherapistWeeklyAssignment::class, 'therapist_id');
    }
    public function dailyAvailabilities(): HasMany
    {
        return $this->hasMany(TherapistDailyAvailability::class, 'therapist_id');
    }

    /**
     * Check whether the therapist is available on a specific date.
     *
     * No daily record means available by default.
     */
    public function isAvailableOnDate(string $date): bool
    {
        if (!$this->isActive()) {
            return false;
        }

        return !$this->dailyAvailabilities()->whereDate('availability_date', $date)->where('status', 'unavailable')->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function averageRating(): float
    {
        return (float) ($this->feedbacks()->avg('rating') ?? 0);
    }

    public function ratingsCount(): int
    {
        return $this->feedbacks()->count();
    }

    public function isActive(): bool
    {
        return $this->status === 'available';
    }
}
