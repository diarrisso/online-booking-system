<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('pdfs.patient_history.title') }} - {{ $patient->user->first_name }} {{ $patient->user->last_name }}</title>
    <style>
        @page {
            margin: 2cm;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10pt;
            line-height: 1.4;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #2563eb;
            font-size: 24pt;
            margin: 0 0 10px 0;
        }

        .patient-info {
            background: #f8fafc;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .patient-info h2 {
            color: #2563eb;
            margin-top: 0;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 10px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 15px;
        }

        .info-item {
            margin: 5px 0;
        }

        .info-label {
            font-weight: bold;
            color: #475569;
        }

        .section {
            margin: 30px 0;
            page-break-inside: avoid;
        }

        .section-title {
            background: #2563eb;
            color: white;
            padding: 10px 15px;
            font-size: 14pt;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .timeline-item {
            background: white;
            border-left: 4px solid #2563eb;
            padding: 15px;
            margin-bottom: 15px;
            page-break-inside: avoid;
        }

        .timeline-date {
            color: #2563eb;
            font-weight: bold;
            font-size: 11pt;
            margin-bottom: 5px;
        }

        .timeline-type {
            display: inline-block;
            background: #e0e7ff;
            color: #3730a3;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 8pt;
            margin-right: 10px;
        }

        .timeline-content {
            margin-top: 10px;
            padding-left: 15px;
        }

        .medication-list {
            margin: 10px 0;
            padding-left: 20px;
        }

        .medication-item {
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }

        th {
            background: #f1f5f9;
            padding: 10px;
            text-align: left;
            font-weight: bold;
            border-bottom: 2px solid #cbd5e1;
        }

        td {
            padding: 8px 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 8pt;
            font-weight: bold;
        }

        .badge-success {
            background: #d1fae5;
            color: #166534;
        }

        .badge-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .footer {
            margin-top: 50px;
            border-top: 2px solid #e2e8f0;
            padding-top: 20px;
            text-align: center;
            font-size: 8pt;
            color: #64748b;
        }

        .statistics {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin: 20px 0;
        }

        .stat-box {
            background: #f8fafc;
            padding: 15px;
            text-align: center;
            border-radius: 8px;
        }

        .stat-value {
            font-size: 18pt;
            font-weight: bold;
            color: #2563eb;
        }

        .stat-label {
            font-size: 9pt;
            color: #64748b;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ __('pdfs.patient_history.title') }}</h1>
        <p>{{ __('pdfs.footer.confidential_notice') }}</p>
    </div>

    <div class="patient-info">
        <h2>{{ __('pdfs.patient_history.patient_demographics') }}</h2>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">{{ __('pdfs.patient_history.patient_name') }}:</span>
                {{ $patient->user->first_name }} {{ $patient->user->last_name }}
            </div>
            <div class="info-item">
                <span class="info-label">{{ __('pdfs.patient_history.patient_dob') }}:</span>
                {{ \Carbon\Carbon::parse($patient->date_of_birth)->locale(app()->getLocale())->format('d/m/Y') }}
                ({{ \Carbon\Carbon::parse($patient->date_of_birth)->age }} {{ __('pdfs.patient_history.patient_age') }})
            </div>
            @if($patient->social_security_number)
                <div class="info-item">
                    <span class="info-label">{{ __('pdfs.invoice.insurance_provider') }}:</span>
                    {{ $patient->social_security_number }}
                </div>
            @endif
            @if($patient->blood_type)
                <div class="info-item">
                    <span class="info-label">{{ __('pdfs.patient_history.patient_blood_type') }}:</span>
                    {{ $patient->blood_type }}
                </div>
            @endif
            @if($patient->allergies)
                <div class="info-item">
                    <span class="info-label">{{ __('pdfs.patient_history.allergies') }}:</span>
                    {{ $patient->allergies }}
                </div>
            @endif
            <div class="info-item">
                <span class="info-label">{{ __('pdfs.patient_history.patient_contact') }}:</span>
                {{ $patient->user->phone }} / {{ $patient->user->email }}
            </div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">{{ __('pdfs.patient_history.medical_history') }}</div>
        <div class="statistics">
            <div class="stat-box">
                <div class="stat-value">{{ $patient->appointments->count() }}</div>
                <div class="stat-label">{{ __('pdfs.patient_history.visits') }}</div>
            </div>
            <div class="stat-box">
                <div class="stat-value">{{ $patient->medicalRecords->count() }}</div>
                <div class="stat-label">{{ __('pdfs.gdpr_export.sections.medical_records') }}</div>
            </div>
            <div class="stat-box">
                <div class="stat-value">{{ $patient->prescriptions->count() }}</div>
                <div class="stat-label">{{ __('pdfs.gdpr_export.sections.prescriptions') }}</div>
            </div>
            <div class="stat-box">
                <div class="stat-value">{{ $patient->certificates->count() }}</div>
                <div class="stat-label">{{ __('pdfs.certificate.title') }}</div>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">{{ __('pdfs.gdpr_export.sections.medical_records') }}</div>
        @foreach($patient->medicalRecords as $record)
            <div class="timeline-item">
                <div class="timeline-date">
                    {{ $record->visit_date->locale(app()->getLocale())->format('d/m/Y') }}
                    <span class="timeline-type">{{ __('pdfs.patient_history.visit_type') }}</span>
                </div>
                <div class="timeline-content">
                    <p><strong>{{ __('pdfs.certificate.doctor_name') }}:</strong> Dr. {{ $record->doctor->user->first_name }} {{ $record->doctor->user->last_name }}</p>
                    @if($record->chief_complaint)
                        <p><strong>{{ __('pdfs.patient_history.chief_complaint') }}:</strong> {{ $record->chief_complaint }}</p>
                    @endif
                    @if($record->diagnosis)
                        <p><strong>{{ __('pdfs.patient_history.diagnosis') }}:</strong> {{ $record->diagnosis }}</p>
                    @endif
                    @if($record->diagnosis_code)
                        <p><strong>{{ __('pdfs.invoice.diagnosis_code') }}:</strong> {{ $record->diagnosis_code }}</p>
                    @endif
                    @if($record->vital_signs)
                        <p><strong>{{ __('pdfs.patient_history.vital_signs') }}:</strong>
                            @if(isset($record->vital_signs['temperature']))
                                {{ __('pdfs.patient_history.temperature') }}: {{ $record->vital_signs['temperature'] }}°C,
                            @endif
                            @if(isset($record->vital_signs['blood_pressure']))
                                {{ __('pdfs.patient_history.blood_pressure') }}: {{ $record->vital_signs['blood_pressure'] }},
                            @endif
                            @if(isset($record->vital_signs['heart_rate']))
                                {{ __('pdfs.patient_history.heart_rate') }}: {{ $record->vital_signs['heart_rate'] }} bpm
                            @endif
                        </p>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <div class="section">
        <div class="section-title">{{ __('pdfs.gdpr_export.sections.prescriptions') }}</div>
        @foreach($patient->prescriptions as $prescription)
            <div class="timeline-item">
                <div class="timeline-date">
                    {{ $prescription->prescription_date->locale(app()->getLocale())->format('d/m/Y') }}
                    <span class="timeline-type">{{ $prescription->prescription_number }}</span>
                    @if($prescription->isValid())
                        <span class="badge badge-success">{{ __('ui.status.valid') }}</span>
                    @elseif($prescription->isExpired())
                        <span class="badge badge-danger">{{ __('ui.status.expired') }}</span>
                    @endif
                </div>
                <div class="timeline-content">
                    <p><strong>{{ __('pdfs.certificate.doctor_name') }}:</strong> Dr. {{ $prescription->doctor->user->last_name }}</p>
                    <div class="medication-list">
                        @foreach($prescription->medications as $med)
                            <div class="medication-item">
                                • {{ $med['name'] }} - {{ $med['dosage'] }} - {{ $med['frequency'] }}
                                @if(isset($med['duration']))
                                    ({{ $med['duration'] }})
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="section">
        <div class="section-title">{{ __('pdfs.certificate.title') }}</div>
        @foreach($patient->certificates as $certificate)
            <div class="timeline-item">
                <div class="timeline-date">
                    {{ $certificate->issue_date->locale(app()->getLocale())->format('d/m/Y') }}
                    <span class="timeline-type">{{ ucfirst(str_replace('_', ' ', $certificate->certificate_type)) }}</span>
                </div>
                <div class="timeline-content">
                    <p><strong>{{ __('pdfs.certificate.doctor_name') }}:</strong> Dr. {{ $certificate->doctor->user->last_name }}</p>
                    <p><strong>{{ __('pdfs.certificate.certificate_number') }}</strong> {{ $certificate->certificate_number }}</p>
                    @if($certificate->valid_from && $certificate->valid_until)
                        <p><strong>{{ __('pdfs.certificate.sick_leave.period') }}:</strong>
                            {{ __('pdfs.certificate.sick_leave.from') }} {{ $certificate->valid_from->locale(app()->getLocale())->format('d/m/Y') }}
                            {{ __('pdfs.certificate.sick_leave.to') }} {{ $certificate->valid_until->locale(app()->getLocale())->format('d/m/Y') }}
                            ({{ $certificate->duration_days }} {{ __('pdfs.certificate.sick_leave.total_days') }})
                        </p>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <div class="section">
        <div class="section-title">{{ __('pdfs.gdpr_export.sections.invoices') }}</div>
        <table>
            <thead>
                <tr>
                    <th>{{ __('pdfs.invoice.invoice_date') }}</th>
                    <th>{{ __('pdfs.invoice.invoice_number') }}</th>
                    <th>{{ __('pdfs.invoice.total_amount') }}</th>
                    <th>{{ __('pdfs.invoice.amount_paid') }}</th>
                    <th>{{ __('pdfs.invoice.balance_due') }}</th>
                    <th>{{ __('pdfs.patient_history.status') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($patient->invoices as $invoice)
                    <tr>
                        <td>{{ $invoice->issue_date->locale(app()->getLocale())->format('d/m/Y') }}</td>
                        <td>{{ $invoice->invoice_number }}</td>
                        <td>{{ number_format($invoice->total, 2, ',', ' ') }} €</td>
                        <td>{{ number_format($invoice->paid_amount, 2, ',', ' ') }} €</td>
                        <td>{{ number_format($invoice->balance, 2, ',', ' ') }} €</td>
                        <td>
                            @if($invoice->isPaid())
                                <span class="badge badge-success">{{ __('pdfs.invoice.paid_stamp') }}</span>
                            @elseif($invoice->isOverdue())
                                <span class="badge badge-danger">{{ __('pdfs.invoice.overdue_stamp') }}</span>
                            @else
                                <span class="badge badge-warning">{{ __('ui.status.pending') }}</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="footer">
        <p>{{ __('pdfs.generated_on', ['date' => now()->locale(app()->getLocale())->format('d/m/Y H:i')]) }}</p>
        <p>{{ config('app.name') }} - {{ __('pdfs.footer.confidential_notice') }}</p>
        <p>{{ __('pdfs.patient_history.confidentiality') }}</p>
    </div>
</body>
</html>
