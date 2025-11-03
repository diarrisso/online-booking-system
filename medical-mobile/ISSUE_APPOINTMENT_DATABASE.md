# 🐛 Bug Database - Appointment Creation Mobile

## 📅 Date: 25 Octobre 2025, 23:00

## ❌ Problème Identifié

### Erreur SQL lors de création d'un rendez-vous depuis l'app mobile

**Endpoint:** `POST /api/mobile/v1/appointments`

**Erreur:**
```
SQLSTATE[42S22]: Column not found: 1054 Unknown column 'appointment_reference_number' in 'field list'
```

**SQL généré:**
```sql
INSERT INTO `appointments` (
  `patient_id`,
  `doctor_id`,
  `appointment_date`,
  `appointment_time`,
  `reason`,
  `is_first_visit`,
  `status`,
  `appointment_reference_number`,  -- ❌ Cette colonne n'existe pas
  `reference`,
  `updated_at`,
  `created_at`
) VALUES (...)
```

## 🔍 Diagnostic

### Fichier concerné
`app/Http/Controllers/Api/Mobile/AppointmentController.php:159`

Le contrôleur mobile essaie d'insérer une colonne `appointment_reference_number` qui n'existe pas dans la table `appointments`.

### Table actuelle
```bash
# Vérifier structure de la table
php artisan tinker
>>> Schema::getColumnListing('appointments')
```

**Colonnes existantes probables:**
- `id`
- `patient_id`
- `doctor_id`
- `appointment_date`
- `appointment_time`
- `reason`
- `is_first_visit`
- `status`
- `reference` ✅ (existe)
- `created_at`
- `updated_at`

**Colonne manquante:**
- `appointment_reference_number` ❌

## 💡 Solutions Possibles

### Option 1: Supprimer `appointment_reference_number` du contrôleur (Recommandé)

La colonne `reference` existe déjà et remplit probablement le même rôle.

**Fichier:** `app/Http/Controllers/Api/Mobile/AppointmentController.php`

```php
// AVANT ❌
$appointment = Appointment::create([
    'patient_id' => $request->patient_id,
    'doctor_id' => $request->doctor_id,
    'appointment_date' => $request->appointment_date,
    'appointment_time' => $request->appointment_time,
    'reason' => $request->reason,
    'is_first_visit' => $request->is_first_visit ?? false,
    'status' => 'pending',
    'appointment_reference_number' => 'RDV-' . strtoupper(Str::random(10)), // ❌ Supprimer
    'reference' => 'TERMIN-' . rand(1000, 9999) . '-' . strtoupper(Str::random(4)),
]);

// APRÈS ✅
$appointment = Appointment::create([
    'patient_id' => $request->patient_id,
    'doctor_id' => $request->doctor_id,
    'appointment_date' => $request->appointment_date,
    'appointment_time' => $request->appointment_time,
    'reason' => $request->reason,
    'is_first_visit' => $request->is_first_visit ?? false,
    'status' => 'pending',
    'reference' => 'RDV-' . strtoupper(Str::random(10)), // ✅ Utiliser reference
]);
```

### Option 2: Ajouter la colonne à la base de données

Créer une migration pour ajouter la colonne manquante.

**Commande:**
```bash
php artisan make:migration add_appointment_reference_number_to_appointments_table
```

**Migration:**
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->string('appointment_reference_number')->nullable()->after('reference');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn('appointment_reference_number');
        });
    }
};
```

**Puis:**
```bash
php artisan migrate
```

### Option 3: Vérifier le Model Appointment

Le model `Appointment` a peut-être `appointment_reference_number` dans `$fillable` par erreur.

**Fichier:** `app/Models/Appointment.php`

```php
protected $fillable = [
    'patient_id',
    'doctor_id',
    'appointment_date',
    'appointment_time',
    'reason',
    'is_first_visit',
    'status',
    'reference',
    // 'appointment_reference_number', // ❌ Supprimer si présent
];
```

## 🎯 Recommandation

**Utiliser Option 1** - Supprimer `appointment_reference_number` du contrôleur mobile et utiliser uniquement `reference`.

**Raisons:**
1. La colonne `reference` existe déjà
2. Pas besoin de migration
3. Cohérence avec le reste du code (web utilise probablement `reference`)

## 🔧 Fichiers à Modifier

1. `app/Http/Controllers/Api/Mobile/AppointmentController.php` (ligne 159)
2. Éventuellement `app/Models/Appointment.php` (si `appointment_reference_number` est dans `$fillable`)

## 📝 Steps de Fix

1. Ouvrir `app/Http/Controllers/Api/Mobile/AppointmentController.php`
2. Trouver la méthode `store()` (ligne ~159)
3. Supprimer la ligne `'appointment_reference_number' => ...`
4. Vérifier que `'reference'` génère un code unique
5. Tester la création d'un rendez-vous depuis l'app mobile
6. Vérifier que le rendez-vous apparaît dans la base

## ✅ Test Plan

Après le fix:

```bash
# 1. Depuis l'app mobile
- Se connecter avec admin@cabinet.com
- Aller dans "Rendez-vous" → "Nouveau"
- Sélectionner un docteur
- Choisir une date/heure
- Saisir une raison
- Appuyer sur "Créer"
- ✅ Le rendez-vous devrait être créé sans erreur

# 2. Vérifier en base
php artisan tinker
>>> Appointment::latest()->first()
>>> # Vérifier que 'reference' est présent et unique
```

## 📊 Impact

**Sévérité:** 🔴 Critique - Bloque création de rendez-vous mobile

**Utilisateurs affectés:** Tous les utilisateurs de l'app mobile

**Fonctionnalité bloquée:** Création de rendez-vous

**Workaround:** Utiliser l'interface web pour créer des rendez-vous

---

**Status:** 🔴 Non résolu
**Priorité:** P0 - Urgent
**Créé le:** 25 Octobre 2025, 23:00
**Assigné à:** À déterminer
