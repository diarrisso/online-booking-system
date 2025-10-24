<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('pdfs.gdpr_export.title') }} - {{ $patient->user->name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10pt; line-height: 1.4; color: #333; }
        .header { background: #2563eb; color: white; padding: 20px; margin-bottom: 20px; }
        .header h1 { font-size: 18pt; margin-bottom: 5px; }
        .header p { font-size: 9pt; opacity: 0.9; }
        .section { margin-bottom: 25px; page-break-inside: avoid; }
        .section-title { background: #f3f4f6; padding: 8px 12px; font-weight: bold; font-size: 12pt; color: #1f2937; margin-bottom: 10px; border-left: 4px solid #2563eb; }
        .info-grid { display: table; width: 100%; margin-bottom: 15px; }
        .info-row { display: table-row; }
        .info-label { display: table-cell; width: 35%; font-weight: bold; padding: 5px; color: #4b5563; }
        .info-value { display: table-cell; width: 65%; padding: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table th { background: #e5e7eb; color: #1f2937; padding: 8px; text-align: left; font-size: 9pt; border-bottom: 2px solid #9ca3af; }
        table td { padding: 6px 8px; border-bottom: 1px solid #e5e7eb; font-size: 9pt; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; background: #f9fafb; padding: 10px 20px; font-size: 8pt; color: #6b7280; border-top: 1px solid #d1d5db; }
        .page-number:after { content: counter(page); }
        .gdpr-notice { background: #fef3c7; border: 1px solid #fbbf24; padding: 12px; margin: 20px 0; font-size: 9pt; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ __('pdfs.gdpr_export.title') }}</h1>
        <p>{{ __('pdfs.gdpr_export.subtitle') }}</p>
        <p>{{ __('pdfs.gdpr_export.export_date') }}: {{ $data['export_metadata']['export_date'] }} {{ __('pdfs.generated_on', ['date' => $data['export_metadata']['export_requested_by']]) }}</p>
    </div>

    <div class="gdpr-notice">
        <strong>{{ __('pdfs.gdpr_export.introduction') }}</strong>
        {{ __('pdfs.gdpr_export.your_rights') }}
    </div>

    <!-- Personal Information -->
    <div class="section">
        <div class="section-title">{{ __('pdfs.gdpr_export.sections.personal_details') }}</div>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">{{ __('pdfs.patient_history.patient_name') }} :</div>
                <div class="info-value">{{ $data['personal_information']['name'] }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">{{ __('pdfs.footer.email') }} :</div>
                <div class="info-value">{{ $data['personal_information']['email'] }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">{{ __('pdfs.footer.phone') }} :</div>
                <div class="info-value">{{ $data['personal_information']['phone'] ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">{{ __('pdfs.patient_history.patient_dob') }} :</div>
                <div class="info-value">{{ $data['personal_information']['date_of_birth'] ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">{{ __('pdfs.patient_history.patient_gender') }} :</div>
                <div class="info-value">{{ $data['personal_information']['gender'] ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">{{ __('pdfs.footer.address') }} :</div>
                <div class="info-value">{{ $data['personal_information']['address'] ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">{{ __('pdfs.certificate.patient_address') }} :</div>
                <div class="info-value">{{ $data['personal_information']['city'] ?? 'N/A' }} {{ $data['personal_information']['postal_code'] ?? '' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">{{ __('pdfs.patient_history.patient_blood_type') }} :</div>
                <div class="info-value">{{ $data['personal_information']['blood_type'] ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">{{ __('pdfs.gdpr_export.sections.account_information') }} :</div>
                <div class="info-value">{{ $data['personal_information']['created_at'] }}</div>
            </div>
        </div>
    </div>

    <!-- Appointments -->
    @if(count($data['appointments']) > 0)
    <div class="section">
        <div class="section-title">{{ __('pdfs.gdpr_export.sections.appointments') }} ({{ count($data['appointments']) }})</div>
        <table>
            <thead>
                <tr>
                    <th>{{ __('pdfs.appointment.confirmation.date') }}</th>
                    <th>{{ __('pdfs.appointment.confirmation.time') }}</th>
                    <th>{{ __('pdfs.certificate.doctor_name') }}</th>
                    <th>{{ __('pdfs.appointment.confirmation.type') }}</th>
                    <th>{{ __('pdfs.patient_history.status') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['appointments'] as $apt)
                <tr>
                    <td>{{ $apt['date'] }}</td>
                    <td>{{ $apt['time'] ?? 'N/A' }}</td>
                    <td>{{ $apt['doctor'] ?? 'N/A' }}</td>
                    <td>{{ $apt['type'] ?? 'N/A' }}</td>
                    <td>{{ $apt['status'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Medical Records -->
    @if(count($data['medical_records']) > 0)
    <div class="section">
        <div class="section-title">{{ __('pdfs.gdpr_export.sections.medical_records') }} ({{ count($data['medical_records']) }})</div>
        <table>
            <thead>
                <tr>
                    <th>{{ __('pdfs.appointment.confirmation.date') }}</th>
                    <th>{{ __('pdfs.certificate.doctor_name') }}</th>
                    <th>{{ __('pdfs.patient_history.diagnosis') }}</th>
                    <th>{{ __('pdfs.certificate.treatment') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['medical_records'] as $record)
                <tr>
                    <td>{{ $record['date'] }}</td>
                    <td>{{ $record['doctor'] ?? 'N/A' }}</td>
                    <td>{{ $record['diagnosis'] ?? 'N/A' }}</td>
                    <td>{{ $record['treatment'] ?? 'N/A' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Prescriptions -->
    @if(count($data['prescriptions']) > 0)
    <div class="section">
        <div class="section-title">{{ __('pdfs.gdpr_export.sections.prescriptions') }} ({{ count($data['prescriptions']) }})</div>
        <table>
            <thead>
                <tr>
                    <th>{{ __('pdfs.appointment.confirmation.date') }}</th>
                    <th>{{ __('pdfs.certificate.doctor_name') }}</th>
                    <th>{{ __('pdfs.prescription.duration') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['prescriptions'] as $presc)
                <tr>
                    <td>{{ $presc['date'] }}</td>
                    <td>{{ $presc['doctor'] ?? 'N/A' }}</td>
                    <td>{{ $presc['duration_days'] ?? 'N/A' }} {{ __('pdfs.certificate.sick_leave.total_days') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Invoices -->
    @if(count($data['invoices']) > 0)
    <div class="section">
        <div class="section-title">{{ __('pdfs.gdpr_export.sections.invoices') }} ({{ count($data['invoices']) }})</div>
        <table>
            <thead>
                <tr>
                    <th>{{ __('pdfs.invoice.invoice_number') }}</th>
                    <th>{{ __('pdfs.appointment.confirmation.date') }}</th>
                    <th>{{ __('pdfs.invoice.total_amount') }}</th>
                    <th>{{ __('pdfs.invoice.amount_paid') }}</th>
                    <th>{{ __('pdfs.invoice.balance_due') }}</th>
                    <th>{{ __('pdfs.patient_history.status') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['invoices'] as $invoice)
                <tr>
                    <td>{{ $invoice['number'] }}</td>
                    <td>{{ $invoice['date'] }}</td>
                    <td>{{ number_format($invoice['total'], 2) }} €</td>
                    <td>{{ number_format($invoice['paid_amount'], 2) }} €</td>
                    <td>{{ number_format($invoice['balance'], 2) }} €</td>
                    <td>{{ $invoice['status'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Documents -->
    @if(count($data['documents']) > 0)
    <div class="section">
        <div class="section-title">{{ __('pdfs.gdpr_export.sections.documents') }} ({{ count($data['documents']) }})</div>
        <table>
            <thead>
                <tr>
                    <th>{{ __('pdfs.certificate.title') }}</th>
                    <th>{{ __('pdfs.appointment.confirmation.type') }}</th>
                    <th>{{ __('pdfs.appointment.confirmation.date') }}</th>
                    <th>{{ __('pdfs.invoice.quantity') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['documents'] as $doc)
                <tr>
                    <td>{{ $doc['title'] }}</td>
                    <td>{{ $doc['category'] }}</td>
                    <td>{{ $doc['upload_date'] }}</td>
                    <td>{{ round($doc['file_size'] / 1024, 2) }} KB</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Consents -->
    @if(count($data['consents']) > 0)
    <div class="section">
        <div class="section-title">{{ __('pdfs.gdpr_export.sections.consents') }}</div>
        <table>
            <thead>
                <tr>
                    <th>{{ __('pdfs.appointment.confirmation.type') }}</th>
                    <th>{{ __('pdfs.patient_history.status') }}</th>
                    <th>{{ __('pdfs.appointment.confirmation.date') }}</th>
                    <th>{{ __('pdfs.prescription.expiry_date') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['consents'] as $consent)
                <tr>
                    <td>{{ $consent['type'] }}</td>
                    <td>{{ $consent['granted'] ? __('ui.status.approved') : __('ui.status.rejected') }}</td>
                    <td>{{ $consent['granted_at'] }}</td>
                    <td>{{ $consent['expires_at'] ?? __('ui.status.none') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <div class="footer">
        <p><strong>{{ __('pdfs.footer.confidential_notice') }}</strong> {{ __('pdfs.patient_history.confidentiality') }}</p>
        <p>{{ __('pdfs.gdpr_export.subtitle') }} - {{ __('pdfs.page') }} <span class="page-number"></span></p>
    </div>
</body>
</html>
