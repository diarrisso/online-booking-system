<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rechnung - {{ $invoice->invoice_number }}</title>
    <style>
        @page {
            margin: 2cm;
            size: A4;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10pt;
            line-height: 1.4;
            color: #333;
        }

        .header {
            display: table;
            width: 100%;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .header-left {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }

        .header-right {
            display: table-cell;
            width: 50%;
            text-align: right;
            vertical-align: top;
        }

        .clinic-info h1 {
            color: #2563eb;
            font-size: 20pt;
            margin: 0 0 10px 0;
        }

        .clinic-info p {
            margin: 3px 0;
            color: #666;
            font-size: 9pt;
        }

        .invoice-info {
            text-align: right;
        }

        .invoice-number {
            font-size: 18pt;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 10px;
        }

        .invoice-status {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 9pt;
            font-weight: bold;
        }

        .status-paid { background: #10b981; color: white; }
        .status-pending { background: #f59e0b; color: white; }
        .status-partial { background: #3b82f6; color: white; }
        .status-overdue { background: #ef4444; color: white; }

        .billing-info {
            display: table;
            width: 100%;
            margin: 30px 0;
        }

        .info-box {
            display: table-cell;
            width: 48%;
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            vertical-align: top;
        }

        .info-box:first-child {
            border-left: 4px solid #10b981;
        }

        .info-box:last-child {
            border-left: 4px solid #2563eb;
        }

        .info-box h3 {
            color: #2563eb;
            margin-top: 0;
            font-size: 12pt;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 8px;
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
        }

        thead {
            background: #2563eb;
            color: white;
        }

        th {
            padding: 12px;
            text-align: left;
            font-weight: bold;
            font-size: 11pt;
        }

        td {
            padding: 10px 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .text-right { text-align: right; }
        .text-center { text-align: center; }

        .totals-section {
            margin-top: 30px;
            display: table;
            width: 100%;
        }

        .totals-spacer {
            display: table-cell;
            width: 60%;
        }

        .totals-table {
            display: table-cell;
            width: 40%;
        }

        .totals-table table {
            width: 100%;
            margin: 0;
        }

        .totals-table td {
            padding: 8px 12px;
        }

        .total-row {
            background: #f1f5f9;
            font-size: 11pt;
            font-weight: bold;
        }

        .grand-total {
            background: #2563eb;
            color: white;
            font-size: 14pt;
        }

        .insurance-section {
            background: #eff6ff;
            border: 2px solid #3b82f6;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }

        .insurance-section h3 {
            color: #1e40af;
            margin-top: 0;
            font-size: 12pt;
        }

        .payment-info {
            background: #f0fdf4;
            border-left: 4px solid #10b981;
            padding: 15px;
            margin: 20px 0;
        }

        .payment-info h3 {
            color: #166534;
            margin-top: 0;
            font-size: 12pt;
        }

        .payment-item {
            background: white;
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
            border: 1px solid #d1fae5;
        }

        .payment-method {
            display: inline-block;
            background: #10b981;
            color: white;
            padding: 2px 10px;
            border-radius: 12px;
            font-size: 8pt;
            margin-left: 10px;
        }

        .footer {
            margin-top: 50px;
            border-top: 2px solid #e2e8f0;
            padding-top: 20px;
        }

        .payment-terms {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px;
            margin: 20px 0;
        }

        .payment-terms h3 {
            margin-top: 0;
            color: #92400e;
            font-size: 12pt;
        }

        .bank-details {
            background: #f1f5f9;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #2563eb;
        }

        .bank-details h4 {
            color: #2563eb;
            margin-top: 0;
            font-size: 11pt;
        }

        .notes {
            font-size: 9pt;
            color: #64748b;
            margin-top: 20px;
        }

        .legal {
            font-size: 8pt;
            color: #94a3b8;
            text-align: center;
            margin-top: 30px;
        }

        .paid-stamp {
            text-align: center;
            padding: 20px;
            background: #d1fae5;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 3px solid #10b981;
        }

        .paid-stamp h2 {
            color: #166534;
            margin: 0;
            font-size: 20pt;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <div class="clinic-info">
                <h1>{{ config('app.name', 'Medizinisches Zentrum') }}</h1>
                <p>{{ config('app.address', 'Praxisadresse') }}</p>
                <p>{{ config('app.postal_code', 'PLZ') }}, {{ config('app.city', 'Stadt') }}</p>
                <p>Telefon: {{ config('app.phone', '+49 XXX') }}</p>
                <p>E-Mail: {{ config('app.email', 'praxis@beispiel.de') }}</p>
                <p>Steuernummer: {{ config('app.tax_id', 'DE 123 456 789') }}</p>
            </div>
        </div>
        <div class="header-right">
            <div class="invoice-info">
                <div class="invoice-number">{{ $invoice->invoice_number }}</div>
                <div>
                    <span class="invoice-status status-{{ $invoice->payment_status }}">
                        {{ strtoupper($invoice->payment_status === 'paid' ? 'BEZAHLT' : ($invoice->payment_status === 'pending' ? 'OFFEN' : ($invoice->payment_status === 'overdue' ? 'ÜBERFÄLLIG' : 'TEILWEISE'))) }}
                    </span>
                </div>
                <p style="margin-top: 15px; font-size: 9pt;">
                    <strong>Rechnungsdatum:</strong> {{ $invoice->issue_date->format('d.m.Y') }}<br>
                    <strong>Fälligkeitsdatum:</strong> {{ $invoice->due_date->format('d.m.Y') }}
                </p>
            </div>
        </div>
    </div>

    <div class="billing-info">
        <div class="info-box">
            <h3>Rechnungsempfänger</h3>
            <div style="font-size: 11pt; font-weight: bold; margin-bottom: 10px;">
                {{ $invoice->patient->user->first_name }} {{ $invoice->patient->user->last_name }}
            </div>
            <div class="info-row">
                {{ $invoice->patient->user->address ?? 'Adresse nicht angegeben' }}
            </div>
            @if($invoice->patient->city)
                <div class="info-row">
                    {{ $invoice->patient->postal_code }} {{ $invoice->patient->city }}
                </div>
            @endif
            <div class="info-row" style="margin-top: 10px;">
                <span class="info-label">Telefon:</span> {{ $invoice->patient->user->phone ?? 'N/A' }}
            </div>
            <div class="info-row">
                <span class="info-label">E-Mail:</span> {{ $invoice->patient->user->email }}
            </div>
            @if($invoice->patient->social_security_number)
                <div class="info-row">
                    <span class="info-label">Versichertennr.:</span> {{ $invoice->patient->social_security_number }}
                </div>
            @endif
        </div>

        <div style="display: table-cell; width: 4%;"></div>

        <div class="info-box">
            <h3>Leistungserbringer</h3>
            <div style="font-size: 11pt; font-weight: bold; margin-bottom: 10px;">
                Dr. med. {{ $invoice->doctor->user->first_name }} {{ $invoice->doctor->user->last_name }}
            </div>
            <div class="info-row">
                {{ $invoice->doctor->specialization }}
            </div>
            <div class="info-row">
                <span class="info-label">Arztnummer:</span> {{ $invoice->doctor->license_number }}
            </div>
            @if($invoice->appointment)
                <div class="info-row" style="margin-top: 15px;">
                    <span class="info-label">Behandlungsdatum:</span> {{ $invoice->appointment->appointment_date->format('d.m.Y H:i') }} Uhr
                </div>
                <div class="info-row">
                    <span class="info-label">Leistungsart:</span> {{ ucfirst($invoice->appointment->appointment_type) }}
                </div>
            @endif
        </div>
    </div>

    @if($invoice->insurance)
        <div class="insurance-section">
            <h3>Versicherungsinformationen</h3>
            <div style="display: table; width: 100%;">
                <div style="display: table-cell; width: 50%;">
                    <strong>Versicherung:</strong> {{ $invoice->insurance->insurance_company }}<br>
                    <strong>Versicherungsnummer:</strong> {{ $invoice->insurance->policy_number }}
                </div>
                <div style="display: table-cell; width: 50%; text-align: right;">
                    <strong>Erstattungsbetrag:</strong> {{ number_format($invoice->insurance_coverage, 2, ',', ' ') }} €<br>
                    @if($invoice->sent_to_insurance)
                        <span style="color: #10b981;">✓ Eingereicht am {{ $invoice->insurance_sent_at->format('d.m.Y') }}</span>
                    @else
                        <span style="color: #f59e0b;">⏳ Ausstehend</span>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Leistungsbeschreibung</th>
                <th class="text-center">GOÄ-Ziffer</th>
                <th class="text-right">Betrag</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <strong>Medizinische Leistung: {{ $invoice->appointment ? ucfirst($invoice->appointment->appointment_type) : 'Behandlung' }}</strong>
                    @if($invoice->appointment)
                        <br>
                        <small style="color: #64748b;">
                            Behandlungsdatum: {{ $invoice->appointment->appointment_date->format('d.m.Y') }} um {{ $invoice->appointment->appointment_date->format('H:i') }} Uhr
                        </small>
                    @endif
                </td>
                <td class="text-center">
                    <span style="background: #e0e7ff; color: #3730a3; padding: 3px 10px; border-radius: 10px; font-size: 8pt;">
                        {{ strtoupper($invoice->appointment?->appointment_type ?? 'STD') }}
                    </span>
                </td>
                <td class="text-right"><strong>{{ number_format($invoice->subtotal, 2, ',', ' ') }} €</strong></td>
            </tr>
        </tbody>
    </table>

    <div class="totals-section">
        <div class="totals-spacer"></div>
        <div class="totals-table">
            <table>
                <tr>
                    <td><strong>Zwischensumme</strong></td>
                    <td class="text-right">{{ number_format($invoice->subtotal, 2, ',', ' ') }} €</td>
                </tr>
                @if($invoice->discount > 0)
                    <tr>
                        <td><strong>Rabatt</strong></td>
                        <td class="text-right" style="color: #10b981;">-{{ number_format($invoice->discount, 2, ',', ' ') }} €</td>
                    </tr>
                @endif
                <tr>
                    <td><strong>MwSt. ({{ $invoice->tax_rate }}%)</strong></td>
                    <td class="text-right">{{ number_format($invoice->tax_amount, 2, ',', ' ') }} €</td>
                </tr>
                <tr class="total-row">
                    <td><strong>Gesamtbetrag</strong></td>
                    <td class="text-right"><strong>{{ number_format($invoice->total, 2, ',', ' ') }} €</strong></td>
                </tr>
                @if($invoice->insurance_coverage > 0)
                    <tr>
                        <td><strong>Versicherungsleistung</strong></td>
                        <td class="text-right" style="color: #3b82f6;">-{{ number_format($invoice->insurance_coverage, 2, ',', ' ') }} €</td>
                    </tr>
                    <tr class="total-row" style="background: #dbeafe;">
                        <td><strong>Eigenanteil Patient</strong></td>
                        <td class="text-right"><strong>{{ number_format($invoice->patient_responsibility, 2, ',', ' ') }} €</strong></td>
                    </tr>
                @endif
                @if($invoice->paid_amount > 0)
                    <tr>
                        <td><strong>Bereits gezahlt</strong></td>
                        <td class="text-right" style="color: #10b981;">-{{ number_format($invoice->paid_amount, 2, ',', ' ') }} €</td>
                    </tr>
                @endif
                <tr class="grand-total">
                    <td><strong>OFFENER BETRAG</strong></td>
                    <td class="text-right"><strong>{{ number_format($invoice->balance, 2, ',', ' ') }} €</strong></td>
                </tr>
            </table>
        </div>
    </div>

    @if($invoice->payments->count() > 0)
        <div class="payment-info">
            <h3>💳 Zahlungshistorie</h3>
            <div class="payment-history">
                @foreach($invoice->payments as $payment)
                    <div class="payment-item">
                        <strong>{{ number_format($payment->amount, 2, ',', ' ') }} €</strong>
                        <span class="payment-method">{{ strtoupper($payment->payment_method === 'cash' ? 'BAR' : ($payment->payment_method === 'card' ? 'KARTE' : 'ÜBERWEISUNG')) }}</span>
                        <span style="float: right; color: #64748b;">
                            {{ $payment->payment_date->format('d.m.Y H:i') }} Uhr
                        </span>
                        @if($payment->notes)
                            <br><small style="color: #64748b;">{{ $payment->notes }}</small>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if($invoice->balance > 0)
        <div class="payment-terms">
            <h3>💰 Zahlungsinformationen</h3>
            <p><strong>Bitte begleichen Sie den Rechnungsbetrag bis zum {{ $invoice->due_date->format('d.m.Y') }}</strong></p>
            <p>Zahlungsarten:</p>
            <ul style="margin: 10px 0;">
                <li>Banküberweisung (bevorzugt)</li>
                <li>EC-Karte / Kreditkarte</li>
                <li>Barzahlung</li>
            </ul>
            @if($invoice->due_date < now())
                <p style="color: #dc2626; font-weight: bold; margin-top: 15px;">
                    ⚠️ ZAHLUNGSVERZUG seit {{ $invoice->due_date->format('d.m.Y') }}
                </p>
            @endif
        </div>

        <div class="bank-details">
            <h4>Bankverbindung</h4>
            <div style="font-family: monospace; background: white; padding: 10px; border-radius: 5px; font-size: 9pt;">
                <div><strong>Kontoinhaber:</strong> {{ config('app.name') }}</div>
                <div><strong>IBAN:</strong> DE89 3704 0044 0532 0130 00</div>
                <div><strong>BIC/SWIFT:</strong> COBADEFFXXX</div>
                <div><strong>Bank:</strong> Commerzbank AG</div>
            </div>
            <p style="font-size: 9pt; color: #64748b; margin-top: 10px;">
                <strong>Verwendungszweck:</strong> {{ $invoice->invoice_number }}
            </p>
        </div>
    @endif

    @if($invoice->notes)
        <div class="notes">
            <h4>Anmerkungen</h4>
            <p>{{ $invoice->notes }}</p>
        </div>
    @endif

    <div class="footer">
        @if($invoice->isPaid())
            <div class="paid-stamp">
                <h2>✓ BEZAHLT</h2>
                <p style="color: #166534; margin: 5px 0; font-size: 11pt;">
                    Zahlung erhalten am {{ $invoice->paid_date->format('d.m.Y') }}
                </p>
            </div>
        @endif

        <div class="legal">
            <p><strong>Erstellt am:</strong> {{ now()->format('d.m.Y') }} um {{ now()->format('H:i') }} Uhr</p>
            <p style="margin-top: 10px;">Bei Zahlungsverzug werden Verzugszinsen in Höhe von 5% über dem Basiszinssatz berechnet.</p>
            <p>Alle Preise verstehen sich in Euro (€). Zahlbar ohne Abzug innerhalb von {{ $invoice->due_date->diffInDays($invoice->issue_date) }} Tagen.</p>
            <p style="margin-top: 15px; font-style: italic;">
                Gemäß § 14 UStG (Umsatzsteuergesetz) und GOÄ (Gebührenordnung für Ärzte)
            </p>
        </div>
    </div>
</body>
</html>
