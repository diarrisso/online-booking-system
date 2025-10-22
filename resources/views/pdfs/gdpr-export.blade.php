<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export RGPD - {{ $patient->user->name }}</title>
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
        <h1>Export Données Personnelles RGPD</h1>
        <p>Article 20 - Droit à la portabilité des données</p>
        <p>Généré le {{ $data['export_metadata']['export_date'] }} par {{ $data['export_metadata']['export_requested_by'] }}</p>
    </div>

    <div class="gdpr-notice">
        <strong>Information RGPD :</strong> Ce document contient l'intégralité de vos données personnelles enregistrées dans notre système. 
        Conformément au RGPD, vous avez le droit de recevoir, rectifier, limiter ou supprimer ces données à tout moment.
    </div>

    <!-- Informations Personnelles -->
    <div class="section">
        <div class="section-title">Informations Personnelles</div>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Nom complet :</div>
                <div class="info-value">{{ $data['personal_information']['name'] }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Email :</div>
                <div class="info-value">{{ $data['personal_information']['email'] }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Téléphone :</div>
                <div class="info-value">{{ $data['personal_information']['phone'] ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Date de naissance :</div>
                <div class="info-value">{{ $data['personal_information']['date_of_birth'] ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Genre :</div>
                <div class="info-value">{{ $data['personal_information']['gender'] ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Adresse :</div>
                <div class="info-value">{{ $data['personal_information']['address'] ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Ville :</div>
                <div class="info-value">{{ $data['personal_information']['city'] ?? 'N/A' }} {{ $data['personal_information']['postal_code'] ?? '' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Groupe sanguin :</div>
                <div class="info-value">{{ $data['personal_information']['blood_type'] ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Compte créé le :</div>
                <div class="info-value">{{ $data['personal_information']['created_at'] }}</div>
            </div>
        </div>
    </div>

    <!-- Rendez-vous -->
    @if(count($data['appointments']) > 0)
    <div class="section">
        <div class="section-title">Rendez-vous ({{ count($data['appointments']) }})</div>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Médecin</th>
                    <th>Type</th>
                    <th>Statut</th>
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

    <!-- Dossiers Médicaux -->
    @if(count($data['medical_records']) > 0)
    <div class="section">
        <div class="section-title">Dossiers Médicaux ({{ count($data['medical_records']) }})</div>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Médecin</th>
                    <th>Diagnostic</th>
                    <th>Traitement</th>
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

    <!-- Ordonnances -->
    @if(count($data['prescriptions']) > 0)
    <div class="section">
        <div class="section-title">Ordonnances ({{ count($data['prescriptions']) }})</div>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Médecin</th>
                    <th>Durée</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['prescriptions'] as $presc)
                <tr>
                    <td>{{ $presc['date'] }}</td>
                    <td>{{ $presc['doctor'] ?? 'N/A' }}</td>
                    <td>{{ $presc['duration_days'] ?? 'N/A' }} jours</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Factures -->
    @if(count($data['invoices']) > 0)
    <div class="section">
        <div class="section-title">Factures ({{ count($data['invoices']) }})</div>
        <table>
            <thead>
                <tr>
                    <th>Numéro</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Payé</th>
                    <th>Solde</th>
                    <th>Statut</th>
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
        <div class="section-title">Documents ({{ count($data['documents']) }})</div>
        <table>
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Catégorie</th>
                    <th>Date</th>
                    <th>Taille</th>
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

    <!-- Consentements -->
    @if(count($data['consents']) > 0)
    <div class="section">
        <div class="section-title">Consentements RGPD</div>
        <table>
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Statut</th>
                    <th>Date</th>
                    <th>Expiration</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['consents'] as $consent)
                <tr>
                    <td>{{ $consent['type'] }}</td>
                    <td>{{ $consent['granted'] ? 'Accordé' : 'Refusé' }}</td>
                    <td>{{ $consent['granted_at'] }}</td>
                    <td>{{ $consent['expires_at'] ?? 'Aucune' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <div class="footer">
        <p><strong>Confidentialité :</strong> Ce document contient des informations médicales confidentielles protégées par le secret médical.</p>
        <p>Document généré conformément au RGPD (Règlement Général sur la Protection des Données) - Page <span class="page-number"></span></p>
    </div>
</body>
</html>
