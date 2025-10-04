<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificat Médical - {{ $certificate->certificate_number }}</title>
    <style>
        @page {
            margin: 2cm;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11pt;
            line-height: 1.6;
            color: #333;
        }

        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 100pt;
            color: rgba(37, 99, 235, 0.1);
            z-index: -1;
            pointer-events: none;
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

        .certificate-title {
            text-align: center;
            font-size: 22pt;
            font-weight: bold;
            color: #2563eb;
            margin: 40px 0 30px;
            text-transform: uppercase;
            border-top: 2px solid #2563eb;
            border-bottom: 2px solid #2563eb;
            padding: 20px 0;
        }

        .certificate-type {
            text-align: center;
            font-size: 14pt;
            color: #64748b;
            margin-bottom: 30px;
        }

        .doctor-info, .patient-info {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .info-row {
            margin: 5px 0;
        }

        .info-label {
            font-weight: bold;
            color: #475569;
            display: inline-block;
            width: 180px;
        }

        .certificate-body {
            margin: 40px 0;
            padding: 30px;
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            min-height: 200px;
        }

        .certificate-text {
            font-size: 12pt;
            line-height: 1.8;
            text-align: justify;
        }

        .emphasis {
            font-weight: bold;
            color: #1e40af;
        }

        .details-section {
            background: #f1f5f9;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }

        .details-section h3 {
            color: #2563eb;
            margin-top: 0;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 10px;
        }

        .badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 9pt;
            margin: 5px;
        }

        .badge-success {
            background: #10b981;
            color: white;
        }

        .badge-warning {
            background: #f59e0b;
            color: white;
        }

        .badge-danger {
            background: #ef4444;
            color: white;
        }

        .signature-section {
            margin-top: 60px;
            display: flex;
            justify-content: space-between;
        }

        .signature-box {
            text-align: center;
            width: 45%;
        }

        .qr-section {
            text-align: center;
            margin: 30px 0;
            padding: 20px;
            background: #f8fafc;
            border-radius: 8px;
        }

        .qr-section img {
            width: 120px;
            height: 120px;
        }

        .verification-info {
            margin-top: 10px;
            font-size: 10pt;
            color: #64748b;
        }

        .verification-code {
            font-size: 16pt;
            font-weight: bold;
            color: #2563eb;
            margin: 10px 0;
        }

        .footer {
            margin-top: 40px;
            border-top: 1px solid #e2e8f0;
            padding-top: 20px;
            font-size: 8pt;
            color: #666;
            text-align: center;
        }

        .confidential-notice {
            background: #fee2e2;
            border: 2px solid #dc2626;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: center;
            font-weight: bold;
            color: #991b1b;
        }

        ul {
            margin: 10px 0;
            padding-left: 30px;
        }

        li {
            margin: 8px 0;
        }
    </style>
</head>
<body>
    <div class="watermark">CONFIDENTIEL</div>

    <div class="header">
        <div class="clinic-info">
            <h1>Cabinet Médical</h1>
            <p>Adresse du cabinet • Téléphone • Email</p>
        </div>
    </div>

    <div class="certificate-title">
        Certificat Médical
    </div>

    <div class="certificate-type">
        {{ ucfirst(str_replace('_', ' ', $certificate->certificate_type)) }}
    </div>

    <div style="text-align: center; margin-bottom: 30px;">
        <strong>N° {{ $certificate->certificate_number }}</strong><br>
        Date d'émission: {{ $certificate->issue_date->format('d/m/Y') }}
    </div>

    <div class="doctor-info">
        <h3 style="margin-top: 0; color: #2563eb;">Médecin Certificateur</h3>
        <div class="info-row">
            <span class="info-label">Dr.</span> {{ $certificate->doctor->user->first_name }} {{ $certificate->doctor->user->last_name }}
        </div>
        <div class="info-row">
            <span class="info-label">Spécialité:</span> {{ $certificate->doctor->specialization }}
        </div>
        <div class="info-row">
            <span class="info-label">N° RPPS:</span> {{ $certificate->doctor->license_number }}
        </div>
    </div>

    <div class="patient-info">
        <h3 style="margin-top: 0; color: #2563eb;">Patient(e)</h3>
        <div class="info-row">
            <span class="info-label">Nom et Prénom:</span> {{ $certificate->patient->user->first_name }} {{ $certificate->patient->user->last_name }}
        </div>
        <div class="info-row">
            <span class="info-label">Date de naissance:</span> {{ \Carbon\Carbon::parse($certificate->patient->date_of_birth)->format('d/m/Y') }}
        </div>
        @if($certificate->patient->social_security_number)
            <div class="info-row">
                <span class="info-label">N° Sécurité Sociale:</span> {{ $certificate->patient->social_security_number }}
            </div>
        @endif
    </div>

    <div class="certificate-body">
        <p class="certificate-text">
            Je soussigné(e), <span class="emphasis">Dr. {{ $certificate->doctor->user->first_name }} {{ $certificate->doctor->user->last_name }}</span>,
            Médecin {{ $certificate->doctor->specialization }}, certifie avoir examiné ce jour
            <span class="emphasis">{{ $certificate->patient->user->first_name }} {{ $certificate->patient->user->last_name }}</span>.
        </p>

        @if($certificate->diagnosis_summary)
            <div class="details-section">
                <h3>Constatations Médicales</h3>
                <p>{{ $certificate->diagnosis_summary }}</p>
            </div>
        @endif

        @if($certificate->medical_findings)
            <div class="details-section">
                <h3>Observations</h3>
                <p>{{ $certificate->medical_findings }}</p>
            </div>
        @endif

        @switch($certificate->certificate_type)
            @case('sick_leave')
                <p class="certificate-text">
                    L'état de santé du patient nécessite un arrêt de travail
                    @if($certificate->valid_from && $certificate->valid_until)
                        du <span class="emphasis">{{ $certificate->valid_from->format('d/m/Y') }}</span>
                        au <span class="emphasis">{{ $certificate->valid_until->format('d/m/Y') }}</span>
                        ({{ $certificate->duration_days }} jours)
                    @endif
                    @if($certificate->with_hospital_stay)
                        <span class="badge badge-warning">Avec hospitalisation</span>
                    @endif
                    @if($certificate->work_accident)
                        <span class="badge badge-danger">Accident du travail</span>
                    @endif
                    @if($certificate->allows_outings)
                        <span class="badge badge-success">Sorties autorisées</span>
                    @endif
                </p>
                @break

            @case('sports')
                <p class="certificate-text">
                    Le patient est <span class="emphasis">{{ $certificate->sports_level ?? 'apte' }}</span> à la pratique sportive.
                </p>
                @if($certificate->sports_restrictions)
                    <div class="details-section">
                        <h3>Restrictions Sportives</h3>
                        <p>{{ $certificate->sports_restrictions }}</p>
                    </div>
                @endif
                @break

            @case('fitness_to_work')
                <p class="certificate-text">
                    Le patient est apte à la reprise du travail.
                </p>
                @if($certificate->workplace_restrictions)
                    <div class="details-section">
                        <h3>Restrictions au Poste de Travail</h3>
                        <p>{{ $certificate->workplace_restrictions }}</p>
                    </div>
                @endif
                @break
        @endswitch

        @if($certificate->recommendations)
            <div class="details-section">
                <h3>Recommandations</h3>
                <p>{{ $certificate->recommendations }}</p>
            </div>
        @endif

        @if($certificate->restrictions)
            <div class="details-section">
                <h3>Restrictions</h3>
                <p>{{ $certificate->restrictions }}</p>
            </div>
        @endif

        @if($certificate->additional_notes)
            <div class="details-section">
                <h3>Notes Complémentaires</h3>
                <p>{{ $certificate->additional_notes }}</p>
            </div>
        @endif

        <p class="certificate-text" style="margin-top: 30px;">
            Certificat établi à la demande de l'intéressé(e) pour faire valoir ce que de droit.
        </p>
    </div>

    @if($certificate->is_confidential)
        <div class="confidential-notice">
            🔒 DOCUMENT CONFIDENTIEL - Usage strictement personnel
        </div>
    @endif

    <div class="qr-section">
        <img src="{{ $qrCodeUrl }}" alt="QR Code de vérification">
        <div class="verification-code">{{ $certificate->verification_code }}</div>
        <div class="verification-info">
            Scannez le QR code pour vérifier l'authenticité de ce certificat<br>
            ou utilisez le code de vérification ci-dessus
        </div>
    </div>

    <div class="signature-section">
        <div class="signature-box">
            <p><strong>Fait à</strong></p>
            <p style="margin-top: 30px;">_______________________</p>
        </div>
        <div class="signature-box">
            <p><strong>Le {{ $certificate->issue_date->format('d/m/Y') }}</strong></p>
            <p style="margin-top: 40px; border-top: 1px solid #333; padding-top: 5px;">
                Signature et cachet du médecin
            </p>
        </div>
    </div>

    <div class="footer">
        <p>Document généré le {{ now()->format('d/m/Y à H:i') }}</p>
        <p>Ce certificat médical est confidentiel et protégé par le secret médical.</p>
        <p>Toute falsification ou usage frauduleux est passible de poursuites judiciaires.</p>
        @if($certificate->patient_consent)
            <p style="color: #10b981; font-weight: bold;">✓ Consentement patient obtenu le {{ $certificate->consent_given_at?->format('d/m/Y') }}</p>
        @endif
    </div>
</body>
</html>
