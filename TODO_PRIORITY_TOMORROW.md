# 🎯 TODO PRIORITAIRES - À FAIRE DEMAIN

**Date:** 04 Novembre 2025
**Focus:** Gestion Personnel + Paramètres Application + Sécurité

---

## 🔴 PRIORITÉ 1: PARAMÈTRES APPLICATION (2-3h)

### A. Compléter ApplicationSettingsController

**Fichier:** `app/Http/Controllers/Admin/ApplicationSettingsController.php`

**À implémenter:**
- [ ] `index()` - Afficher paramètres actuels
- [ ] `update()` - Mise à jour avec validation stricte
- [ ] `toggleFacilityType()` - Passer Cabinet ↔ Clinique (avec confirmation)
- [ ] Validation: Empêcher désactivation module si données existent

**Validation Rules:**
```php
// Ne pas désactiver hospitalizations si des hospitalisations actives existent
if (!$request->enable_hospitalizations) {
    $activeHospitalizations = Hospitalization::where('status', 'active')->count();
    if ($activeHospitalizations > 0) {
        throw ValidationException::withMessages([
            'enable_hospitalizations' => 'Cannot disable: ' . $activeHospitalizations . ' active hospitalizations'
        ]);
    }
}
```

### B. Vue Settings Application

**Fichier:** `resources/js/pages/Admin/Settings/Application.vue`

**À créer/compléter:**
- [ ] Section "Type d'établissement"
  - [ ] Radio buttons: Cabinet / Clinique
  - [ ] Description de chaque type
  - [ ] **Modale de confirmation** avant changement

- [ ] Section "Modules disponibles"
  - [ ] Toggle "Hospitalisations"
  - [ ] Toggle "Salles d'opération"
  - [ ] Toggle "Salles d'accouchement"
  - [ ] Toggle "Service d'urgence"
  - [ ] Toggle "Gestion inventaire"
  - [ ] Badge: "Clinique uniquement" pour certains modules

- [ ] Section "Vacances du cabinet"
  - [ ] Date picker: Date début
  - [ ] Date picker: Date fin
  - [ ] Textarea: Message d'absence
  - [ ] Liste des périodes de vacances enregistrées
  - [ ] Action: Supprimer période

**Composant de confirmation:**
```vue
<template>
  <Dialog v-model="confirmDialog">
    <DialogContent>
      <DialogTitle>⚠️ Confirmer le changement</DialogTitle>
      <DialogDescription>
        Vous êtes sur le point de modifier le type d'établissement de
        <strong>{{ currentType }}</strong> à <strong>{{ newType }}</strong>.

        Cette action peut avoir des conséquences importantes:
        - Activation/désactivation de modules
        - Modification des tarifs
        - Impact sur la facturation

        Êtes-vous sûr de vouloir continuer?
      </DialogDescription>
      <DialogFooter>
        <Button variant="outline" @click="confirmDialog = false">Annuler</Button>
        <Button variant="destructive" @click="confirmChange">Confirmer</Button>
      </DialogFooter>
    </DialogContent>
  </Dialog>
</template>
```

---

## 🔴 PRIORITÉ 2: MIDDLEWARE FACILITY FEATURE (1h)

### Créer Middleware

**Fichier:** `app/Http/Middleware/CheckFacilityFeature.php`

**Fonctionnalité:**
```php
<?php

namespace App\Http\Middleware;

use App\Models\ApplicationSettings;
use Closure;
use Illuminate\Http\Request;

class CheckFacilityFeature
{
    public function handle(Request $request, Closure $next, string $feature): Response
    {
        $settings = ApplicationSettings::first();

        $featureMap = [
            'hospitalizations' => 'enable_hospitalizations',
            'operating_rooms' => 'enable_operating_rooms',
            'delivery_rooms' => 'enable_delivery_rooms',
            'emergency' => 'enable_emergency_rooms',
            'inventory' => 'enable_inventory',
        ];

        $settingKey = $featureMap[$feature] ?? null;

        if (!$settingKey || !$settings?->$settingKey) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Feature not enabled',
                    'message' => "The {$feature} module is not enabled for this facility"
                ], 403);
            }

            abort(403, "Le module {$feature} n'est pas activé pour cet établissement.");
        }

        return $next($request);
    }
}
```

**Enregistrer dans:** `bootstrap/app.php`
```php
$middleware->alias([
    // ...
    'facility' => CheckFacilityFeature::class,
]);
```

**Utilisation dans routes:**
```php
Route::middleware(['facility:hospitalizations'])->group(function () {
    Route::resource('hospitalizations', HospitalizationController::class);
});
```

---

## 🔴 PRIORITÉ 3: CHIFFREMENT DONNÉES STAFF (2h)

### A. Créer StaffEncryptionService

**Fichier:** `app/Services/StaffEncryptionService.php`

**Méthodes:**
```php
<?php

namespace App\Services;

use Illuminate\Support\Facades\Crypt;

class StaffEncryptionService
{
    private array $sensitiveFields = [
        'first_name',
        'last_name',
        'address',
        'phone',
        'emergency_contact_name',
        'emergency_contact_phone',
        'bank_account',
        'social_security_number',
    ];

    public function encryptStaffData(array $data): array
    {
        // Chiffrer champs sensibles
    }

    public function decryptStaffData(array $data): array
    {
        // Déchiffrer champs sensibles
    }

    public function isSensitiveField(string $field): bool
    {
        return in_array($field, $this->sensitiveFields);
    }

    public function getMaskedValue(string $field, ?string $value): string
    {
        // Affichage masqué (ex: "06****78")
    }

    public function logAccess(int $staffId, string $accessedBy, string $field): void
    {
        // Log accès RGPD
    }
}
```

### B. Créer StaffObserver

**Fichier:** `app/Observers/StaffObserver.php`

**À implémenter:**
```php
<?php

namespace App\Observers;

use App\Models\Staff;
use App\Services\StaffEncryptionService;

class StaffObserver
{
    public function __construct(
        private StaffEncryptionService $encryptionService
    ) {}

    public function creating(Staff $staff): void
    {
        // Chiffrer données avant création
        $staff->first_name = $this->encryptionService->encryptField($staff->first_name);
        // ...
    }

    public function created(Staff $staff): void
    {
        // Envoyer email de bienvenue
        // Créer compte utilisateur si nécessaire
        // Notifier manager
    }

    public function updated(Staff $staff): void
    {
        // Logger modifications
    }

    public function deleted(Staff $staff): void
    {
        // Archiver documents
        // Supprimer accès
    }
}
```

**Enregistrer dans:** `app/Providers/AppServiceProvider.php`
```php
use App\Models\Staff;
use App\Observers\StaffObserver;

public function boot(): void
{
    Staff::observe(StaffObserver::class);
}
```

---

## 🔴 PRIORITÉ 4: CRUD STAFF COMPLET (3-4h)

### A. Créer StaffController

**Fichier:** `app/Http/Controllers/Admin/StaffController.php`

**Actions à implémenter:**
- [ ] `index()` - Liste avec filtres (département, rôle, statut)
- [ ] `create()` - Formulaire création
- [ ] `store()` - Enregistrement avec validation
- [ ] `show()` - Détails personnel
- [ ] `edit()` - Formulaire édition
- [ ] `update()` - Mise à jour
- [ ] `destroy()` - Suppression (soft delete)

**Validation Rules:**
```php
public function rules(): array
{
    return [
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|email|unique:staff,email,' . $this->staff?->id,
        'phone' => 'required|string|max:20',
        'role' => 'required|in:doctor,nurse,receptionist,technician,cleaner,admin',
        'department_id' => 'nullable|exists:hospital_departments,id',
        'hire_date' => 'required|date|before_or_equal:today',
        'contract_type' => 'required|in:full_time,part_time,contract,intern',
        'salary' => 'required|numeric|min:0',
        'address' => 'required|string',
    ];
}
```

### B. Créer StaffPolicy

**Fichier:** `app/Policies/StaffPolicy.php`

```php
<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Staff;

class StaffPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('view-staff');
    }

    public function view(User $user, Staff $staff): bool
    {
        return $user->hasPermission('view-staff');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('create-staff');
    }

    public function update(User $user, Staff $staff): bool
    {
        return $user->hasPermission('edit-staff');
    }

    public function delete(User $user, Staff $staff): bool
    {
        // Ne pas supprimer si personnel actif
        if ($staff->status === 'active') {
            return false;
        }
        return $user->hasPermission('delete-staff');
    }

    public function viewSalary(User $user, Staff $staff): bool
    {
        return $user->hasPermission('view-staff-salary')
            || $user->id === $staff->user_id;
    }
}
```

### C. Vue Staff Index

**Fichier:** `resources/js/pages/Admin/Staff/Index.vue`

**Fonctionnalités:**
- [ ] Table avec colonnes: Nom, Rôle, Département, Statut, Actions
- [ ] Filtres: Par rôle, par département, par statut
- [ ] Recherche: Par nom ou email
- [ ] Pagination
- [ ] Bouton "Ajouter personnel"
- [ ] Actions: Voir / Éditer / Supprimer

**Colonnes visibles:**
- Photo de profil
- Nom complet (masqué si pas autorisé)
- Rôle (badge coloré)
- Département
- Statut (badge: actif/inactif/congé)
- Date d'embauche
- Actions (dropdown)

### D. Vue Staff Create/Edit

**Fichier:** `resources/js/pages/Admin/Staff/Create.vue` et `Edit.vue`

**Sections du formulaire:**
1. **Informations personnelles**
   - Prénom, Nom
   - Email, Téléphone
   - Adresse complète
   - Date de naissance

2. **Informations professionnelles**
   - Rôle (select)
   - Département (select)
   - Type de contrat
   - Date d'embauche
   - Salaire (champ sécurisé, visible uniquement si autorisé)

3. **Contact d'urgence**
   - Nom
   - Téléphone
   - Relation

4. **Informations bancaires** (optionnel)
   - IBAN
   - BIC

5. **Documents** (upload)
   - CV
   - Diplômes
   - Contrat de travail
   - Certificat médical

---

## 🟡 PRIORITÉ 5: REDIS & QUEUES (1-2h)

### A. Configuration Redis

**Fichier:** `.env`
```env
CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

REDIS_CLIENT=phpredis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
REDIS_DB=0
```

### B. Queues avec Priorités

**Fichier:** `config/queue.php`
```php
'connections' => [
    'redis' => [
        'driver' => 'redis',
        'connection' => 'default',
        'queue' => env('REDIS_QUEUE', 'default'),
        'retry_after' => 90,
        'block_for' => null,
        'after_commit' => false,
    ],
],
```

**Définir queues:**
- `high` - Notifications urgentes
- `default` - Jobs standards
- `low` - Rapports, backups
- `emails` - Tous les emails

**Commande supervisord:**
```bash
php artisan queue:work redis --queue=high,default,low,emails --tries=3 --timeout=60
```

### C. Mettre tous les emails en queue

**Vérifier que toutes les notifications implémentent:** `ShouldQueue`

```php
class WelcomeStaffEmail extends Notification implements ShouldQueue
{
    use Queueable;

    public $queue = 'emails';
}
```

---

## 📊 RÉCAPITULATIF DES TÂCHES

### Aujourd'hui terminé ✅
- [x] Système partenaires externes complet
- [x] Interface web upload résultats
- [x] Notifications automatiques avec queue
- [x] Chiffrement RGPD pour partenaires
- [x] Documentation complète

### Demain (4 Nov) 🎯
1. **Matin (3h):**
   - [ ] ApplicationSettingsController complet
   - [ ] Vue Application.vue avec modales confirmation
   - [ ] Middleware CheckFacilityFeature

2. **Après-midi (4h):**
   - [ ] StaffEncryptionService
   - [ ] StaffObserver
   - [ ] StaffController CRUD
   - [ ] StaffPolicy
   - [ ] Vues Staff (Index, Create, Edit)

3. **Fin de journée (1h):**
   - [ ] Configuration Redis
   - [ ] Tests rapides
   - [ ] Documentation

### Estimation totale: **8 heures**

---

## 🔍 POINTS DE VÉRIFICATION

Avant de commencer:
- [ ] Vérifier si `Staff` model existe et est complet
- [ ] Vérifier si migrations staff existent
- [ ] Vérifier si `ApplicationSettings` est bien configuré
- [ ] Installer/vérifier Redis

Pendant le développement:
- [ ] Tester chaque fonctionnalité au fur et à mesure
- [ ] Formater le code avec Pint après chaque fichier
- [ ] Committer régulièrement (toutes les 2h)

Fin de journée:
- [ ] Tests complets du flow
- [ ] Mise à jour TODO.md
- [ ] Commit final avec message descriptif

---

**Prêt à démarrer demain! 🚀**
