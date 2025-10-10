@component('mail::message')
# New Application Submitted from **{{ $user->name }}**

@component('mail::panel')
**Email:** {{ $user->email }}
<br />
**Phone:** {{ $user->phone }}
<br />
**Country:** {{ $user->country }}
@endcomponent

Thank you {{ config('app.name') }}
@endcomponent