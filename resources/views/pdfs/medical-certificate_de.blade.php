<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ärztliches Attest - {{ $certificate->certificate_number }}</title>
    <style>
        @page {
            margin: 2cm;
            size: A4;
        }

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
            display: table;
            width: 100%;
        }

        .logo {
            font-size: 20pt;
            font-weight: bold;
            color: #2563eb;
            display: table-cell;
            width: 50%;
        }

        .clinic-info {
            display: table-cell;
            text-align: right;
            font-size: 9pt;
            line-height: 1.4;
            vertical-align: top;
        }

        .clinic-info strong {
            font-size: 11pt;
            color: #2563eb;
        }

        .document-title {
            text-align: center;
            font-size: 20pt;
            font-weight: bold;
            color: #1e40af;
            margin: 30px 0;
            text-transform: uppercase;
            letter-spacing: 2px;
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
            min-width: 170px;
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
            display: table;
            width: 100%;
        }

        .signature-block {
            display: table-cell;
            width: 50%;
            vertical-align: top;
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

        .duration-box {
            background: #fef3c7;
            border: 2px solid #f59e0b;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }

        .duration-box h3 {
            color: #92400e;
            margin-top: 0;
            font-size: 12pt;
        }

        .important-notice {
            background: #fee2e2;
            border-left: 4px solid #dc2626;
            padding: 15px;
            margin: 20px 0;
        }

        .important-notice h3 {
            color: #991b1b;
            margin-top: 0;
            font-size: 12pt;
        }
    </style>
</head>
<body>
    {{-- Watermark für Entwurf/Storniert --}}
    @if(in_array($certificate->status, ['draft', 'cancelled']))
        <div class="watermark">{{ strtoupper($certificate->status === 'draft' ? 'ENTWURF' : 'STORNIERT') }}</div>
    @endif

    {{-- Kopfzeile --}}
    <div class="header">
        <div class="header-content">
            <div class="logo">
                Arztpraxis {{ config('app.name', 'Medizinisches Zentrum') }}
            </div>
            <div class="clinic-info">
                <strong>{{ config('app.name', 'Medizinisches Zentrum') }}</strong><br>
                {{ config('app.address', 'Praxisadresse') }}<br>
                {{ config('app.postal_code', 'PLZ') }} {{ config('app.city', 'Stadt') }}, {{ config('app.country', 'Deutschland') }}<br>
                Telefon: {{ config('app.phone', '+49 XXX XXXXXXX') }}<br>
                E-Mail: {{ config('app.email', 'praxis@beispiel.de') }}
            </div>
        </div>
    </div>

    {{-- Attestnummer --}}
    <div class="certificate-number">
        Attest-Nr.: {{ $certificate->certificate_number }}<br>
        Ausstellungsdatum: {{ \Carbon\Carbon::parse($certificate->issue_date)->format('d.m.Y') }}
    </div>

    {{-- Titel --}}
    <div class="document-title">
        Ärztliches Attest
    </div>

    {{-- Inhalt --}}
    <div class="content">
        {{-- Patienteninformationen --}}
        <div class="section">
            <div class="section-title">Patientendaten</div>
            <div class="section-content">
                <div class="info-row">
                    <span class="info-label">Name:</span>
                    <span class="info-value">{{ $certificate->patient->user->first_name }} {{ $certificate->patient->user->last_name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Geburtsdatum:</span>
                    <span class="info-value">{{ $certificate->patient->date_of_birth ? \Carbon\Carbon::parse($certificate->patient->date_of_birth)->format('d.m.Y') : 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Anschrift:</span>
                    <span class="info-value">{{ $certificate->patient->user->address ?? 'N/A' }}</span>
                </div>
                @if($certificate->patient->social_security_number)
                <div class="info-row">
                    <span class="info-label">Versichertennummer:</span>
                    <span class="info-value">{{ $certificate->patient->social_security_number }}</span>
                </div>
                @endif
            </div>
        </div>

        {{-- Attesttyp --}}
        <div class="section">
            <div class="section-title">Bescheinigung</div>
            <div class="section-content">
                <div class="info-value">
                    @switch($certificate->certificate_type)
                        @case('sick_leave')
                            <strong>Arbeitsunfähigkeitsbescheinigung (AU)</strong>
                            @break
                        @case('fitness')
                            <strong>Bescheinigung über gesundheitliche Eignung</strong>
                            @break
                        @case('vaccination')
                            <strong>Impfbescheinigung</strong>
                            @break
                        @case('medical_visit')
                            <strong>Ärztliche Untersuchung bestätigt</strong>
                            @break
                        @case('sport')
                            <strong>Sportärztliches Attest</strong>
                            @break
                        @case('travel')
                            <strong>Reisemedizinisches Attest</strong>
                            @break
                        @default
                            <strong>{{ ucfirst($certificate->certificate_type) }}</strong>
                    @endswitch
                </div>
            </div>
        </div>

        {{-- Medizinische Befunde --}}
        @if($certificate->diagnosis || $certificate->medical_findings)
        <div class="section">
            <div class="section-title">Diagnose und Befund</div>
            <div class="section-content">
                <div class="medical-findings">
                    @if($certificate->diagnosis)
                        <strong>Diagnose:</strong><br>
                        {{ $certificate->diagnosis }}<br><br>
                    @endif
                    @if($certificate->medical_findings)
                        <strong>Medizinischer Befund:</strong><br>
                        {{ $certificate->medical_findings }}
                    @endif
                </div>
            </div>
        </div>
        @endif

        {{-- Dauer (für Arbeitsunfähigkeit) --}}
        @if($certificate->certificate_type === 'sick_leave' && $certificate->start_date && $certificate->end_date)
        <div class="duration-box">
            <h3>⏱ Zeitraum der Arbeitsunfähigkeit</h3>
            <div class="info-row">
                <span class="info-label">Beginn:</span>
                <span class="info-value"><strong>{{ \Carbon\Carbon::parse($certificate->start_date)->format('d.m.Y') }}</strong></span>
            </div>
            <div class="info-row">
                <span class="info-label">Ende (voraussichtlich):</span>
                <span class="info-value"><strong>{{ \Carbon\Carbon::parse($certificate->end_date)->format('d.m.Y') }}</strong></span>
            </div>
            <div class="info-row">
                <span class="info-label">Gesamtdauer:</span>
                <span class="info-value"><strong>{{ \Carbon\Carbon::parse($certificate->start_date)->diffInDays(\Carbon\Carbon::parse($certificate->end_date)) + 1 }} Tage</strong></span>
            </div>
        </div>
        @endif

        {{-- Empfehlungen --}}
        @if($certificate->recommendations)
        <div class="section">
            <div class="section-title">Ärztliche Empfehlungen</div>
            <div class="section-content">
                <div class="medical-findings">
                    {{ $certificate->recommendations }}
                </div>
            </div>
        </div>
        @endif

        {{-- Einschränkungen --}}
        @if($certificate->restrictions)
        <div class="important-notice">
            <h3>⚠️ Wichtige Hinweise und Einschränkungen</h3>
            <p>{{ $certificate->restrictions }}</p>
        </div>
        @endif
    </div>

    {{-- Unterschriftsbereich --}}
    <div class="signature-section">
        <div class="signature-block">
            <div style="margin-bottom: 10px;">
                <strong>Ort, Datum:</strong> {{ config('app.city', 'Stadt') }}, {{ \Carbon\Carbon::parse($certificate->issue_date)->format('d.m.Y') }}
            </div>
            <div style="margin-bottom: 10px;">
                <strong>Untersuchungsdatum:</strong> {{ \Carbon\Carbon::parse($certificate->issue_date)->format('d.m.Y') }}
            </div>
        </div>
        <div class="signature-block">
            <div class="signature-line">
                <strong>Dr. med. {{ $certificate->doctor->user->first_name }} {{ $certificate->doctor->user->last_name }}</strong><br>
                {{ $certificate->doctor->specialization }}<br>
                Arztnummer: {{ $certificate->doctor->license_number ?? 'N/A' }}
            </div>
        </div>
    </div>

    {{-- Verifizierungscode --}}
    <div class="verification-code">
        <strong>Verifizierungscode:</strong> {{ strtoupper(substr(md5($certificate->certificate_number), 0, 10)) }}<br>
        <small>Zur Echtheitsüberprüfung des Dokuments</small>
    </div>

    {{-- Fußzeile --}}
    <div class="footer">
        Dieses Dokument ist vertraulich und ausschließlich für den Empfänger bestimmt.<br>
        Unbefugter Zugriff, unbefugte Nutzung oder Weitergabe sind untersagt.<br>
        <br>
        {{ config('app.name') }} - Steuernummer: {{ config('app.tax_id', 'DE 123 456 789') }}<br>
        Erstellt am: {{ now()->format('d.m.Y') }} um {{ now()->format('H:i') }} Uhr
        <br><br>
        <em style="font-size: 7pt;">
            Gemäß § 5 Entgeltfortzahlungsgesetz (EntgFG) und den Arbeitsunfähigkeits-Richtlinien
        </em>
    </div>
</body>
</html>
