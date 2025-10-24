<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('pdfs.certificate.title') }} - {{ $certificate->certificate_number }}</title>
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
                🏥 {{ config('app.name', 'MedCare') }}
            </div>
            <div class="clinic-info">
                <strong>{{ config('app.name', __('pdfs.clinic_info.name')) }}</strong><br>
                {{ config('app.address', __('pdfs.clinic_info.address')) }}<br>
                {{ config('app.postal_code', '75001') }} {{ config('app.city', 'Paris') }}, {{ config('app.country', 'France') }}<br>
                {{ __('pdfs.footer.phone') }}: {{ config('app.phone', '+33 1 23 45 67 89') }}<br>
                {{ __('pdfs.footer.email') }}: {{ config('app.email', 'contact@medcare.fr') }}
            </div>
        </div>
    </div>

    {{-- Certificate Number --}}
    <div class="certificate-number">
        {{ __('pdfs.certificate.certificate_number') }} {{ $certificate->certificate_number }}<br>
        {{ __('pdfs.certificate.issue_date') }}: {{ \Carbon\Carbon::parse($certificate->issue_date)->format('d/m/Y') }}
    </div>

    {{-- Title --}}
    <div class="document-title">
        {{ __('pdfs.certificate.title') }}
    </div>

    {{-- Content --}}
    <div class="content">
        {{-- Patient Information --}}
        <div class="section">
            <div class="section-title">{{ __('pdfs.certificate.patient_info') }}</div>
            <div class="section-content">
                <div class="info-row">
                    <span class="info-label">{{ __('pdfs.certificate.patient_name') }}:</span>
                    <span class="info-value">{{ $certificate->patient->user->name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">{{ __('pdfs.certificate.patient_dob') }}:</span>
                    <span class="info-value">{{ $certificate->patient->date_of_birth ? \Carbon\Carbon::parse($certificate->patient->date_of_birth)->format('d/m/Y') : 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">{{ __('pdfs.certificate.patient_address') }}:</span>
                    <span class="info-value">{{ $certificate->patient->address ?? 'N/A' }}</span>
                </div>
            </div>
        </div>

        {{-- Certificate Type --}}
        <div class="section">
            <div class="section-title">{{ __('pdfs.certificate.certification') }}</div>
            <div class="section-content">
                <div class="info-value">
                    @switch($certificate->certificate_type)
                        @case('sick_leave') {{ __('pdfs.certificate.sick_leave.title') }} @break
                        @case('fitness') {{ __('pdfs.certificate.fitness.title') }} @break
                        @case('vaccination') {{ __('pdfs.certificate.vaccination.title') }} @break
                        @case('medical_visit') {{ __('pdfs.certificate.title') }} @break
                        @case('sport') {{ __('pdfs.certificate.sports.title') }} @break
                        @case('travel') {{ __('pdfs.certificate.title') }} @break
                        @default {{ ucfirst($certificate->certificate_type) }}
                    @endswitch
                </div>
            </div>
        </div>

        {{-- Medical Findings --}}
        @if($certificate->diagnosis || $certificate->medical_findings)
        <div class="section">
            <div class="section-title">{{ __('pdfs.certificate.diagnosis') }}</div>
            <div class="section-content">
                <div class="medical-findings">
                    @if($certificate->diagnosis)
                        <strong>{{ __('pdfs.certificate.diagnosis') }}:</strong><br>
                        {{ $certificate->diagnosis }}<br><br>
                    @endif
                    @if($certificate->medical_findings)
                        <strong>{{ __('pdfs.certificate.treatment') }}:</strong><br>
                        {{ $certificate->medical_findings }}
                    @endif
                </div>
            </div>
        </div>
        @endif

        {{-- Duration (for sick leave) --}}
        @if($certificate->certificate_type === 'sick_leave' && $certificate->start_date && $certificate->end_date)
        <div class="section">
            <div class="section-title">{{ __('pdfs.certificate.sick_leave.period') }}</div>
            <div class="section-content">
                <div class="info-row">
                    <span class="info-label">{{ __('pdfs.certificate.sick_leave.from') }}:</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($certificate->start_date)->format('d/m/Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">{{ __('pdfs.certificate.sick_leave.to') }}:</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($certificate->end_date)->format('d/m/Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">{{ __('pdfs.certificate.sick_leave.total_days') }}:</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($certificate->start_date)->diffInDays(\Carbon\Carbon::parse($certificate->end_date)) + 1 }} {{ __('pdfs.certificate.sick_leave.total_days') }}</span>
                </div>
            </div>
        </div>
        @endif

        {{-- Recommendations --}}
        @if($certificate->recommendations)
        <div class="section">
            <div class="section-title">{{ __('pdfs.certificate.sick_leave.notes') }}</div>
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
            <div class="section-title">{{ __('pdfs.certificate.fitness.restrictions') }}</div>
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
                <strong>{{ __('pdfs.date') }}:</strong> {{ \Carbon\Carbon::parse($certificate->issue_date)->format('d/m/Y') }}
            </div>
            <div style="margin-bottom: 10px;">
                <strong>{{ __('pdfs.certificate.examination_date') }}:</strong> {{ config('app.city', 'Paris') }}
            </div>
        </div>
        <div class="signature-block">
            <div class="signature-line">
                <strong>Dr. {{ $certificate->doctor->user->name }}</strong><br>
                {{ $certificate->doctor->specialization->name ?? __('pdfs.certificate.doctor_name') }}<br>
                {{ __('pdfs.certificate.doctor_license') }}: {{ $certificate->doctor->license_number ?? 'N/A' }}
            </div>
        </div>
    </div>

    {{-- Verification Code --}}
    <div class="verification-code">
        <strong>{{ __('pdfs.certificate.verification') }}:</strong> {{ strtoupper(substr(md5($certificate->certificate_number), 0, 10)) }}<br>
        <small>{{ __('pdfs.certificate.verification') }}</small>
    </div>

    {{-- Footer --}}
    <div class="footer">
        {{ __('pdfs.footer.confidential_notice') }}<br>
        {{ __('pdfs.footer.unauthorized_access') }}<br>
        <br>
        {{ config('app.name') }} - {{ __('pdfs.invoice.tax_id') }} {{ config('app.tax_id', 'B 123 456 789') }}<br>
        {{ __('pdfs.generated_on', ['date' => now()->format('d/m/Y à H:i')]) }}
    </div>
</body>
</html>
