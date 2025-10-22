# Formulaire d'Admission Médical Digital

## Vue d'ensemble

Le système de **Formulaire d'Admission Médical Digital** permet au cabinet médical de collecter les informations des patients de manière digitale avant leur première consultation. Cette fonctionnalité remplace le traditionnel questionnaire papier.

---

## 📋 Cas d'usage

### 1. **Nouveau Patient au Cabinet** (Accès via QR Code)
Un patient se présente pour la première fois au cabinet. La secrétaire génère un QR code unique que le patient scanne avec son smartphone. Il remplit ensuite le formulaire depuis son téléphone pendant qu'il attend.

**Workflow:**
```
1. Secrétaire → Génère QR code dans l'admin
2. Patient → Scanne le QR code
3. Patient → Remplit le formulaire complet
4. Patient → Soumet le formulaire
5. Secrétaire → Reçoit notification + voit le formulaire dans sa liste
6. Secrétaire → Révise les données
7. Secrétaire → Approuve et crée le compte patient automatiquement
```

### 2. **Patient avec Compte en Ligne**
Un patient s'inscrit en ligne pour un rendez-vous. Avant son premier RDV physique, il doit obligatoirement remplir le formulaire médical depuis son espace patient.

**Workflow:**
```
1. Patient → Se connecte à son compte
2. Système → Détecte qu'il n'a pas rempli le formulaire (notification)
3. Patient → Va dans "Mon Formulaire Médical"
4. Patient → Remplit le formulaire (données pré-remplies depuis son profil)
5. Patient → Soumet
6. Secrétaire → Révise et approuve
```

### 3. **Validation Obligatoire Avant RDV**
Le système peut forcer les patients à remplir le formulaire avant leur premier rendez-vous.

---

## 🗂️ Structure des Données

### Informations Collectées

#### 1. **Informations Personnelles** (Obligatoires)
- Prénom, Nom
- Date de naissance
- Genre (optionnel)
- Email (optionnel pour QR code, obligatoire pour compte)
- Téléphone
- Adresse complète

#### 2. **Informations Médicales de Base**
- Groupe sanguin
- Allergies connues (médicaments, aliments, etc.)
- Médicaments actuels
- Maladies chroniques

#### 3. **Antécédents Médicaux** (Format JSON)
- **Antécédents médicaux** : liste de conditions + année
- **Antécédents chirurgicaux** : liste d'opérations + année
- **Antécédents familiaux** : relation + condition

#### 4. **Motif de la Consultation**
- Motif principal de consultation
- Symptômes actuels
- Date de début des symptômes

#### 5. **Style de Vie**
- Statut tabagique (jamais fumé / ancien fumeur / fumeur actuel)
- Consommation d'alcool (jamais / occasionnel / régulier / important)
- Profession

#### 6. **Contact d'Urgence**
- Nom du contact d'urgence
- Téléphone
- Relation

#### 7. **Assurance**
- Compagnie d'assurance (liste déroulante)
- Numéro de police d'assurance

#### 8. **Consentements RGPD**
- Consentement RGPD (obligatoire)
- Consentement de partage de données (optionnel)

---

## 🏗️ Architecture Technique

### Modèles

#### `MedicalIntakeForm` (model:284)
```php
- access_token (string, unique) : Token d'accès sécurisé pour QR code
- token_expires_at (datetime) : Date d'expiration du token (7 jours par défaut)
- is_completed (boolean) : Formulaire soumis par le patient
- status (enum) : pending | reviewed | approved | rejected
- patient_id (nullable) : Lien vers le patient créé
- user_id (nullable) : Lien vers le compte utilisateur
```

**Méthodes principales :**
- `isTokenValid()` : Vérifie si le token est encore valide
- `getPublicUrl()` : Génère l'URL publique pour le QR code
- `markAsCompleted()` : Marque le formulaire comme soumis
- `approve(User $reviewer, bool $createPatient)` : Approuve et crée optionnellement le compte
- `reject(User $reviewer, string $reason)` : Rejette avec motif
- `createPatientFromForm()` : Crée automatiquement le dossier patient + compte utilisateur

### Contrôleurs

#### 1. `IntakeFormController` (Public)
Gère l'accès public via QR code/token.

**Routes:**
```
GET  /intake-form/{token}          → Afficher le formulaire
POST /intake-form/{token}          → Soumettre le formulaire
GET  /intake-form/{token}/completed → Page de confirmation
```

#### 2. `PatientIntakeFormController` (Authentifié)
Gère le formulaire pour les patients connectés.

**Routes:**
```
GET  /patient/intake-form       → Afficher le formulaire
POST /patient/intake-form       → Soumettre le formulaire
GET  /patient/intake-form/status → Vérifier si formulaire complété
```

#### 3. `IntakeFormManagementController` (Admin/Secrétaire)
Gère la liste des formulaires reçus et leur traitement.

**Routes:**
```
GET    /admin/intake-forms               → Liste des formulaires
GET    /admin/intake-forms/create        → Générer un nouveau QR code
POST   /admin/intake-forms               → Créer un formulaire vierge
GET    /admin/intake-forms/{form}        → Détails du formulaire
GET    /admin/intake-forms/{form}/qr-code → Afficher le QR code
POST   /admin/intake-forms/{form}/approve → Approuver + créer patient
POST   /admin/intake-forms/{form}/reject  → Rejeter
DELETE /admin/intake-forms/{form}        → Supprimer
```

### Enums

#### `IntakeFormStatus`
```php
- Pending   : En attente de révision
- Reviewed  : Révisé (sans action)
- Approved  : Approuvé (compte créé)
- Rejected  : Rejeté
```

#### `SmokingStatus`
```php
- Never   : Jamais fumé
- Former  : Ancien fumeur
- Current : Fumeur actuel
```

#### `AlcoholConsumption`
```php
- Never       : Jamais
- Occasional  : Occasionnel
- Regular     : Régulier
- Heavy       : Important
```

### Validation

**FormRequest : `MedicalIntakeFormRequest`**
- Validation complète de tous les champs
- Messages d'erreur personnalisés en français
- Support des antécédents médicaux en format JSON
- Validation des consentements RGPD

---

## 🚀 Utilisation

### Pour la Secrétaire/Admin

#### 1. Générer un QR Code pour un Nouveau Patient

**Via l'interface admin :**
```
1. Aller dans : Admin → Formulaires d'Admission → Créer un Nouveau Formulaire
2. (Optionnel) Ajouter une note interne
3. Cliquer sur "Générer QR Code"
4. Le QR code s'affiche à l'écran
5. Le patient scanne avec son smartphone
```

**Le QR code :**
- Est valide 7 jours
- Contient un token unique et sécurisé (64 caractères aléatoires)
- Redirige vers : `https://votre-cabinet.com/intake-form/{token}`

#### 2. Consulter les Formulaires Reçus

**Dashboard secrétaire :**
```
Admin → Formulaires d'Admission → Liste

Filtres disponibles :
- En attente de révision (par défaut)
- Tous les statuts
- Complétés / Non complétés
```

**Statistiques affichées :**
- Nombre de formulaires en attente
- Formulaires reçus aujourd'hui
- Formulaires approuvés cette semaine

#### 3. Approuver un Formulaire et Créer le Compte Patient

**Workflow :**
```
1. Cliquer sur un formulaire dans la liste
2. Réviser toutes les informations
3. Décider : "Créer le compte patient automatiquement ?" (Oui/Non)
4. (Optionnel) Ajouter des notes internes
5. Cliquer sur "Approuver"
```

**Que se passe-t-il lors de l'approbation ?**
- Un compte utilisateur est créé avec l'email du formulaire
- Un mot de passe temporaire aléatoire est généré
- Le rôle "patient" est assigné automatiquement
- Un dossier patient est créé avec toutes les données du formulaire
- Le patient reçoit un email pour activer son compte (à implémenter)

#### 4. Rejeter un Formulaire

**Cas de rejet :**
- Informations incohérentes
- Données manquantes
- Patient déjà existant
- Doute sur l'identité

**Procédure :**
```
1. Ouvrir le formulaire
2. Cliquer sur "Rejeter"
3. Indiquer la raison du rejet (obligatoire)
4. Confirmer
```

### Pour le Patient (via QR Code)

```
1. Scanner le QR code avec le smartphone
2. Remplir le formulaire complet :
   - Informations personnelles
   - Antécédents médicaux
   - Symptômes actuels
   - Contact d'urgence
   - Assurance
3. Accepter les conditions RGPD (obligatoire)
4. Soumettre le formulaire
5. Page de confirmation : "Merci ! La secrétaire vous contactera"
```

**Remarques :**
- Le formulaire peut être sauvegardé en brouillon (à implémenter)
- Une fois soumis, le formulaire ne peut plus être modifié
- Le token expire après 7 jours

### Pour le Patient (avec Compte)

```
1. Se connecter à son compte patient
2. Notification : "Veuillez compléter votre formulaire médical"
3. Cliquer sur "Remplir le formulaire"
4. Les données du profil sont pré-remplies automatiquement
5. Compléter les informations médicales
6. Soumettre
7. Message : "Votre formulaire a été enregistré avec succès"
```

---

## 📊 Base de Données

### Table : `medical_intake_forms`

```sql
CREATE TABLE medical_intake_forms (
    id BIGINT PRIMARY KEY,

    -- Relations
    patient_id BIGINT NULL,
    user_id BIGINT NULL,
    appointment_id BIGINT NULL,

    -- Token d'accès
    access_token VARCHAR(64) UNIQUE,
    token_expires_at TIMESTAMP NULL,
    is_completed BOOLEAN DEFAULT FALSE,

    -- Informations personnelles
    first_name VARCHAR(255),
    last_name VARCHAR(255),
    date_of_birth DATE,
    gender ENUM('male', 'female', 'other') NULL,
    email VARCHAR(255) NULL,
    phone VARCHAR(20),
    address TEXT NULL,
    city VARCHAR(255) NULL,
    postal_code VARCHAR(10) NULL,
    country VARCHAR(255) DEFAULT 'Switzerland',

    -- Informations médicales
    blood_type VARCHAR(5) NULL,
    allergies TEXT NULL,
    current_medications TEXT NULL,
    chronic_conditions TEXT NULL,
    medical_history JSON NULL,
    surgical_history JSON NULL,
    family_history JSON NULL,

    -- Motif de consultation
    chief_complaint TEXT NULL,
    symptoms TEXT NULL,
    symptoms_start_date DATE NULL,

    -- Style de vie
    smoking_status ENUM('never', 'former', 'current') NULL,
    alcohol_consumption ENUM('never', 'occasional', 'regular', 'heavy') NULL,
    occupation VARCHAR(255) NULL,

    -- Contact d'urgence
    emergency_contact_name VARCHAR(255) NULL,
    emergency_contact_phone VARCHAR(20) NULL,
    emergency_contact_relationship VARCHAR(100) NULL,

    -- Assurance
    insurance_id BIGINT NULL,
    insurance_policy_number VARCHAR(100) NULL,

    -- Workflow
    status ENUM('pending', 'reviewed', 'approved', 'rejected') DEFAULT 'pending',
    reviewed_by BIGINT NULL,
    reviewed_at TIMESTAMP NULL,
    reviewer_notes TEXT NULL,

    -- Consentements RGPD
    gdpr_consent BOOLEAN DEFAULT FALSE,
    data_sharing_consent BOOLEAN DEFAULT FALSE,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,

    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    deleted_at TIMESTAMP NULL,

    INDEX idx_access_token (access_token),
    INDEX idx_status (status),
    INDEX idx_is_completed_status (is_completed, status),
    INDEX idx_created_at (created_at)
);
```

---

## 🎨 Interface Utilisateur (à Développer)

### Pages Vue.js à Créer

#### 1. **Public: Formulaire d'Admission**
**Chemin:** `resources/js/pages/IntakeForm/Fill.vue`

**Composants suggérés :**
- Formulaire multi-étapes (wizard)
- Étape 1 : Informations personnelles
- Étape 2 : Antécédents médicaux
- Étape 3 : Motif de consultation
- Étape 4 : Contact d'urgence & Assurance
- Étape 5 : Révision et consentements
- Barre de progression
- Auto-sauvegarde (localStorage)

#### 2. **Public: Page de Confirmation**
**Chemin:** `resources/js/pages/IntakeForm/Completed.vue`

**Contenu :**
- Message de succès
- Numéro de référence du formulaire
- Prochaines étapes
- Coordonnées du cabinet

#### 3. **Patient: Mon Formulaire Médical**
**Chemin:** `resources/js/pages/Patient/IntakeForm/Fill.vue`

**Particularités :**
- Données pré-remplies depuis le profil
- Indication des champs modifiables
- Notification si formulaire déjà complété

#### 4. **Admin: Liste des Formulaires**
**Chemin:** `resources/js/pages/Admin/IntakeForms/Index.vue`

**Fonctionnalités :**
- Tableau avec filtres et pagination
- Badge de statut (pending/reviewed/approved/rejected)
- Recherche par nom/email
- Tri par date
- Actions rapides : Voir / Approuver / Rejeter
- Statistiques en haut de page

#### 5. **Admin: Détails du Formulaire**
**Chemin:** `resources/js/pages/Admin/IntakeForms/Show.vue`

**Sections :**
- Informations du formulaire (date, statut, token)
- Informations personnelles (carte)
- Antécédents médicaux (timeline ou accordion)
- Motif de consultation
- Contact d'urgence & Assurance
- Historique de révision
- Actions : Approuver / Rejeter / Imprimer PDF

#### 6. **Admin: Générer QR Code**
**Chemin:** `resources/js/pages/Admin/IntakeForms/Create.vue`

**Fonctionnalités :**
- Bouton "Générer un Nouveau QR Code"
- Affichage du QR code (bibliothèque : `qrcode.vue`)
- Lien direct copiable
- Option d'imprimer
- Note interne (optionnel)

#### 7. **Admin: Affichage du QR Code**
**Chemin:** `resources/js/pages/Admin/IntakeForms/QrCode.vue`

**Fonctionnalités :**
- QR code grand format (imprimable)
- URL publique en texte
- Bouton "Copier le lien"
- Bouton "Imprimer"
- Date d'expiration affichée

---

## 📚 Bibliothèques Frontend Recommandées

```bash
npm install qrcode.vue --save
npm install vue3-date-time-picker --save
npm install @vuelidate/core @vuelidate/validators --save
```

**Composants shadcn/vue à utiliser :**
- `Button` : Boutons d'action
- `Card` : Cartes d'information
- `Input` / `Textarea` : Champs de formulaire
- `Select` : Liste déroulante (assurances, genre, etc.)
- `RadioGroup` : Choix multiples (tabagisme, alcool)
- `Checkbox` : Consentements RGPD
- `Badge` : Statuts des formulaires
- `Dialog` : Modales d'approbation/rejet
- `Table` : Liste des formulaires (admin)
- `Tabs` : Sections du formulaire
- `Accordion` : Antécédents médicaux

---

## 🔐 Sécurité

### Token de Sécurité
- Token de 64 caractères aléatoires (cryptographiquement sécurisé)
- Expiration automatique après 7 jours
- Unique et non réutilisable
- Stockage de l'IP et User-Agent lors de la soumission

### Validation des Données
- Validation côté serveur obligatoire (FormRequest)
- Sanitisation des inputs
- Protection CSRF activée
- Rate limiting sur les routes publiques (à implémenter)

### RGPD
- Consentement RGPD explicite et obligatoire
- Consentement de partage de données optionnel
- Traçabilité : IP + User-Agent + Date
- Soft delete des formulaires (conservés 2 ans minimum pour conformité)

---

## 🧪 Tests à Créer

```bash
# Tests Pest PHP recommandés

tests/Feature/IntakeForms/PublicIntakeFormTest.php
→ test('can display intake form with valid token')
→ test('cannot display intake form with expired token')
→ test('can submit intake form with valid data')
→ test('cannot submit intake form without gdpr consent')

tests/Feature/IntakeForms/PatientIntakeFormTest.php
→ test('authenticated patient can access their intake form')
→ test('patient form is pre-filled with profile data')
→ test('patient can submit intake form')

tests/Feature/IntakeForms/AdminIntakeFormTest.php
→ test('admin can generate new intake form')
→ test('admin can view list of pending forms')
→ test('admin can approve form and create patient account')
→ test('admin can reject form with reason')

tests/Unit/Models/MedicalIntakeFormTest.php
→ test('token is generated automatically on creation')
→ test('token expires after 7 days by default')
→ test('can approve form and create patient')
→ test('can reject form with reason')
```

---

## 📖 Prochaines Étapes

### Phase 1 : MVP (Current)
- ✅ Migration de base de données
- ✅ Modèles et relations
- ✅ Contrôleurs et routes
- ✅ Validation des données
- ⏳ Interfaces Vue.js (à faire)
- ⏳ Génération de QR code (à faire)

### Phase 2 : Améliorations
- Notifications email lors de la réception d'un formulaire
- Email de bienvenue au patient après approbation
- Auto-sauvegarde en brouillon (localStorage)
- Formulaire en plusieurs langues (FR/DE/EN)
- Impression PDF du formulaire complété
- Signature électronique du patient

### Phase 3 : Intégration
- Lier automatiquement au rendez-vous si existant
- Validation obligatoire avant le premier RDV
- Badge "Formulaire non complété" dans le dashboard patient
- Rappel automatique par SMS/Email
- Export Excel des formulaires
- Statistiques de complétion

---

## 🛠️ Commandes Artisan Utiles

```bash
# Créer un nouveau formulaire depuis la console
php artisan tinker
>>> $form = MedicalIntakeForm::create();
>>> $form->getPublicUrl();

# Nettoyer les formulaires expirés (à créer)
php artisan intake-forms:clean-expired

# Générer des formulaires de test
php artisan db:seed --class=MedicalIntakeFormSeeder
```

---

## 📞 Support

Pour toute question ou problème concernant cette fonctionnalité :
- Documentation technique : Ce fichier
- Issues GitHub : [Lien à ajouter]
- Contact développeur : [À remplir]

---

**Version:** 1.0.0
**Dernière mise à jour:** 2025-10-22
**Statut:** Backend complet, Frontend à développer
