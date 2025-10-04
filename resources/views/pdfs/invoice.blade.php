<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture - {{ $invoice->invoice_number }}</title>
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
            display: flex;
            justify-content: space-between;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .clinic-info h1 {
            color: #2563eb;
            font-size: 24pt;
            margin: 0 0 10px 0;
        }

        .clinic-info p {
            margin: 3px 0;
            color: #666;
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

        .status-paid {
            background: #10b981;
            color: white;
        }

        .status-pending {
            background: #f59e0b;
            color: white;
        }

        .status-partial {
            background: #3b82f6;
            color: white;
        }

        .status-overdue {
            background: #ef4444;
            color: white;
        }

        .billing-info {
            display: flex;
            justify-content: space-between;
            margin: 30px 0;
        }

        .info-box {
            width: 48%;
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
        }

        .info-box h3 {
            color: #2563eb;
            margin-top: 0;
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
            width: 120px;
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
        }

        td {
            padding: 10px 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .totals-section {
            margin-top: 30px;
            display: flex;
            justify-content: flex-end;
        }

        .totals-table {
            width: 400px;
            margin: 0;
        }

        .totals-table td {
            padding: 8px 12px;
        }

        .total-row {
            background: #f1f5f9;
            font-size: 12pt;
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
        }

        .payment-history {
            margin: 10px 0;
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

        .bank-details {
            background: #f1f5f9;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }

        .bank-details h4 {
            color: #2563eb;
            margin-top: 0;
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
    </style>
</head>
<body>
    <div class="header">
        <div class="clinic-info">
            <h1>Cabinet Médical</h1>
            <p>Adresse du cabinet</p>
            <p>Code Postal, Ville</p>
            <p>Tél: 01 23 45 67 89</p>
            <p>Email: contact@cabinet.fr</p>
            <p>SIRET: 123 456 789 00011</p>
        </div>
        <div class="invoice-info">
            <div class="invoice-number">{{ $invoice->invoice_number }}</div>
            <div>
                <span class="invoice-status status-{{ $invoice->payment_status }}">
                    {{ strtoupper($invoice->payment_status) }}
                </span>
            </div>
            <p style="margin-top: 15px;">
                <strong>Date d'émission:</strong> {{ $invoice->issue_date->format('d/m/Y') }}<br>
                <strong>Date d'échéance:</strong> {{ $invoice->due_date->format('d/m/Y') }}
            </p>
        </div>
    </div>

    <div class="billing-info">
        <div class="info-box">
            <h3>Facturé à</h3>
            <div style="font-size: 12pt; font-weight: bold; margin-bottom: 10px;">
                {{ $invoice->patient->user->first_name }} {{ $invoice->patient->user->last_name }}
            </div>
            <div class="info-row">
                {{ $invoice->patient->address ?? 'Adresse non renseignée' }}
            </div>
            @if($invoice->patient->city)
                <div class="info-row">
                    {{ $invoice->patient->postal_code }} {{ $invoice->patient->city }}
                </div>
            @endif
            <div class="info-row">
                <span class="info-label">Téléphone:</span> {{ $invoice->patient->user->phone ?? 'N/A' }}
            </div>
            <div class="info-row">
                <span class="info-label">Email:</span> {{ $invoice->patient->user->email }}
            </div>
            @if($invoice->patient->social_security_number)
                <div class="info-row">
                    <span class="info-label">N° Sécu:</span> {{ $invoice->patient->social_security_number }}
                </div>
            @endif
        </div>

        <div class="info-box">
            <h3>Praticien</h3>
            <div style="font-size: 12pt; font-weight: bold; margin-bottom: 10px;">
                Dr. {{ $invoice->doctor->user->first_name }} {{ $invoice->doctor->user->last_name }}
            </div>
            <div class="info-row">
                {{ $invoice->doctor->specialization }}
            </div>
            <div class="info-row">
                <span class="info-label">N° RPPS:</span> {{ $invoice->doctor->license_number }}
            </div>
            @if($invoice->appointment)
                <div class="info-row" style="margin-top: 15px;">
                    <span class="info-label">Rendez-vous:</span> {{ $invoice->appointment->appointment_date->format('d/m/Y H:i') }}
                </div>
                <div class="info-row">
                    <span class="info-label">Type:</span> {{ ucfirst($invoice->appointment->appointment_type) }}
                </div>
            @endif
        </div>
    </div>

    @if($invoice->insurance)
        <div class="insurance-section">
            <h3>📋 Informations Assurance</h3>
            <div style="display: flex; justify-content: space-between;">
                <div>
                    <strong>Assurance:</strong> {{ $invoice->insurance->insurance_company }}<br>
                    <strong>N° Police:</strong> {{ $invoice->insurance->policy_number }}
                </div>
                <div style="text-align: right;">
                    <strong>Prise en charge:</strong> {{ number_format($invoice->insurance_coverage, 2, ',', ' ') }} €<br>
                    @if($invoice->sent_to_insurance)
                        <span style="color: #10b981;">✓ Transmis le {{ $invoice->insurance_sent_at->format('d/m/Y') }}</span>
                    @else
                        <span style="color: #f59e0b;">⏳ En attente de transmission</span>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th class="text-center">Type</th>
                <th class="text-right">Montant</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <strong>Consultation {{ $invoice->appointment ? ucfirst($invoice->appointment->appointment_type) : '' }}</strong>
                    @if($invoice->appointment)
                        <br>
                        <small style="color: #64748b;">
                            {{ $invoice->appointment->appointment_date->format('d/m/Y à H:i') }}
                        </small>
                    @endif
                </td>
                <td class="text-center">
                    <span style="background: #e0e7ff; color: #3730a3; padding: 3px 10px; border-radius: 10px; font-size: 8pt;">
                        {{ strtoupper($invoice->appointment?->appointment_type ?? 'Consultation') }}
                    </span>
                </td>
                <td class="text-right">{{ number_format($invoice->subtotal, 2, ',', ' ') }} €</td>
            </tr>
        </tbody>
    </table>

    <div class="totals-section">
        <table class="totals-table">
            <tr>
                <td><strong>Sous-total</strong></td>
                <td class="text-right">{{ number_format($invoice->subtotal, 2, ',', ' ') }} €</td>
            </tr>
            @if($invoice->discount > 0)
                <tr>
                    <td><strong>Remise</strong></td>
                    <td class="text-right" style="color: #10b981;">-{{ number_format($invoice->discount, 2, ',', ' ') }} €</td>
                </tr>
            @endif
            <tr>
                <td><strong>TVA ({{ $invoice->tax_rate }}%)</strong></td>
                <td class="text-right">{{ number_format($invoice->tax_amount, 2, ',', ' ') }} €</td>
            </tr>
            <tr class="total-row">
                <td><strong>Total TTC</strong></td>
                <td class="text-right">{{ number_format($invoice->total, 2, ',', ' ') }} €</td>
            </tr>
            @if($invoice->insurance_coverage > 0)
                <tr>
                    <td><strong>Prise en charge assurance</strong></td>
                    <td class="text-right" style="color: #3b82f6;">-{{ number_format($invoice->insurance_coverage, 2, ',', ' ') }} €</td>
                </tr>
                <tr class="total-row" style="background: #dbeafe;">
                    <td><strong>Part patient</strong></td>
                    <td class="text-right">{{ number_format($invoice->patient_responsibility, 2, ',', ' ') }} €</td>
                </tr>
            @endif
            @if($invoice->paid_amount > 0)
                <tr>
                    <td><strong>Déjà réglé</strong></td>
                    <td class="text-right" style="color: #10b981;">-{{ number_format($invoice->paid_amount, 2, ',', ' ') }} €</td>
                </tr>
            @endif
            <tr class="grand-total">
                <td><strong>RESTE À PAYER</strong></td>
                <td class="text-right"><strong>{{ number_format($invoice->balance, 2, ',', ' ') }} €</strong></td>
            </tr>
        </table>
    </div>

    @if($invoice->payments->count() > 0)
        <div class="payment-info">
            <h3>💳 Historique des Paiements</h3>
            <div class="payment-history">
                @foreach($invoice->payments as $payment)
                    <div class="payment-item">
                        <strong>{{ number_format($payment->amount, 2, ',', ' ') }} €</strong>
                        <span class="payment-method">{{ strtoupper($payment->payment_method) }}</span>
                        <span style="float: right; color: #64748b;">
                            {{ $payment->payment_date->format('d/m/Y H:i') }}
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
            <h3 style="margin-top: 0; color: #92400e;">💰 Modalités de Paiement</h3>
            <p>Paiement à réception par:</p>
            <ul>
                <li>Espèces</li>
                <li>Carte bancaire</li>
                <li>Chèque à l'ordre de "Cabinet Médical"</li>
                <li>Virement bancaire (voir coordonnées ci-dessous)</li>
            </ul>
            @if($invoice->due_date < now())
                <p style="color: #dc2626; font-weight: bold;">
                    ⚠️ Cette facture est en retard de paiement depuis le {{ $invoice->due_date->format('d/m/Y') }}
                </p>
            @else
                <p>Date limite de paiement: <strong>{{ $invoice->due_date->format('d/m/Y') }}</strong></p>
            @endif
        </div>

        <div class="bank-details">
            <h4>Coordonnées Bancaires</h4>
            <div style="font-family: monospace; background: white; padding: 10px; border-radius: 5px;">
                <div><strong>Titulaire:</strong> Cabinet Médical</div>
                <div><strong>IBAN:</strong> FR76 XXXX XXXX XXXX XXXX XXXX XXX</div>
                <div><strong>BIC:</strong> XXXXXXXX</div>
            </div>
            <p style="font-size: 9pt; color: #64748b; margin-top: 10px;">
                Merci d'indiquer le numéro de facture {{ $invoice->invoice_number }} comme référence
            </p>
        </div>
    @endif

    @if($invoice->notes)
        <div class="notes">
            <h4>Notes</h4>
            <p>{{ $invoice->notes }}</p>
        </div>
    @endif

    <div class="footer">
        @if($invoice->isPaid())
            <div style="text-align: center; padding: 20px; background: #d1fae5; border-radius: 8px; margin-bottom: 20px;">
                <h2 style="color: #166534; margin: 0;">✓ FACTURE RÉGLÉE</h2>
                <p style="color: #166534; margin: 5px 0;">Paiement reçu le {{ $invoice->paid_date->format('d/m/Y') }}</p>
            </div>
        @endif

        <div class="legal">
            <p>Document généré le {{ now()->format('d/m/Y à H:i') }}</p>
            <p>En cas de retard de paiement, des pénalités de 3 fois le taux d'intérêt légal seront appliquées.</p>
            <p>Une indemnité forfaitaire de 40€ pour frais de recouvrement sera également due.</p>
            <p style="margin-top: 15px;">TVA non applicable - Art. 293 B du CGI</p>
        </div>
    </div>
</body>
</html>
