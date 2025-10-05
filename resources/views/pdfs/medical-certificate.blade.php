<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificat Médical - {{ $certificate->certificate_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11pt;
            line-height: 1.6;
            color: #333;
            padding: 40px;
        }

        .header {
            border-bottom: 3px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: start;
        }

        .logo {
            font-size: 24pt;
            font-weight: bold;
            color: #2563eb;
        }

        .clinic-info {
            text-align: right;
            font-size: 10pt;
            line-height: 1.4;
        }

        .clinic-info strong {
            font-size: 12pt;
            color: #2563eb;
        }

        .document-title {
            text-align: center;
            font-size: 18pt;
            font-weight: bold;
            color: #1e40af;
            margin: 30px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .certificate-number {
            text-align: right;
            font-size: 9pt;
            color: #666;
            margin-bottom: 20px;
        }

        .content {
            margin: 30px 0;
            padding: 20px;
            background-color: #f9fafb;
            border-left: 4px solid #2563eb;
        }

        .section {
            margin-bottom: 25px;
        }

        .section-title {
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 8px;
            font-size: 12pt;
        }

        .section-content {
            padding-left: 15px;
            color: #4b5563;
        }

        .info-row {
            margin-bottom: 10px;
        }

        .info-label {
            font-weight: bold;
            color: #374151;
            display: inline-block;
            min-width: 150px;
        }

        .info-value {
            color: #1f2937;
        }

        .medical-findings {
            background-color: white;
            padding: 15px;
            border-radius: 4px;
            margin-top: 10px;
            border: 1px solid #e5e7eb;
            white-space: pre-line;
        }

        .signature-section {
            margin-top: 60px;
            display: flex;
            justify-content: space-between;
        }

        .signature-block {
            width: 45%;
        }

        .signature-line {
            border-top: 1px solid #333;
            margin-top: 60px;
            padding-top: 8px;
            text-align: center;
            font-size: 10pt;
        }

        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 2px solid #e5e7eb;
            font-size: 8pt;
            color: #6b7280;
            text-align: center;
        }

        .verification-code {
            margin-top: 20px;
            padding: 10px;
            background-color: #f3f4f6;
            border-radius: 4px;
            text-align: center;
            font-size: 9pt;
        }

        .qr-code {
            text-align: center;
            margin-top: 20px;
        }

        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 80pt;
            color: rgba(0, 0, 0, 0.05);
            z-index: -1;
            font-weight: bold;
        }

        @page {
            margin: 2cm;
        }
    </style>
</head>
<body>
    {{-- Watermark for draft/cancelled --}}
    @if(in_array($certificate->status, ['draft', 'cancelled']))
        <div class="watermark">{{ strtoupper($certificate->status) }}</div>
    @endif

    {{-- Header --}}
    <div class="header">
        <div class="header-content">
            <div class="logo">
                🏥 MedCare
            </div>
            <div class="clinic-info">
                <strong>Cabinet Médical MedCare</strong><br>
                123 Avenue de la Santé<br>
                75001 Paris, France<br>
                Tél: +33 1 23 45 67 89<br>
                Email: contact@medcare.fr
            </div>
        </div>
    </div>

    {{-- Certificate Number --}}
    <div class="certificate-number">
        N° {{ $certificate->certificate_number }}<br>
        Date d'émission: {{ \Carbon\Carbon::parse($certificate->issue_date)->format('d/m/Y') }}
    </div>

    {{-- Title --}}
    <div class="document-title">
        Certificat Médical
    </div>

    {{-- Content --}}
    <div class="content">
        {{-- Patient Information --}}
        <div class="section">
            <div class="section-title">Informations Patient</div>
            <div class="section-content">
                <div class="info-row">
                    <span class="info-label">Nom complet:</span>
                    <span class="info-value">{{ $certificate->patient->user->name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Date de naissance:</span>
                    <span class="info-value">{{ $certificate->patient->date_of_birth ? \Carbon\Carbon::parse($certificate->patient->date_of_birth)->format('d/m/Y') : 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Adresse:</span>
                    <span class="info-value">{{ $certificate->patient->address ?? 'N/A' }}</span>
                </div>
            </div>
        </div>

        {{-- Certificate Type --}}
        <div class="section">
            <div class="section-title">Type de Certificat</div>
            <div class="section-content">
                <div class="info-value">
                    @switch($certificate->certificate_type)
                        @case('sick_leave') Arrêt de travail @break
                        @case('fitness') Certificat d'aptitude @break
                        @case('vaccination') Certificat de vaccination @break
                        @case('medical_visit') Visite médicale @break
                        @case('sport') Certificat sportif @break
                        @case('travel') Certificat de voyage @break
                        @default {{ ucfirst($certificate->certificate_type) }}
                    @endswitch
                </div>
            </div>
        </div>

        {{-- Medical Findings --}}
        @if($certificate->diagnosis || $certificate->medical_findings)
        <div class="section">
            <div class="section-title">Constatations Médicales</div>
            <div class="section-content">
                <div class="medical-findings">
                    @if($certificate->diagnosis)
                        <strong>Diagnostic:</strong><br>
                        {{ $certificate->diagnosis }}<br><br>
                    @endif
                    @if($certificate->medical_findings)
                        <strong>Observations:</strong><br>
                        {{ $certificate->medical_findings }}
                    @endif
                </div>
            </div>
        </div>
        @endif

        {{-- Duration (for sick leave) --}}
        @if($certificate->certificate_type === 'sick_leave' && $certificate->start_date && $certificate->end_date)
        <div class="section">
            <div class="section-title">Durée de l'Arrêt</div>
            <div class="section-content">
                <div class="info-row">
                    <span class="info-label">Du:</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($certificate->start_date)->format('d/m/Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Au:</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($certificate->end_date)->format('d/m/Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Durée:</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($certificate->start_date)->diffInDays(\Carbon\Carbon::parse($certificate->end_date)) + 1 }} jour(s)</span>
                </div>
            </div>
        </div>
        @endif

        {{-- Recommendations --}}
        @if($certificate->recommendations)
        <div class="section">
            <div class="section-title">Recommandations</div>
            <div class="section-content">
                <div class="medical-findings">
                    {{ $certificate->recommendations }}
                </div>
            </div>
        </div>
        @endif

        {{-- Restrictions --}}
        @if($certificate->restrictions)
        <div class="section">
            <div class="section-title">Restrictions</div>
            <div class="section-content">
                <div class="medical-findings">
                    {{ $certificate->restrictions }}
                </div>
            </div>
        </div>
        @endif
    </div>

    {{-- Signature Section --}}
    <div class="signature-section">
        <div class="signature-block">
            <div style="margin-bottom: 10px;">
                <strong>Date:</strong> {{ \Carbon\Carbon::parse($certificate->issue_date)->format('d/m/Y') }}
            </div>
            <div style="margin-bottom: 10px;">
                <strong>Lieu:</strong> Paris
            </div>
        </div>
        <div class="signature-block">
            <div class="signature-line">
                <strong>Dr. {{ $certificate->doctor->user->name }}</strong><br>
                {{ $certificate->doctor->specialization->name ?? 'Médecin' }}<br>
                N° RPPS: {{ $certificate->doctor->license_number ?? 'N/A' }}
            </div>
        </div>
    </div>

    {{-- Verification Code --}}
    <div class="verification-code">
        <strong>Code de vérification:</strong> {{ strtoupper(substr(md5($certificate->certificate_number), 0, 10)) }}<br>
        <small>Vérifiez l'authenticité de ce document sur notre site web</small>
    </div>

    {{-- Footer --}}
    <div class="footer">
        Ce document est confidentiel et destiné exclusivement à son destinataire.<br>
        Toute reproduction, distribution ou utilisation non autorisée est strictement interdite.<br>
        <br>
        Cabinet Médical MedCare - RCS Paris B 123 456 789 - APE 8610Z<br>
        Document généré le {{ now()->format('d/m/Y à H:i') }}
    </div>
</body>
</html>
