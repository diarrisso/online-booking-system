<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation d'annulation de rendez-vous</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .content {
            padding: 30px;
        }
        .appointment-details {
            background: #f8f9fa;
            border-left: 4px solid #dc3545;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .appointment-details h2 {
            margin-top: 0;
            color: #dc3545;
            font-size: 18px;
        }
        .detail-row {
            display: flex;
            margin: 10px 0;
            padding: 8px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-weight: 600;
            min-width: 140px;
            color: #6c757d;
        }
        .detail-value {
            color: #333;
        }
        .status-badge {
            display: inline-block;
            background: #dc3545;
            color: #ffffff;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .message-box {
            background: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            font-size: 14px;
            color: #6c757d;
            border-top: 1px solid #e9ecef;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            background: #667eea;
            color: #ffffff;
            text-decoration: none;
            border-radius: 4px;
            margin: 20px 0;
            font-weight: 600;
        }
        .button:hover {
            background: #5568d3;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✓ Annulation Confirmée</h1>
        </div>

        <div class="content">
            <p>Bonjour <strong>{{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }}</strong>,</p>

            <p>Votre rendez-vous a été annulé avec succès. Voici les détails du rendez-vous annulé :</p>

            <div class="appointment-details">
                <h2>Détails du Rendez-vous Annulé</h2>

                <div class="detail-row">
                    <div class="detail-label">Date :</div>
                    <div class="detail-value">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y') }}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Heure :</div>
                    <div class="detail-value">{{ $appointment->timeSlot ? $appointment->timeSlot->start_time : 'N/A' }}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Médecin :</div>
                    <div class="detail-value">Dr. {{ $appointment->doctor->user->name }}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Type de consultation :</div>
                    <div class="detail-value">{{ $appointment->appointmentType->name ?? 'Consultation générale' }}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Statut :</div>
                    <div class="detail-value">
                        <span class="status-badge">Annulé</span>
                    </div>
                </div>
            </div>

            <div class="message-box">
                <strong>ℹ️ Information importante :</strong><br>
                Si vous souhaitez prendre un nouveau rendez-vous, vous pouvez le faire directement depuis votre espace patient ou en contactant notre secrétariat.
            </div>

            <p style="text-align: center;">
                <a href="{{ config('app.url') }}/patient/profile#appointments" class="button">
                    Prendre un nouveau rendez-vous
                </a>
            </p>

            <p>Si vous avez des questions ou si cette annulation n'a pas été effectuée par vous, veuillez nous contacter immédiatement.</p>

            <p>Cordialement,<br>
            <strong>L'équipe médicale</strong></p>
        </div>

        <div class="footer">
            <p>Cet email a été envoyé automatiquement, merci de ne pas y répondre.</p>
            <p style="margin-top: 10px; font-size: 12px;">
                © {{ date('Y') }} {{ config('app.name') }}. Tous droits réservés.
            </p>
        </div>
    </div>
</body>
</html>
