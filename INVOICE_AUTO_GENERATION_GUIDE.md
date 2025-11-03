# 📋 Guide - Facturation Automatique avec TVA

## Vue d'ensemble

Le système permet de **générer automatiquement des factures** basées sur les types de rendez-vous avec calcul automatique de la TVA.

## 🎯 Fonctionnement

### 1. Configuration des Prix (Admin Settings)

**Accès:** Admin → Pricing → `/admin/pricing`

#### Étapes:

1. **Créer un service de tarification**
   - Cliquer sur "Créer un service"
   - Renseigner:
     - **Code service**: Ex: `CONS-GEN-01`
     - **Nom du service**: Ex: `Consultation générale`
     - **Catégorie**: `consultation`
     - **Prix de base (HT)**: Ex: `50.00 EUR`
     - **Taux TVA**: Ex: `19%` (automatique pour l'Allemagne)
     - **Durée**: `30 minutes`
   - **Prix TTC calculé automatiquement**: `59.50 EUR`

2. **Associer le service à un type de rendez-vous**
   - Aller dans "Types de rendez-vous"
   - Éditer un type existant ou en créer un
   - Dans l'onglet "Tarification":
     - Sélectionner le(s) service(s) associé(s)
     - Définir la quantité si besoin
     - Marquer comme "tarif par défaut"

3. **Tarifs personnalisés par médecin (optionnel)**
   - Aller dans "Pricing → Tarifs médecins"
   - Créer un override pour un médecin spécifique
   - Exemple: Dr. Schmidt facture `60 EUR` au lieu de `50 EUR`

### 2. Génération Automatique de Facture

Deux méthodes disponibles:

#### Méthode A: Génération manuelle

```php
use App\Services\InvoiceAutoGenerationService;

$service = new InvoiceAutoGenerationService();
$invoice = $service->generateFromAppointment($appointment);
```

#### Méthode B: Génération automatique à la fin du RDV

Le système génère la facture automatiquement quand:
- Le rendez-vous passe au statut `completed`
- Le type de rendez-vous a un tarif associé

```php
// Dans AppointmentController ou Observer
$appointment->update(['status' => 'completed']);

$invoiceService = new InvoiceAutoGenerationService();
$invoice = $invoiceService->getOrCreateInvoice($appointment);
```

### 3. Contenu de la Facture Générée

La facture inclut automatiquement:

✅ **Numéro de facture unique**: `INV-202511-0001`
✅ **Informations patient**: Nom, adresse, assurance
✅ **Informations médecin**: Nom, spécialisation
✅ **Services détaillés**:
   - Nom du service
   - Quantité
   - Prix unitaire HT
   - Taux TVA
   - Total TTC

✅ **Calculs automatiques**:
   - Sous-total HT
   - Montant TVA
   - Total TTC
   - Part assurance (si applicable)
   - Part patient

✅ **Dates**: Émission, échéance (30 jours par défaut)

## 📊 Exemple Complet

### Configuration

**Type de rendez-vous**: Consultation générale
**Services associés**:
1. Consultation de base - 50.00 EUR HT (TVA 19%)
2. Examen complémentaire - 25.00 EUR HT (TVA 19%)

### Facture générée

```
FACTURE N° INV-202511-0042

Date d'émission: 03/11/2025
Date d'échéance: 03/12/2025

PATIENT: Jean Dupont
MÉDECIN: Dr. Maria Schmidt

SERVICES:
┌────────────────────────────────────────────────────────────────┐
│ Description                  │ Qté │ Prix HT │ TVA  │ Total TTC │
├────────────────────────────────────────────────────────────────┤
│ Consultation de base         │  1  │ 50.00 € │ 19% │  59.50 € │
│ Examen complémentaire        │  1  │ 25.00 € │ 19% │  29.75 € │
├────────────────────────────────────────────────────────────────┤
│ SOUS-TOTAL HT                                      75.00 €     │
│ TVA (19%)                                          14.25 €     │
│ TOTAL TTC                                          89.25 €     │
│                                                                 │
│ Part assurance (80%)                               71.40 €     │
│ Part patient (20%)                                 17.85 €     │
└────────────────────────────────────────────────────────────────┘

À PAYER: 17.85 EUR
```

## 🔧 Fonctionnalités Avancées

### 1. Packages de Services

Créer des forfaits avec remise:

```
Package "Bilan de santé complet"
- Consultation générale
- Prise de sang
- Électrocardiogramme
Prix normal: 150 EUR
Prix package: 120 EUR (économie de 20%)
```

### 2. Remises et Codes Promo

- Remise en pourcentage
- Remise montant fixe
- Conditions d'application (montant minimum, dates validité)

### 3. Historique des Prix

Tous les changements de prix sont tracés:
- Ancien prix
- Nouveau prix
- Utilisateur ayant modifié
- Raison du changement
- Date de modification

## 📱 Utilisation dans l'Interface Admin

### Page Pricing (`/admin/pricing`)

**Sections disponibles:**
1. **Services** - Liste tous les services tarifés
2. **Packages** - Forfaits de services groupés
3. **Remises** - Codes promo actifs
4. **Tarifs médecins** - Overrides par médecin
5. **Historique** - Changements de tarifs

### Statistiques affichées:
- Total services actifs
- Total packages disponibles
- Remises en cours
- Nombre de tarifs personnalisés médecins

## 🔒 Permissions Requises

- `view-pricing` - Voir les tarifs
- `manage-pricing` - Créer/modifier les tarifs
- `manage-invoices` - Générer des factures

## ⚙️ Configuration

### Variables d'environnement

```env
# Devise par défaut
DEFAULT_CURRENCY=EUR

# Taux TVA par défaut (Allemagne)
DEFAULT_VAT_RATE=19

# Délai de paiement par défaut (jours)
DEFAULT_PAYMENT_TERMS=30
```

### Application Settings

Dans `application_settings`:
- `default_vat_rate` - Taux TVA par défaut
- `invoice_prefix` - Préfixe des numéros de facture
- `invoice_terms` - Conditions générales de paiement

## 🎨 Workflow Complet

```
1. Admin configure les tarifs
   ↓
2. Admin associe tarifs aux types de RDV
   ↓
3. Patient prend rendez-vous (type: Consultation)
   ↓
4. Médecin termine la consultation
   ↓
5. FACTURE GÉNÉRÉE AUTOMATIQUEMENT
   ↓
6. Patient reçoit la facture par email
   ↓
7. Assurance peut être facturée automatiquement
```

## 🧪 Tests

```bash
# Tester la génération de facture
php artisan tinker

# Créer un appointment
$appointment = Appointment::with('appointmentType.servicePricings')->first();

# Générer facture
$service = app(InvoiceAutoGenerationService::class);
$invoice = $service->generateFromAppointment($appointment);

# Vérifier
$invoice->toArray();
```

## 📞 Support

Pour toute question sur la configuration des tarifs:
1. Consulter la documentation dans `/admin/pricing`
2. Voir les exemples dans ce guide
3. Contacter l'équipe technique

---

**Dernière mise à jour**: 03 Novembre 2025
**Version**: 1.0.0
