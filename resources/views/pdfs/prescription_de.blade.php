<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rezept - {{ $prescription->prescription_number }}</title>
    <style>
        @page {
            margin: 2cm;
            size: A4;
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
            text-align: left;
            margin-bottom: 15px;
        }

        .clinic-info h1 {
            color: #2563eb;
            font-size: 20pt;
            margin: 0 0 10px 0;
            font-weight: bold;
        }

        .clinic-info p {
            margin: 3px 0;
            color: #666;
            font-size: 10pt;
        }

        .doctor-info {
            background: #f8fafc;
            padding: 15px;
            border-left: 4px solid #2563eb;
            margin-bottom: 20px;
        }

        .patient-info {
            background: #f1f5f9;
            padding: 15px;
            border-left: 4px solid #10b981;
            margin-bottom: 30px;
        }

        .prescription-header {
            text-align: center;
            font-size: 20pt;
            font-weight: bold;
            color: #2563eb;
            margin: 30px 0 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .medications {
            margin: 30px 0;
            border: 2px solid #e2e8f0;
            padding: 20px;
            background: white;
        }

        .medication-item {
            border-bottom: 1px dashed #cbd5e1;
            padding: 15px 0;
            margin-bottom: 15px;
        }

        .medication-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .medication-name {
            font-size: 13pt;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 8px;
        }

        .medication-details {
            color: #475569;
            margin: 5px 0;
            padding-left: 20px;
        }

        .instructions {
            background: #fef3c7;
            border: 2px solid #f59e0b;
            padding: 15px;
            margin: 20px 0;
        }

        .instructions h3 {
            margin-top: 0;
            color: #92400e;
            font-size: 12pt;
        }

        .warnings {
            background: #fee2e2;
            border: 2px solid #dc2626;
            padding: 15px;
            margin: 20px 0;
        }

        .warnings h3 {
            margin-top: 0;
            color: #991b1b;
            font-size: 12pt;
        }

        .footer {
            margin-top: 50px;
            border-top: 2px solid #2563eb;
            padding-top: 20px;
        }

        .signature-section {
            display: table;
            width: 100%;
            margin-top: 40px;
        }

        .signature-box {
            display: table-cell;
            text-align: center;
            width: 50%;
            vertical-align: top;
        }

        .signature-line {
            margin-top: 50px;
            border-top: 1px solid #333;
            padding-top: 5px;
            width: 80%;
            margin-left: auto;
            margin-right: auto;
        }

        .qr-code {
            text-align: center;
            margin: 30px 0;
        }

        .qr-code img {
            width: 120px;
            height: 120px;
        }

        .verification-code {
            text-align: center;
            font-size: 11pt;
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
            font-weight: bold;
        }

        .btm-badge {
            display: inline-block;
            background: #dc2626;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 9pt;
            margin-left: 10px;
            font-weight: bold;
        }

        .info-row {
            margin: 5px 0;
        }

        .info-label {
            font-weight: bold;
            color: #475569;
            display: inline-block;
            width: 140px;
        }

        .metadata-box {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            padding: 10px 15px;
            margin: 20px 0;
            text-align: center;
        }

        .metadata-box strong {
            color: #2563eb;
        }

        .validity-warning {
            background: #fef3c7;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
            margin: 15px 0;
            font-weight: bold;
            color: #92400e;
        }

        .aut-idem {
            margin: 15px 0;
            padding: 10px;
            background: #f1f5f9;
            border-left: 3px solid #64748b;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="clinic-info">
            <h1>Arztpraxis {{ config('app.name', 'Medizinisches Zentrum') }}</h1>
            <p><strong>Adresse:</strong> Praxisadresse • PLZ Stadt</p>
            <p><strong>Telefon:</strong> +49 (0) XXX XXXXXXX • <strong>E-Mail:</strong> praxis@beispiel.de</p>
        </div>
    </div>

    <div class="doctor-info">
        <h2 style="margin-top: 0; color: #2563eb; font-size: 13pt;">Verordnender Arzt</h2>
        <div class="info-row">
            <span class="info-label">Name:</span> Dr. med. {{ $prescription->doctor->user->first_name }} {{ $prescription->doctor->user->last_name }}
        </div>
        <div class="info-row">
            <span class="info-label">Fachgebiet:</span> {{ $prescription->doctor->specialization }}
        </div>
        <div class="info-row">
            <span class="info-label">Arztnummer:</span> {{ $prescription->doctor->license_number }}
        </div>
        @if($prescription->doctor->user->phone)
        <div class="info-row">
            <span class="info-label">Telefon:</span> {{ $prescription->doctor->user->phone }}
        </div>
        @endif
    </div>

    <div class="patient-info">
        <h2 style="margin-top: 0; color: #2563eb; font-size: 13pt;">Patientendaten</h2>
        <div class="info-row">
            <span class="info-label">Name:</span> {{ $prescription->patient->user->first_name }} {{ $prescription->patient->user->last_name }}
        </div>
        <div class="info-row">
            <span class="info-label">Geburtsdatum:</span> {{ \Carbon\Carbon::parse($prescription->patient->date_of_birth)->format('d.m.Y') }}
        </div>
        @if($prescription->patient->social_security_number)
        <div class="info-row">
            <span class="info-label">Versichertennr.:</span> {{ $prescription->patient->social_security_number }}
        </div>
        @endif
        @if($prescription->patient->user->address)
        <div class="info-row">
            <span class="info-label">Anschrift:</span> {{ $prescription->patient->user->address }}
        </div>
        @endif
    </div>

    <div class="prescription-header">
        Rezept
        @if($prescription->is_renewable)
            <span class="renewable-badge">Verlängerbar</span>
        @endif
        @if($prescription->is_narcotic)
            <span class="btm-badge">BTM</span>
        @endif
    </div>

    <div class="metadata-box">
        <strong>Rezept-Nr.:</strong> {{ $prescription->prescription_number }}<br>
        <strong>Ausstellungsdatum:</strong> {{ $prescription->prescription_date->format('d.m.Y') }}<br>
        <strong>Gültig bis:</strong> {{ $prescription->valid_until->format('d.m.Y') }}
    </div>

    @if($prescription->is_narcotic)
    <div class="validity-warning">
        ⚠️ Betäubungsmittelrezept - Gültig für 7 Tage ab Ausstellungsdatum
    </div>
    @endif

    <div class="medications">
        <h3 style="margin-top: 0; color: #1e40af; font-size: 14pt; border-bottom: 2px solid #2563eb; padding-bottom: 10px;">
            Rp. (Verordnung)
        </h3>

        @foreach($prescription->medications as $index => $medication)
            <div class="medication-item">
                <div class="medication-name">{{ $index + 1 }}. {{ $medication['name'] }}</div>

                @if(isset($medication['dosage']))
                    <div class="medication-details"><strong>Dosierung:</strong> {{ $medication['dosage'] }}</div>
                @endif

                @if(isset($medication['frequency']))
                    <div class="medication-details"><strong>Einnahme:</strong> {{ $medication['frequency'] }}</div>
                @endif

                @if(isset($medication['duration']))
                    <div class="medication-details"><strong>Behandlungsdauer:</strong> {{ $medication['duration'] }}</div>
                @endif

                @if(isset($medication['instructions']))
                    <div class="medication-details"><strong>Hinweise:</strong> {{ $medication['instructions'] }}</div>
                @endif

                @if(isset($medication['quantity']))
                    <div class="medication-details"><strong>Menge:</strong> {{ $medication['quantity'] }}</div>
                @endif
            </div>
        @endforeach
    </div>

    <div class="aut-idem">
        <label style="font-weight: bold;">
            <input type="checkbox" {{ !$prescription->is_renewable ? 'checked' : '' }}>
            Aut idem (Austausch ausgeschlossen)
        </label>
    </div>

    @if($prescription->general_instructions)
        <div class="instructions">
            <h3>Allgemeine Hinweise</h3>
            <p>{{ $prescription->general_instructions }}</p>
        </div>
    @endif

    @if($prescription->warnings)
        <div class="warnings">
            <h3>⚠️ Wichtige Hinweise und Warnungen</h3>
            <p>{{ $prescription->warnings }}</p>
        </div>
    @endif

    @if($prescription->requires_id_verification)
        <div style="background: #fee2e2; border: 2px solid #dc2626; padding: 10px; border-radius: 5px; text-align: center; margin: 20px 0;">
            <strong>⚠️ Identitätsnachweis bei Abgabe erforderlich</strong>
        </div>
    @endif

    <div class="qr-code">
        <img src="{{ $qrCodeUrl }}" alt="QR-Code zur Verifizierung">
        <div class="verification-code">Verifizierungscode: {{ $prescription->prescription_number }}</div>
        <p style="font-size: 8pt; color: #666;">Scannen Sie den Code zur Authentizitätsprüfung</p>
    </div>

    <div class="footer">
        <div class="signature-section">
            <div class="signature-box">
                <p style="font-weight: bold; color: #475569;">Datum und Stempel</p>
                <div class="signature-line">
                    {{ $prescription->prescription_date->format('d.m.Y') }}
                </div>
            </div>
            <div class="signature-box">
                <p style="font-weight: bold; color: #475569;">Unterschrift des Arztes</p>
                <div class="signature-line">
                    Dr. med. {{ $prescription->doctor->user->last_name }}
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 40px; padding-top: 20px; border-top: 1px solid #e2e8f0; font-size: 8pt; color: #666;">
            <p><strong>Erstellt am:</strong> {{ now()->format('d.m.Y') }} um {{ now()->format('H:i') }} Uhr</p>
            <p>Dieses Dokument ist vertraulich und ausschließlich für den Patienten und autorisierte medizinische Fachkräfte bestimmt.</p>
            <p style="margin-top: 10px; font-style: italic;">
                Gemäß § 2 der Arzneimittelverschreibungsverordnung (AMVV) und § 13 des Betäubungsmittelgesetzes (BtMG)
            </p>
        </div>
    </div>
</body>
</html>
