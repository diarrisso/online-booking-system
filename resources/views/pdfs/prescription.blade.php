<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ordonnance - {{ $prescription->prescription_number }}</title>
    <style>
        @page {
            margin: 2cm;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11pt;
            line-height: 1.4;
            color: #333;
        }

        .header {
            border-bottom: 3px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .clinic-info {
            text-align: center;
            margin-bottom: 15px;
        }

        .clinic-info h1 {
            color: #2563eb;
            font-size: 24pt;
            margin: 0;
        }

        .clinic-info p {
            margin: 5px 0;
            color: #666;
        }

        .doctor-info {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .patient-info {
            background: #f1f5f9;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .prescription-header {
            text-align: center;
            font-size: 18pt;
            font-weight: bold;
            color: #2563eb;
            margin: 30px 0 20px;
            text-transform: uppercase;
        }

        .medications {
            margin: 30px 0;
        }

        .medication-item {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
        }

        .medication-name {
            font-size: 14pt;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 8px;
        }

        .medication-details {
            color: #475569;
            margin: 5px 0;
        }

        .instructions {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px;
            margin: 20px 0;
        }

        .instructions h3 {
            margin-top: 0;
            color: #92400e;
        }

        .warnings {
            background: #fee2e2;
            border-left: 4px solid #dc2626;
            padding: 15px;
            margin: 20px 0;
        }

        .warnings h3 {
            margin-top: 0;
            color: #991b1b;
        }

        .footer {
            margin-top: 50px;
            border-top: 1px solid #e2e8f0;
            padding-top: 20px;
        }

        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
        }

        .signature-box {
            text-align: center;
            width: 45%;
        }

        .qr-code {
            text-align: center;
            margin: 30px 0;
        }

        .qr-code img {
            width: 150px;
            height: 150px;
        }

        .verification-code {
            text-align: center;
            font-size: 14pt;
            font-weight: bold;
            color: #2563eb;
            margin: 10px 0;
        }

        .renewable-badge {
            display: inline-block;
            background: #10b981;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 9pt;
            margin-left: 10px;
        }

        .narcotic-badge {
            display: inline-block;
            background: #ef4444;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 9pt;
            margin-left: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-row {
            margin: 5px 0;
        }

        .info-label {
            font-weight: bold;
            color: #475569;
            display: inline-block;
            width: 150px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="clinic-info">
            <h1>Cabinet Médical</h1>
            <p>Adresse du cabinet • Téléphone • Email</p>
        </div>
    </div>

    <div class="doctor-info">
        <h2 style="margin-top: 0; color: #2563eb;">Médecin Prescripteur</h2>
        <div class="info-row">
            <span class="info-label">Dr.</span> {{ $prescription->doctor->user->first_name }} {{ $prescription->doctor->user->last_name }}
        </div>
        <div class="info-row">
            <span class="info-label">Spécialité:</span> {{ $prescription->doctor->specialization }}
        </div>
        <div class="info-row">
            <span class="info-label">N° RPPS:</span> {{ $prescription->doctor->license_number }}
        </div>
    </div>

    <div class="patient-info">
        <h2 style="margin-top: 0; color: #2563eb;">Informations Patient</h2>
        <div class="info-row">
            <span class="info-label">Nom:</span> {{ $prescription->patient->user->first_name }} {{ $prescription->patient->user->last_name }}
        </div>
        <div class="info-row">
            <span class="info-label">Date de naissance:</span> {{ \Carbon\Carbon::parse($prescription->patient->date_of_birth)->format('d/m/Y') }}
        </div>
        <div class="info-row">
            <span class="info-label">N° Sécurité Sociale:</span> {{ $prescription->patient->social_security_number ?? 'N/A' }}
        </div>
    </div>

    <div class="prescription-header">
        Ordonnance Médicale
        @if($prescription->is_renewable)
            <span class="renewable-badge">Renouvelable</span>
        @endif
        @if($prescription->is_narcotic)
            <span class="narcotic-badge">Stupéfiant</span>
        @endif
    </div>

    <div style="text-align: center; margin-bottom: 20px;">
        <strong>N° {{ $prescription->prescription_number }}</strong><br>
        Date: {{ $prescription->prescription_date->format('d/m/Y') }}<br>
        Valide jusqu'au: {{ $prescription->valid_until->format('d/m/Y') }}
    </div>

    <div class="medications">
        @foreach($prescription->medications as $index => $medication)
            <div class="medication-item">
                <div class="medication-name">{{ $index + 1 }}. {{ $medication['name'] }}</div>

                @if(isset($medication['dosage']))
                    <div class="medication-details"><strong>Dosage:</strong> {{ $medication['dosage'] }}</div>
                @endif

                @if(isset($medication['frequency']))
                    <div class="medication-details"><strong>Fréquence:</strong> {{ $medication['frequency'] }}</div>
                @endif

                @if(isset($medication['duration']))
                    <div class="medication-details"><strong>Durée:</strong> {{ $medication['duration'] }}</div>
                @endif

                @if(isset($medication['instructions']))
                    <div class="medication-details"><strong>Instructions:</strong> {{ $medication['instructions'] }}</div>
                @endif
            </div>
        @endforeach
    </div>

    @if($prescription->general_instructions)
        <div class="instructions">
            <h3>Instructions Générales</h3>
            <p>{{ $prescription->general_instructions }}</p>
        </div>
    @endif

    @if($prescription->warnings)
        <div class="warnings">
            <h3>⚠️ Mises en Garde</h3>
            <p>{{ $prescription->warnings }}</p>
        </div>
    @endif

    @if($prescription->requires_id_verification)
        <div style="background: #fef3c7; padding: 10px; border-radius: 5px; text-align: center; margin: 20px 0;">
            <strong>⚠️ Vérification d'identité requise pour la délivrance</strong>
        </div>
    @endif

    <div class="qr-code">
        <img src="{{ $qrCodeUrl }}" alt="QR Code">
        <div class="verification-code">Code: {{ $prescription->prescription_number }}</div>
        <p style="font-size: 9pt; color: #666;">Scannez pour vérifier l'authenticité</p>
    </div>

    <div class="footer">
        <div class="signature-section">
            <div class="signature-box">
                <p>Date et Cachet</p>
                <p style="margin-top: 40px;">{{ $prescription->prescription_date->format('d/m/Y') }}</p>
            </div>
            <div class="signature-box">
                <p>Signature du Médecin</p>
                <p style="margin-top: 40px; border-top: 1px solid #333; padding-top: 5px;">
                    Dr. {{ $prescription->doctor->user->last_name }}
                </p>
            </div>
        </div>

        <div style="text-align: center; margin-top: 30px; font-size: 8pt; color: #666;">
            <p>Document généré le {{ now()->format('d/m/Y à H:i') }}</p>
            <p>Ce document est confidentiel et destiné uniquement au patient et aux professionnels de santé autorisés.</p>
        </div>
    </div>
</body>
</html>
