<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NewAppointmentNotification extends Notification
{
    use Queueable;

    protected $appointment;

    public function __construct(Appointment $appointment)
    {
        $this->appointment = $appointment;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('New Appointment Scheduled')
            ->line('A new appointment has been scheduled.')
            ->line('Service: ' . ($this->appointment->service->name ?? 'N/A'))
            ->line('Date: ' . $this->appointment->appointment_date->format('F j, Y'))
            ->line('Time: ' . \Carbon\Carbon::parse($this->appointment->appointment_time)->format('g:i A'))
            ->action('View Appointment', url('/admin/appointments/' . $this->appointment->id));
    }
}
