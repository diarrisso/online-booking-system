<x-mail::message>
    # Terminbestätigung
    Hallo

    **Datum**: {{ $appointment->appointment_date }}
    **Referenz**: {{ $appointment->token_expires_at}}

    Wir melden uns in Kürze bei Ihnen.

    <x-mail::button :url="$url">
        Termin Bestätigt
    </x-mail::button>

    Thanks,<br>
    {{ config('app.name') }}
</x-mail::message>
