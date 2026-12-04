@component('mail::message')
# 🎉 Appointment Confirmed!

Hello {{ $appointment->customer->name }},

Your appointment has been **confirmed**.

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
