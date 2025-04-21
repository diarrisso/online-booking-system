<x-mail::message>

    Hello {{ $appointment->patient->last_name}} {{ $appointment->patient->last_name}},

    Your appointment has been scheduled for {{ $appointment->appointment_date }} at {{ $timeSlot->start_time }}.

    Appointment Details

    Reference: {{ $appointment->reference }}
    Type: {{ $appointment->appointmentType->name }}
    Insurance: {{ $appointment->insurance->name }}

    This appointment confirmation will expire on
    {{ \Carbon\Carbon::parse($appointment->token_expires_at)->format('F j, Y \a\t g A') }}.

    Please confirm your appointment by clicking the button below:


    <x-mail::button :url="$url">
        Confirm Appointment
    </x-mail::button>

    If you need to reschedule or cancel your appointment, please contact us at least 24 hours in advance.

    Thanks,<br>

    <x-mail::footer>
        © {{ date('Y') }} {{ config('app.name') }}. {{ __('All rights reserved.') }}
    </x-mail::footer>

</x-mail::message>


