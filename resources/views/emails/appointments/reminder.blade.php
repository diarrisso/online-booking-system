<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rappel de Rendez-vous</title>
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
        <h1>🔔 Rappel de Rendez-vous</h1>
    </div>

    <div class="content">
        @if($daysUntil === 0)
            <div class="urgent">
                <strong>⚠️ Important:</strong> Votre rendez-vous est <strong>aujourd'hui</strong> !
            </div>
        @else
            <p>Bonjour {{ $patient->first_name }},</p>
            <p>Nous vous rappelons que vous avez un rendez-vous prévu <strong>dans {{ $daysUntil }} jour(s)</strong>.</p>
        @endif

        <div class="card">
            <h3 style="margin-top: 0; color: #667eea;">📅 Détails du Rendez-vous</h3>

            <div class="info-row">
                <span class="label">Date:</span>
                <span class="value">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y') }}</span>
            </div>

            <div class="info-row">
                <span class="label">Heure:</span>
                <span class="value">{{ $timeSlot->start_time ?? 'À confirmer' }}</span>
            </div>

            <div class="info-row">
                <span class="label">Type de consultation:</span>
                <span class="value">{{ $appointmentType->name ?? 'Non spécifié' }}</span>
            </div>

            @if($appointment->note)
            <div class="info-row">
                <span class="label">Note:</span>
                <span class="value">{{ $appointment->note }}</span>
            </div>
            @endif

            <div class="info-row">
                <span class="label">Numéro de référence:</span>
                <span class="value"><strong>{{ $appointment->appointment_reference_number }}</strong></span>
            </div>
        </div>

        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ config('app.url') }}/dashboard" class="button">
                Voir mes rendez-vous
            </a>
        </div>

        <div class="card" style="background: #e7f3ff;">
            <h4 style="margin-top: 0; color: #0056b3;">💡 Conseils avant votre rendez-vous:</h4>
            <ul style="margin: 10px 0; padding-left: 20px;">
                <li>Arrivez 10 minutes avant l'heure prévue</li>
                <li>Apportez votre carte d'identité et votre carte d'assurance</li>
                <li>Préparez la liste de vos médicaments actuels</li>
                @if($appointment->is_first_visit)
                <li><strong>Première visite:</strong> Pensez à apporter vos anciens dossiers médicaux si disponibles</li>
                @endif
            </ul>
        </div>

        @if($daysUntil > 0)
        <p style="margin-top: 30px;">
            Si vous ne pouvez pas honorer ce rendez-vous, merci de nous prévenir au plus tôt afin que nous puissions le proposer à un autre patient.
        </p>
        @endif

        <p style="margin-top: 20px;">
            Cordialement,<br>
            <strong>{{ config('app.name') }}</strong>
        </p>
    </div>

    <div class="footer">
        <p>Cet email est un rappel automatique. Merci de ne pas y répondre.</p>
        <p>&copy; {{ date('Y') }} {{ config('app.name') }}. Tous droits réservés.</p>
    </div>
</body>
</html>
