<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('emails.appointment.reminder.title') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .card {
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .label {
            font-weight: 600;
            color: #667eea;
        }
        .value {
            color: #333;
        }
        .button {
            display: inline-block;
            background: #667eea;
            color: white !important;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
            font-weight: 600;
        }
        .button:hover {
            background: #5568d3;
        }
        .footer {
            text-align: center;
            padding: 20px;
            color: #6c757d;
            font-size: 14px;
        }
        .urgent {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🔔 {{ __('emails.appointment.reminder.title') }}</h1>
    </div>

    <div class="content">
        @if($daysUntil === 0)
            <div class="urgent">
                <strong>⚠️ {{ __('ui.important') }}:</strong> {{ __('emails.appointment.reminder.today', ['time' => $timeSlot->start_time ?? 'À confirmer']) }} !
            </div>
        @else
            <p>{{ __('emails.greeting', ['name' => $patient->first_name]) }}</p>
            <p>{{ __('emails.appointment.reminder.intro') }} <strong>{{ $daysUntil }}</strong> {{ __('pdfs.certificate.sick_leave.total_days') }}.</p>
        @endif

        <div class="card">
            <h3 style="margin-top: 0; color: #667eea;">📅 {{ __('emails.appointment.confirmation.details') }}</h3>

            <div class="info-row">
                <span class="label">{{ __('emails.appointment.confirmation.date') }}:</span>
                <span class="value">{{ \Carbon\Carbon::parse($appointment->appointment_date)->locale(app()->getLocale())->format('d/m/Y') }}</span>
            </div>

            <div class="info-row">
                <span class="label">{{ __('emails.appointment.confirmation.time') }}:</span>
                <span class="value">{{ $timeSlot->start_time ?? __('ui.to_confirm') }}</span>
            </div>

            <div class="info-row">
                <span class="label">{{ __('emails.appointment.confirmation.type') }}:</span>
                <span class="value">{{ $appointmentType->name ?? __('ui.not_specified') }}</span>
            </div>

            @if($appointment->note)
            <div class="info-row">
                <span class="label">{{ __('pdfs.certificate.sick_leave.notes') }}:</span>
                <span class="value">{{ $appointment->note }}</span>
            </div>
            @endif

            <div class="info-row">
                <span class="label">{{ __('pdfs.appointment.confirmation.reference') }}:</span>
                <span class="value"><strong>{{ $appointment->appointment_reference_number }}</strong></span>
            </div>
        </div>

        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ config('app.url') }}/dashboard" class="button">
                {{ __('emails.action.view_appointment') }}
            </a>
        </div>

        <div class="card" style="background: #e7f3ff;">
            <h4 style="margin-top: 0; color: #0056b3;">💡 {{ __('emails.appointment.confirmation.what_to_bring') }}</h4>
            <ul style="margin: 10px 0; padding-left: 20px;">
                @foreach(__('emails.appointment.confirmation.items_to_bring') as $item)
                    <li>{{ $item }}</li>
                @endforeach
                @if($appointment->is_first_visit)
                <li><strong>{{ __('ui.first_visit') }}:</strong> {{ __('emails.appointment.reminder.prepare') }}</li>
                @endif
            </ul>
        </div>

        @if($daysUntil > 0)
        <p style="margin-top: 30px;">
            {{ __('emails.appointment.confirmation.cancellation_policy') }}
        </p>
        @endif

        <p style="margin-top: 20px;">
            {{ __('emails.regards') }}<br>
            <strong>{{ config('app.name') }}</strong>
        </p>
    </div>

    <div class="footer">
        <p>{{ __('ui.automated_email') }}</p>
        <p>&copy; {{ date('Y') }} {{ config('app.name') }}. {{ __('emails.copyright', ['year' => date('Y'), 'app' => config('app.name')]) }}</p>
    </div>
</body>
</html>
