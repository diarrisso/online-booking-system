<x-mail::message>
    # Terminbestätigung
    Hallo {{ $appointment->first_name }} {{ $appointment->last_name }},

    **Datum**: {{ $appointment->appointment_date->format('d.m.Y') }}
    **Uhrzeit**: {{ $appointment->appointment_time->format('H:i') }}
    **Arzt**: {{ $appointment->doctor->name ?? $appointment->doctor }}
    **Referenz**: {{ $appointment->reference_number }}

    Wir melden uns in Kürze bei Ihnen.

    <x-mail::button :url="route('appointment.confirmation', ['reference' => $appointment->reference_number])">
        Termin Details
    </x-mail::button>

    Thanks,<br>
    {{ config('app.name') }}
</x-mail::message>
