@component('mail::message')
#  Appointment Cancelled!

Hello {{ $appointment->customer->name }},

Your appointment has been **cancelled**.

**Appointment Details:**
- **Date:** {{ $appointment->appointment_date }}
- **Time:** {{ $appointment->appointment_time }}
- **Service:** {{ $appointment->service->name ?? 'Service' }}

@component('mail::button', ['url' => url('/')])
View Details
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
