@component('mail::message')
# Contact Message from {{ $data['firstName'] }} {{ $data['lastName'] }}

**Email:** {{ $data['email'] }}  
**Phone:** {{ $data['phone'] ?? 'N/A' }}  
**Subject:** {{ ucfirst($data['subject']) }}

---

**Message:**

{{ $data['message'] }}

@endcomponent
