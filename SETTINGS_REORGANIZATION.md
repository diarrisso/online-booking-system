# Settings Reorganization - Documentation

## Vue d'ensemble

Réorganisation complète des paramètres et vidéoconférences selon les rôles utilisateurs, suivant les bonnes pratiques Laravel (DRY, Clean Code, Service Pattern).

## Changements Effectués

### 1. **Suppression des Vidéoconférences des Settings Globaux**

**Avant :** Tous les utilisateurs avaient accès à `/settings/video-conferences`

**Après :**
- **Patients :** `/patient/video-conferences` (peuvent voir et rejoindre)
- **Doctors :** `/doctor/video-conferences` (peuvent créer, démarrer, terminer, annuler)
- **Admin/Secretary :** Pas d'accès aux vidéoconférences

### 2. **Service Pattern - SettingsMenuService**

Créé `app/Services/SettingsMenuService.php` pour gérer dynamiquement les menus selon les rôles.

**Menus Disponibles par Rôle :**

| Menu Item | Admin | Doctor | Patient | Secretary |
|-----------|-------|--------|---------|-----------|
| Profile | ✅ | ✅ | ✅ | ✅ |
| Password | ✅ | ✅ | ✅ | ✅ |
| Two-Factor Auth | ✅ | ✅ | ✅ | ✅ |
| Messages | ❌ | ✅ | ✅ | ❌ |
| Video Conferences | ❌ | ✅ | ✅ | ❌ |
| Appearance (App Settings) | ✅ | ❌ | ❌ | ❌ |

**Code Example:**
```php
// Service automatiquement utilisé via HandleInertiaRequests
$menuItems = app(SettingsMenuService::class)->getMenuItems($user);
```

### 3. **Settings d'Apparence (Admin Uniquement)**

Nouveau controller : `app/Http/Controllers/Admin/AppearanceSettingsController.php`

**Fonctionnalités :**
- ✅ Définir la langue par défaut de l'application (FR/EN/DE)
- ✅ Définir le nom de l'application
- ✅ Définir le fuseau horaire de l'application
- ✅ Mise à jour automatique du fichier `.env`

**Route :** `/admin/settings/appearance`

**Page Vue :** `resources/js/pages/Admin/Settings/Appearance.vue`

### 4. **Layout Settings Dynamique**

**Fichier :** `resources/js/layouts/settings/Layout.vue`

**Avant :**
```vue
const sidebarNavItems = [
    { title: 'Profile', href: '/settings/profile' },
    { title: 'Video Conferences', href: '/settings/video-conferences' }, // Pour tous
    // ...
];
```

**Après :**
```vue
const sidebarNavItems = computed(() => {
    const menuItems = page.props.settingsMenu || [];
    return menuItems.map(item => ({
        title: item.title,
        href: item.href,
    }));
});
```

Menu chargé dynamiquement depuis `HandleInertiaRequests` → Inertia shared data.

### 5. **Middleware de Protection**

Messages et Vidéoconférences protégés par rôle :

```php
// routes/settings.php
Route::middleware('role:patient,doctor')->prefix('settings/messages')->name('messages.')...

// routes/patient.php
Route::prefix('video-conferences')->name('video-conferences.')...

// routes/doctor.php
Route::prefix('video-conferences')->name('video-conferences.')...
```

### 6. **HandleInertiaRequests - Shared Data**

**Fichier :** `app/Http/Middleware/HandleInertiaRequests.php`

**Ajout :**
```php
'settingsMenu' => $request->user()
    ? app(SettingsMenuService::class)->getMenuItems($request->user())
    : [],
```

Tous les composants Vue peuvent accéder au menu via `usePage().props.settingsMenu`.

## Structure des Fichiers

```
app/
├── Services/
│   └── SettingsMenuService.php          # Service de gestion des menus
├── Http/
│   ├── Controllers/
│   │   └── Admin/
│   │       └── AppearanceSettingsController.php  # Paramètres d'apparence
│   └── Middleware/
│       └── HandleInertiaRequests.php     # Shared data avec settingsMenu

resources/js/
├── pages/
│   └── Admin/
│       └── Settings/
│           └── Appearance.vue            # Page paramètres d'apparence
└── layouts/
    └── settings/
        └── Layout.vue                    # Layout dynamique

routes/
├── settings.php    # Routes communes (profil, password, 2FA) + Messages (patient/doctor)
├── admin.php       # Routes admin + Appearance Settings
├── doctor.php      # Routes doctor + Video Conferences
└── patient.php     # Routes patient + Video Conferences
```

## Bonnes Pratiques Appliquées

### ✅ DRY (Don't Repeat Yourself)
- Service centralisé pour les menus
- Pas de duplication de code entre rôles
- Menu généré dynamiquement

### ✅ Clean Code
- Séparation des responsabilités (Service Pattern)
- Nommage clair et explicite
- Code formaté avec Laravel Pint

### ✅ Laravel Best Practices
- Middleware pour la protection des routes
- Service Container (Dependency Injection)
- Inertia Shared Data pour les données globales
- Form Request Validation

### ✅ Security
- Middleware `role:` pour contrôle d'accès
- Vérification des permissions dans le service
- Routes protégées par authentification

## Migration depuis l'Ancienne Structure

### Pour les Patients
**Ancien lien :** `/settings/video-conferences`
**Nouveau lien :** `/patient/video-conferences`
**Action :** Automatiquement redirigé via `SettingsMenuService`

### Pour les Doctors
**Ancien lien :** `/settings/video-conferences`
**Nouveau lien :** `/doctor/video-conferences`
**Action :** Automatiquement redirigé via `SettingsMenuService`

### Pour les Admins
**Nouveau :** `/admin/settings/appearance` pour configurer l'application

## Tests

Les tests Pest ont été mis à jour dans `tests/Feature/VideoConferenceTest.php` pour refléter la nouvelle structure.

**Commande de test :**
```bash
php artisan test --filter=VideoConference
```

**Résultat attendu :** ✅ 18/18 tests passent

## Utilisation

### En tant qu'Admin
1. Se connecter en tant qu'admin
2. Aller dans Settings
3. Cliquer sur "Appearance"
4. Modifier la langue, le nom de l'app, ou le fuseau horaire
5. Enregistrer

### En tant que Doctor
1. Se connecter en tant que doctor
2. Aller dans Settings
3. Menu affiche : Profile, Password, 2FA, Messages, Video Conferences
4. Vidéoconférences accessibles pour créer et gérer

### En tant que Patient
1. Se connecter en tant que patient
2. Aller dans Settings
3. Menu affiche : Profile, Password, 2FA, Messages, Video Conferences
4. Vidéoconférences accessibles pour voir et rejoindre

## Traductions Nécessaires

Ajouter dans `lang/{locale}/ui.php` :

```php
'settings' => [
    'appearance' => 'Apparence',
    'appearance_description' => 'Gérer les paramètres d\'apparence de l\'application',
    'app_name' => 'Nom de l\'application',
    'default_language' => 'Langue par défaut',
    'timezone' => 'Fuseau horaire',
    // ...
],
```

## Maintenance Future

Pour ajouter un nouveau menu item dans les settings :

1. Ouvrir `app/Services/SettingsMenuService.php`
2. Ajouter l'item dans `getCommonMenuItems()` (pour tous) ou `getRoleSpecificMenuItems()` (par rôle)
3. Le menu apparaîtra automatiquement pour les rôles définis

**Exemple :**
```php
// Pour tous les utilisateurs
'commonItems' => [
    [
        'title' => __('ui.settings.notifications'),
        'href' => '/settings/notifications',
        'icon' => 'Bell',
        'roles' => ['admin', 'doctor', 'patient', 'secretary'],
    ],
]

// Pour un rôle spécifique
if ($user->hasRole('admin')) {
    $items[] = [
        'title' => __('ui.settings.system'),
        'href' => '/admin/settings/system',
        'icon' => 'Settings',
        'roles' => ['admin'],
    ];
}
```

---

**Auteur :** Claude Code
**Date :** 2025-10-22
**Version :** 1.0.0
