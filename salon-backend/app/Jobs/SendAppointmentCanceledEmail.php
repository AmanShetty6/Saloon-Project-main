<?php

namespace App\Jobs;

use App\Mail\AppointmentCancelledMail;
use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendAppointmentCanceledEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public $appointment;
    public function __construct(Appointment $appointment)
    {
        $this->appointment = $appointment;
    }


    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to($this->appointment->customer->email)
            ->send(new AppointmentCancelledMail($this->appointment));
    }
}
