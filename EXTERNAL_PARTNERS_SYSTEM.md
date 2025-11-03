# 🏥 Système de Partenaires Externes - Guide Complet

## Vue d'ensemble

Le système de partenaires externes permet aux laboratoires, centres d'imagerie et autres partenaires médicaux de **téléverser des résultats de tests directement** dans le système du cabinet médical, tout en respectant la **conformité RGPD stricte**.

## 🔐 Sécurité et Conformité RGPD

### Principes de base

1. **Données chiffrées de bout en bout** - Tous les fichiers patients sont chiffrés
2. **Anonymisation** - Les partenaires externes ne voient QUE les identifiants patients (ID ou numéro d'assurance)
3. **Aucune information personnelle visible** - Noms, adresses, téléphones masqués
4. **Audit trail** - Tous les accès API sont journalisés
5. **Tokens d'authentification** - API tokens avec expiration et liste blanche IP

### Données visibles pour les partenaires

✅ **VISIBLE:**
- ID Patient: `PAT-000123`
- Numéro d'assurance: `Assurance N° 12345678`

❌ **NON VISIBLE:**
- Nom complet du patient
- Adresse
- Téléphone
- Email
- Historique médical

## 🎯 Fonctionnalités

### 1. Authentification des Partenaires

**Deux méthodes d'authentification:**

#### A. API Token (pour intégrations automatisées)
```bash
curl -H "Authorization: Bearer {api_token}" \
     -F "patient_id=123" \
     -F "document=@results.pdf" \
     https://cabinet.com/api/external/laboratory/results
```

#### B. Interface Web (pour uploads manuels)
- URL: `/partners/login`
- Connexion via email/password
- Interface simple pour téléverser des résultats

### 2. Upload de Résultats

**Formats acceptés:**
- PDF (recommandé)
- JPG/JPEG
- PNG
- Taille max: 10 MB

**Types de documents:**
- `laboratory_result` - Résultats de laboratoire
- `imaging_result` - Résultats d'imagerie
- `pathology_report` - Rapports de pathologie
- `other` - Autres documents

### 3. Notifications Automatiques

Quand un document est téléversé, **notifications automatiques** envoyées à:
- ✉️ **Patient** - Email + notification dans l'espace patient
- 👨‍⚕️ **Médecin traitant** - Email + notification interne
- 👨‍💼 **Administrateurs** - Notification système

**Contenu de la notification:**
```
Nouveaux résultats disponibles

De nouveaux résultats ont été téléversés par Laboratoire XYZ.

Titre: Analyse sanguine complète
Type: Résultat de laboratoire
Date: 03/11/2025 à 14:30

Ces résultats sont disponibles dans votre espace patient.
Toutes les données sont chiffrées (conformité RGPD).
```

## 📋 Architecture Technique

### Middleware d'Authentification

**Fichier:** `app/Http/Middleware/AuthenticateExternalPartner.php`

**Fonctionnement:**
1. Vérifie le Bearer token dans les headers
2. Valide le token dans la base de données
3. Vérifie l'expiration et le statut actif
4. Vérifie la liste blanche IP (si configurée)
5. Vérifie les scopes/permissions
6. Journalise l'accès dans `partner_api_logs`

**Utilisation:**
```php
Route::middleware(['partner.auth:laboratory'])->group(function () {
    Route::post('/results', [LaboratoryController::class, 'submitResults']);
});
```

### Routes

#### API Routes (`routes/external.php`)
```
POST   /api/external/laboratory/results        - Soumettre résultats labo
GET    /api/external/laboratory/orders/pending - Voir commandes en attente
PATCH  /api/external/laboratory/orders/{id}    - Mettre à jour statut commande
GET    /api/external/laboratory/patients/{id}  - Info patient (anonymisée)
GET    /api/external/health                    - Health check
GET    /api/external/partner/info              - Info du partenaire
```

#### Web Routes (`routes/external_web.php`)
```
GET    /partners/login                         - Page de connexion
POST   /partners/login                         - Authentification
GET    /partners/dashboard                     - Tableau de bord
GET    /partners/upload                        - Formulaire d'upload
POST   /partners/upload                        - Soumettre résultats
POST   /partners/logout                        - Déconnexion
```

### Modèles et Relations

**ExternalPartner** → a plusieurs → **PartnerApiToken** → a plusieurs → **PartnerApiLog**

**PatientDocument:**
```php
// Nouveaux champs pour partenaires externes
'uploaded_by_partner_id' => foreignId vers external_partners
'uploaded_by_partner_name' => string (nom du partenaire)
'document_type' => enum (laboratory_result, imaging_result, etc.)
'status' => string (active, archived, deleted)
'metadata' => json (informations supplémentaires)
```

### Service de Chiffrement

**Fichier:** `app/Services/PatientDataEncryptionService.php`

**Méthodes disponibles:**
```php
$encryptionService = new PatientDataEncryptionService();

// Anonymiser info patient (pour partenaires)
$anonymized = $encryptionService->getAnonymizedPatientInfo($patient);
// Result: ['id' => 123, 'identifier' => 'PAT-000123', 'display_name' => 'Patient ID: PAT-000123']

// Chiffrer un champ
$encrypted = $encryptionService->encryptField($patient->first_name);

// Déchiffrer un champ
$decrypted = $encryptionService->decryptField($encrypted);

// Masquer un nom (affichage limité)
$masked = $encryptionService->getMaskedName('Jean Dupont');
// Result: "J. D***"

// Log d'accès aux données (audit RGPD)
$encryptionService->logDataAccess($patientId, 'external_partner_123', 'Results upload');
```

### Notifications

**Fichier:** `app/Notifications/ExternalResultsUploaded.php`

**Canaux:** Email + Database

**Envoi automatique:**
```php
// Dans PartnerPortalController après upload
$patient->user->notify(new ExternalResultsUploaded($document, $partner->name, $partner->type));
```

## 🚀 Configuration d'un Nouveau Partenaire

### Étape 1: Créer le Partenaire (Admin)

```php
$partner = ExternalPartner::create([
    'name' => 'Laboratoire BioMed',
    'type' => 'laboratory',
    'contact_person' => 'Dr. Marie Martin',
    'contact_email' => 'contact@biomed.fr',
    'contact_phone' => '+33123456789',
    'address' => '123 Rue de la Santé, Paris',
    'status' => 'active',
    'password' => Hash::make('SecurePassword123'),
    'api_enabled' => true,
]);
```

### Étape 2: Générer un Token API

```php
$token = PartnerApiToken::createForPartner(
    $partner,
    'Production API Token',
    ['laboratory', 'upload_results'],  // Scopes
    '192.168.1.100',                    // IP whitelist (optionnel)
    now()->addYear()                    // Expiration
);

// Afficher le token (une seule fois!)
echo "Token: " . $token->token;
```

### Étape 3: Configuration Partenaire

**Envoyer au partenaire:**
- URL de l'API: `https://cabinet.com/api/external/laboratory/`
- API Token (sécurisé, à ne pas partager)
- Documentation API
- URL interface web: `https://cabinet.com/partners/login`
- Email + mot de passe pour connexion web

### Étape 4: Test de Connexion

```bash
# Test API health check
curl -H "Authorization: Bearer {token}" \
     https://cabinet.com/api/external/health

# Response:
{
  "status": "ok",
  "timestamp": "2025-11-03T21:30:00Z"
}
```

## 📊 Tableau de Bord Partenaire

**URL:** `/partners/dashboard`

**Statistiques affichées:**
- Total des envois
- Envois aujourd'hui
- Commandes en attente

**Envois récents:**
- Liste des 10 derniers documents téléversés
- Patient ID (anonymisé)
- Type de document
- Date de téléversement
- Statut de livraison

## 📝 Workflow Complet

```
1. Partenaire externe reçoit échantillon patient
   ↓
2. Analyses effectuées, résultats prêts
   ↓
3. OPTION A: Upload via API automatisée
   OU
   OPTION B: Connexion interface web + upload manuel
   ↓
4. Système vérifie authentification + permissions
   ↓
5. Document chiffré et stocké en base
   ↓
6. Notifications envoyées automatiquement:
   - Patient (email)
   - Médecin traitant (email)
   - Administrateurs (notification)
   ↓
7. Document accessible dans:
   - Espace patient (/patient/documents)
   - Espace médecin (dossier patient)
   - Interface admin (gestion documents)
```

## 🔧 Administration

### Gestion des Partenaires

**TODO:** Page admin à créer `/admin/partners`

**Fonctionnalités:**
- Liste de tous les partenaires
- Créer/modifier/désactiver partenaires
- Gérer les tokens API
- Voir les logs d'accès
- Statistiques par partenaire

### Gestion des Tokens API

**Actions disponibles:**
- Créer nouveau token
- Révoquer token
- Étendre expiration
- Modifier scopes
- Mettre à jour IP whitelist

```php
// Révoquer un token
$token->revoke();

// Étendre expiration
$token->extend(now()->addMonths(6));

// Vérifier si token expire bientôt
if ($token->expiresSoon()) {
    // Envoyer notification au partenaire
}
```

### Logs d'Accès

**Table:** `partner_api_logs`

**Informations enregistrées:**
- Endpoint appelé
- Méthode HTTP
- Payload de la requête
- Statut de la réponse
- Adresse IP
- User agent
- Messages d'erreur
- Timestamp

**Utilisation:**
```php
$logs = PartnerApiLog::where('external_partner_id', $partnerId)
    ->whereDate('executed_at', today())
    ->orderByDesc('executed_at')
    ->get();
```

## 🧪 Tests

### Test de l'API

```bash
# Upload de résultats
curl -X POST \
  -H "Authorization: Bearer {token}" \
  -F "patient_identifier=PAT-000123" \
  -F "test_type=blood_analysis" \
  -F "results_file=@results.pdf" \
  -F "test_date=2025-11-03" \
  -F "notes=Analyse sanguine complète" \
  https://cabinet.com/api/external/laboratory/results
```

### Test de l'Interface Web

1. Aller sur `/partners/login`
2. Se connecter avec email/password du partenaire
3. Cliquer sur "Téléverser des résultats"
4. Sélectionner patient (par ID uniquement)
5. Remplir formulaire
6. Choisir fichier PDF
7. Soumettre

**Vérifications:**
- ✓ Aucun nom de patient visible
- ✓ Notification email reçue par patient
- ✓ Document visible dans `/patient/documents`
- ✓ Médecin notifié

## 📜 Conformité Légale

### RGPD - Articles Respectés

- **Art. 5** - Minimisation des données (seuls IDs visibles)
- **Art. 25** - Protection des données dès la conception (chiffrement)
- **Art. 30** - Registre des activités de traitement (audit logs)
- **Art. 32** - Sécurité du traitement (tokens, IP whitelist)
- **Art. 33** - Notification des violations (logs détaillés)

### Droit d'Accès Patients

Les patients peuvent:
- Voir tous leurs documents
- Télécharger leurs résultats
- Savoir qui a uploadé chaque document
- Demander suppression (GDPR Right to be forgotten)

## 🎨 Interface Utilisateur

### Pages Vue.js

**Login** (`resources/js/pages/External/Login.vue`)
- Formulaire simple email/password
- Message de sécurité RGPD
- Design responsive

**Dashboard** (`resources/js/pages/External/Dashboard.vue`)
- Statistiques en cartes
- Liste des envois récents
- Bouton d'action rapide
- Notice RGPD en bas de page

**Upload** (`resources/js/pages/External/UploadResults.vue`)
- Sélection patient (recherche par ID)
- Type de document (dropdown)
- Upload fichier (drag & drop)
- Formulaire de métadonnées
- Validations en temps réel

## 🔄 Maintenance

### Tâches Cron Recommandées

```php
// Dans app/Console/Kernel.php
protected function schedule(Schedule $schedule)
{
    // Nettoyer tokens expirés
    $schedule->call(function () {
        PartnerApiToken::expired()->delete();
    })->daily();

    // Alerter partenaires avec tokens expirant bientôt
    $schedule->call(function () {
        PartnerApiToken::where('expires_at', '<=', now()->addDays(7))
            ->each(function ($token) {
                // Send notification to partner
            });
    })->daily();

    // Archiver anciens logs (> 90 jours)
    $schedule->call(function () {
        PartnerApiLog::where('executed_at', '<=', now()->subDays(90))->delete();
    })->weekly();
}
```

## 📞 Support

### Pour les Partenaires Externes

**Contact:** admin@cabinet.com

**Questions fréquentes:**
- Comment obtenir un token API?
- Mon token a expiré, que faire?
- Comment voir mes statistiques d'uploads?
- Formats de fichiers acceptés?

### Pour l'Équipe Technique

**Documentation complète:**
- Code: `/app/Http/Controllers/External/`
- Routes: `/routes/external.php` et `/routes/external_web.php`
- Vues: `/resources/js/pages/External/`
- Notifications: `/app/Notifications/ExternalResultsUploaded.php`

---

**Dernière mise à jour:** 03 Novembre 2025
**Version:** 1.0.0
**Statut:** Production Ready (Interface admin en cours)
