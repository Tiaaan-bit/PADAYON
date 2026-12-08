<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Enums\Admin\Appointment\AppointmentStatus;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\TherapistFeedback;


class UsersAppointments extends Model
{
    protected $table = 'appointments';

    protected $fillable = [
        'user_id',
        'walk_in_customer_id',
        'booking_source',
        'service_id',
        'therapist_id',
        'service_price',
        'service_duration_minutes',
        'level',
        'add_on_id',
        'addons_price',
        'addons_duration_minutes',
        'has_previous_operations',
        'body_problem',
        'appointment_date',
        'appointment_time',
        'appointment_end_time',
        'payment_method',
        'payment_type',
        'payment_amount',
        'amount_paid',
        'payment_status',
        'paid_at',
        'paymongo_checkout_session_id',
        'paymongo_payment_id',
        'paymongo_reference_number',
        'paymongo_checkout_expires_at',
        'status',
        'reminder_sent_at',
        'therapist_change_status',
        'therapist_change_reason',
        'therapist_change_requested_at',
        'therapist_change_responded_at',

        // Appointment archiving
        'archived_at',
        'archived_by',
    ];

    protected $casts = [
        'appointment_date' => 'date:Y-m-d',
        'reminder_sent_at' => 'datetime',
        'service_price' => 'decimal:2',
        'addons_price' => 'decimal:2',
        'service_duration_minutes' => 'integer',
        'addons_duration_minutes' => 'integer',
        'amount_paid' => 'decimal:2',
        'payment_amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'paymongo_checkout_expires_at' => 'datetime',
        'status' => AppointmentStatus::class,
        'therapist_change_requested_at' => 'datetime',
        'therapist_change_responded_at' => 'datetime',

        // Appointment archiving
        'archived_at' => 'datetime',
        'archived_by' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function feedback(): HasOne
    {
        return $this->hasOne(TherapistFeedback::class, 'appointment_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function service()
    {
        return $this->belongsTo(Services::class, 'service_id');
    }

    public function therapist()
    {
        return $this->belongsTo(Therapists::class, 'therapist_id');
    }

    public function addOn()
    {
        return $this->belongsTo(AddOns::class, 'add_on_id');
    }

    public function walkInCustomer()
    {
        return $this->belongsTo(WalkInCustomer::class, 'walk_in_customer_id');
    }

    public function archiver()
    {
        return $this->belongsTo(User::class, 'archived_by');
    }

    /*
    |--------------------------------------------------------------------------
    | Archiving Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeArchived(Builder $query): Builder
    {
        return $query->whereNotNull('archived_at');
    }

    public function scopeNotArchived(Builder $query): Builder
    {
        return $query->whereNull('archived_at');
    }

    /*
    |--------------------------------------------------------------------------
    | Archiving Helpers
    |--------------------------------------------------------------------------
    */

    public function isArchived(): bool
    {
        return $this->archived_at !== null;
    }

    public function isArchivable(): bool
    {
        return !$this->isArchived() && in_array($this->status, [AppointmentStatus::COMPLETED, AppointmentStatus::CANCELLED, AppointmentStatus::REJECTED, AppointmentStatus::NO_SHOW, AppointmentStatus::FAILED], true);
    }

    /*
    |--------------------------------------------------------------------------
    | Therapist Change Helpers
    |--------------------------------------------------------------------------
    */

    public function hasPendingTherapistChangeRequest(): bool
    {
        return $this->therapist_change_status === 'pending';
    }

    public function hasTherapistChangeRequest(): bool
    {
        return in_array($this->therapist_change_status, ['pending', 'completed'], true);
    }
}
