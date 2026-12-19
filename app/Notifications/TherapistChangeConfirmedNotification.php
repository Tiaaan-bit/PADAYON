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

class TherapistChangeConfirmedNotification extends Notification implements ShouldQueue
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

        return new MailMessage()->subject('Your Therapist Assignment Has Been Updated')->view('emails.appointment.therapist-change-confirmed', [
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

        // Calculate appointment end time.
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
            'title' => 'Therapist Change Confirmed',

            'message' => 'Your therapist has been successfully changed.',

            'appointment_id' => $this->appointment->id,

            // Therapist
            'therapist' => $this->appointment->therapist?->name ?? 'N/A',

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

            'type' => 'therapist_change_confirmed',
        ];
    }


    public function sendConfirmationSms(object $notifiable): void
    {
        if (!config('services.sms.enabled')) {
            return;
        }

        $phone = $notifiable->phone ?? null;

        if (blank($phone)) {
            Log::warning('Therapist change confirmation SMS skipped: customer phone is missing.', [
                'appointment_id' => $this->appointment->id,
            ]);

            return;
        }

        $this->appointment->loadMissing(['service', 'therapist']);

        $reference = str_pad((string) $this->appointment->id, 6, '0', STR_PAD_LEFT);

        $date = $this->appointment->appointment_date ? Carbon::parse($this->appointment->appointment_date)->format('M d, Y') : 'N/A';

        $time = $this->appointment->appointment_time ? Carbon::parse($this->appointment->appointment_time)->format('h:i A') : 'N/A';

        $therapist = $this->appointment->therapist?->name ?? 'N/A';

        $message = "Padayon Massage Center: Your therapist change for appointment #{$reference} " . "has been confirmed. Your new therapist is {$therapist}. " . "Date: {$date}, Time: {$time}. Your appointment schedule remains unchanged.";

        $sent = app(SmsService::class)->send($phone, $message);

        if (!$sent) {
            Log::warning('Therapist change confirmation SMS was not accepted by the SMS service.', [
                'appointment_id' => $this->appointment->id,
            ]);
        }
    }
}
