<?php

namespace App\Notifications;

use App\Models\UsersAppointments;
use App\Models\WebsiteSetting;
use App\Services\SmsService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use App\Notifications\Channels\SmsChannel;
use Illuminate\Contracts\Queue\ShouldQueue;

class TherapistChangeRequestedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public UsersAppointments $appointment) {}

    public function via($notifiable): array
    {
        return ['mail', 'database', SmsChannel::class];
    }

    public function toMail($notifiable): MailMessage
    {
        $this->appointment->loadMissing(['service', 'therapist', 'addOn']);

        return new MailMessage()->subject('Action Required: Therapist Change Request')->view('emails.appointment.therapist-change-requested', [
            'appointment' => $this->appointment,
            'notifiable' => $notifiable,
            'websiteSettings' => WebsiteSetting::first(),
        ]);
    }

    public function toArray(object $notifiable): array
    {
        $this->appointment->loadMissing([
            'service',
            'therapist',
            'addOn',
        ]);

        $service = $this->appointment->service;

        // Calculate appointment end time using service duration.
        $endTime = 'N/A';

        if (
            $this->appointment->appointment_time &&
            $service?->duration_minutes
        ) {
            $endTime = Carbon::parse(
                $this->appointment->appointment_time
            )
                ->addMinutes((int) $service->duration_minutes)
                ->format('h:i A');
        }

        return [
            'title' => 'Therapist Change Requested',

            'message' => 'Your assigned therapist needs to be changed. Please select a replacement therapist.',

            'appointment_id' => $this->appointment->id,

            'reason' => $this->appointment->therapist_change_reason,

            // Therapist
            'therapist' => $this->appointment->therapist?->name ?? 'N/A',
            'current_therapist' => $this->appointment->therapist?->name ?? 'N/A',

            // Service
            'service' => $service?->name ?? 'N/A',
            'description' => $service?->description ?? 'N/A',

            // Appointment schedule
            'date' => $this->appointment->appointment_date
                ? Carbon::parse($this->appointment->appointment_date)->format('F d, Y')
                : 'N/A',

            'time' => $this->appointment->appointment_time
                ? Carbon::parse($this->appointment->appointment_time)->format('h:i A')
                : 'N/A',

            'end_time' => $endTime,

            // Add-on
            'addon' => $this->appointment->addOn?->name ?? 'None',

            'type' => 'therapist_change_requested',
        ];
    }

    public function sendConfirmationSms(object $notifiable): void
    {
        if (!config('services.sms.enabled')) {
            return;
        }

        $phone = $notifiable->phone ?? null;

        if (blank($phone)) {
            Log::warning('Therapist change request SMS skipped: customer phone is missing.', [
                'appointment_id' => $this->appointment->id,
            ]);

            return;
        }

        $this->appointment->loadMissing(['service', 'therapist']);

        $reference = str_pad((string) $this->appointment->id, 6, '0', STR_PAD_LEFT);

        $date = $this->appointment->appointment_date ? Carbon::parse($this->appointment->appointment_date)->format('M d, Y') : 'N/A';

        $message = "Padayon Massage Center: Your appointment #{$reference} requires a therapist change. " . "Reason: {$this->appointment->therapist_change_reason} " . 'Please log in to your Padayon account to choose your replacement therapist. ' . 'Your current appointment schedule remains unchanged.';

        $sent = app(SmsService::class)->send($phone, $message);

        if (!$sent) {
            Log::warning('Therapist change request SMS was not accepted by the SMS service.', [
                'appointment_id' => $this->appointment->id,
            ]);
        }
    }
}
