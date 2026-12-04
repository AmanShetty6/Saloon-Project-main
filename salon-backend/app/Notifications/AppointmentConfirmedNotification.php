<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AppointmentConfirmedNotification extends Notification
{
    use Queueable;

    public Appointment $appointment;

    public function __construct(Appointment $appointment)
    {
        $this->appointment = $appointment;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'content' => 'Your appointment ' . $this->appointment->appointment_id .
                         ' is confirmed for ' . $this->appointment->appointment_date .
                         ' at ' . $this->appointment->appointment_time,
            'icon' => 'bi bi-calendar-check',
            'link' => '/appointments/' . $this->appointment->id,
            'details' => 'Appointment Booking',
        ];
    }
}
