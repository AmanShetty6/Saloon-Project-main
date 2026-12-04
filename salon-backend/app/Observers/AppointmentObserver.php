<?php

namespace App\Observers;

use App\Jobs\SendAppointmentConfirmationEmail;
use App\Jobs\SendAppointmentCanceledEmail;
use App\Models\Appointment;
use App\Events\NotificationEvent;
use App\Notifications\AppointmentConfirmedNotification;
use App\Notifications\AppointmentCanceledNotification;

class AppointmentObserver
{
    public function updated(Appointment $appointment)
    {
        if ($appointment->wasChanged('status')) {
            if ($appointment->status === 'confirmed') {
                $appointment->customer->notify(new AppointmentConfirmedNotification($appointment));
                SendAppointmentConfirmationEmail::dispatch($appointment);
            }

            if ($appointment->status === 'canceled') {
                $appointment->customer->notify(new AppointmentCanceledNotification($appointment));
                SendAppointmentCanceledEmail::dispatch($appointment);
            }

            // Fire NotificationEvent for either case
            event(new NotificationEvent(
                $appointment->customer->notifications()->latest()->first(),
                $appointment->customer->id
            ));
        }
    }
}
