<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('pdfs.certificate.title') }} - {{ $certificate->certificate_number }}</title>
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
    <div class="watermark">{{ __('pdfs.confidential') }}</div>

    <div class="header">
        <div class="clinic-info">
            <h1>{{ config('app.name') }}</h1>
            <p>{{ __('pdfs.footer.address') }} • {{ __('pdfs.footer.phone') }} • {{ __('pdfs.footer.email') }}</p>
        </div>
    </div>

    <div class="certificate-title">
        {{ __('pdfs.certificate.title') }}
    </div>

    <div class="certificate-type">
        {{ ucfirst(str_replace('_', ' ', $certificate->certificate_type)) }}
    </div>

    <div style="text-align: center; margin-bottom: 30px;">
        <strong>{{ __('pdfs.certificate.certificate_number') }} {{ $certificate->certificate_number }}</strong><br>
        {{ __('pdfs.certificate.issue_date') }}: {{ $certificate->issue_date->locale(app()->getLocale())->format('d/m/Y') }}
    </div>

    <div class="doctor-info">
        <h3 style="margin-top: 0; color: #2563eb;">{{ __('pdfs.certificate.doctor_info') }}</h3>
        <div class="info-row">
            <span class="info-label">Dr.</span> {{ $certificate->doctor->user->first_name }} {{ $certificate->doctor->user->last_name }}
        </div>
        <div class="info-row">
            <span class="info-label">{{ __('pdfs.certificate.doctor_specialty') }}:</span> {{ $certificate->doctor->specialization }}
        </div>
        <div class="info-row">
            <span class="info-label">{{ __('pdfs.certificate.doctor_license') }}:</span> {{ $certificate->doctor->license_number }}
        </div>
    </div>

    <div class="patient-info">
        <h3 style="margin-top: 0; color: #2563eb;">{{ __('pdfs.certificate.patient_info') }}</h3>
        <div class="info-row">
            <span class="info-label">{{ __('pdfs.certificate.patient_name') }}:</span> {{ $certificate->patient->user->first_name }} {{ $certificate->patient->user->last_name }}
        </div>
        <div class="info-row">
            <span class="info-label">{{ __('pdfs.certificate.patient_dob') }}:</span> {{ \Carbon\Carbon::parse($certificate->patient->date_of_birth)->locale(app()->getLocale())->format('d/m/Y') }}
        </div>
        @if($certificate->patient->social_security_number)
            <div class="info-row">
                <span class="info-label">{{ __('pdfs.invoice.insurance_provider') }}:</span> {{ $certificate->patient->social_security_number }}
            </div>
        @endif
    </div>

    <div class="certificate-body">
        <p class="certificate-text">
            {{ __('pdfs.certificate.declaration') }}
            <span class="emphasis">Dr. {{ $certificate->doctor->user->first_name }} {{ $certificate->doctor->user->last_name }}</span>,
            {{ __('pdfs.certificate.doctor_specialty') }} {{ $certificate->doctor->specialization }},
            <span class="emphasis">{{ $certificate->patient->user->first_name }} {{ $certificate->patient->user->last_name }}</span>.
        </p>

        @if($certificate->diagnosis_summary)
            <div class="details-section">
                <h3>{{ __('pdfs.certificate.diagnosis') }}</h3>
                <p>{{ $certificate->diagnosis_summary }}</p>
            </div>
        @endif

        @if($certificate->medical_findings)
            <div class="details-section">
                <h3>{{ __('pdfs.certificate.certification') }}</h3>
                <p>{{ $certificate->medical_findings }}</p>
            </div>
        @endif

        @switch($certificate->certificate_type)
            @case('sick_leave')
                <p class="certificate-text">
                    {{ __('pdfs.certificate.sick_leave.unable_to_work') }}
                    @if($certificate->valid_from && $certificate->valid_until)
                        {{ __('pdfs.certificate.sick_leave.from') }} <span class="emphasis">{{ $certificate->valid_from->locale(app()->getLocale())->format('d/m/Y') }}</span>
                        {{ __('pdfs.certificate.sick_leave.to') }} <span class="emphasis">{{ $certificate->valid_until->locale(app()->getLocale())->format('d/m/Y') }}</span>
                        ({{ $certificate->duration_days }} {{ __('pdfs.certificate.sick_leave.total_days') }})
                    @endif
                    @if($certificate->with_hospital_stay)
                        <span class="badge badge-warning">{{ __('pdfs.patient_history.hospitalizations') }}</span>
                    @endif
                    @if($certificate->work_accident)
                        <span class="badge badge-danger">{{ __('pdfs.certificate.sick_leave.work_restrictions') }}</span>
                    @endif
                    @if($certificate->allows_outings)
                        <span class="badge badge-success">{{ __('ui.status.approved') }}</span>
                    @endif
                </p>
                @break

            @case('sports')
                <p class="certificate-text">
                    {{ __('pdfs.certificate.sports.cleared_for') }}: <span class="emphasis">{{ $certificate->sports_level ?? __('pdfs.certificate.fitness.fit_for_work') }}</span>.
                </p>
                @if($certificate->sports_restrictions)
                    <div class="details-section">
                        <h3>{{ __('pdfs.certificate.sports.restrictions') }}</h3>
                        <p>{{ $certificate->sports_restrictions }}</p>
                    </div>
                @endif
                @break

            @case('fitness_to_work')
                <p class="certificate-text">
                    {{ __('pdfs.certificate.fitness.fit_for_work') }}.
                </p>
                @if($certificate->workplace_restrictions)
                    <div class="details-section">
                        <h3>{{ __('pdfs.certificate.sick_leave.work_restrictions') }}</h3>
                        <p>{{ $certificate->workplace_restrictions }}</p>
                    </div>
                @endif
                @break
        @endswitch

        @if($certificate->recommendations)
            <div class="details-section">
                <h3>{{ __('pdfs.certificate.sick_leave.notes') }}</h3>
                <p>{{ $certificate->recommendations }}</p>
            </div>
        @endif

        @if($certificate->restrictions)
            <div class="details-section">
                <h3>{{ __('pdfs.certificate.fitness.restrictions') }}</h3>
                <p>{{ $certificate->restrictions }}</p>
            </div>
        @endif

        @if($certificate->additional_notes)
            <div class="details-section">
                <h3>{{ __('pdfs.certificate.sick_leave.notes') }}</h3>
                <p>{{ $certificate->additional_notes }}</p>
            </div>
        @endif

        <p class="certificate-text" style="margin-top: 30px;">
            {{ __('pdfs.certificate.legal_notice') }}
        </p>
    </div>

    @if($certificate->is_confidential)
        <div class="confidential-notice">
            🔒 {{ __('pdfs.confidential') }} - {{ __('pdfs.footer.confidential_notice') }}
        </div>
    @endif

    <div class="qr-section">
        <img src="{{ $qrCodeUrl }}" alt="{{ __('pdfs.certificate.verification') }}">
        <div class="verification-code">{{ $certificate->verification_code }}</div>
        <div class="verification-info">
            {{ __('pdfs.certificate.verification') }}
        </div>
    </div>

    <div class="signature-section">
        <div class="signature-box">
            <p><strong>{{ __('pdfs.footer.address') }}</strong></p>
            <p style="margin-top: 30px;">_______________________</p>
        </div>
        <div class="signature-box">
            <p><strong>{{ __('pdfs.date') }} {{ $certificate->issue_date->locale(app()->getLocale())->format('d/m/Y') }}</strong></p>
            <p style="margin-top: 40px; border-top: 1px solid #333; padding-top: 5px;">
                {{ __('pdfs.signature') }} {{ __('pdfs.stamp') }}
            </p>
        </div>
    </div>

    <div class="footer">
        <p>{{ __('pdfs.generated_on', ['date' => now()->locale(app()->getLocale())->format('d/m/Y H:i')]) }}</p>
        <p>{{ __('pdfs.footer.confidential_notice') }}</p>
        <p>{{ __('pdfs.footer.unauthorized_access') }}</p>
        @if($certificate->patient_consent)
            <p style="color: #10b981; font-weight: bold;">✓ {{ __('pdfs.gdpr_export.consents') }} {{ $certificate->consent_given_at?->locale(app()->getLocale())->format('d/m/Y') }}</p>
        @endif
    </div>
</body>
</html>
