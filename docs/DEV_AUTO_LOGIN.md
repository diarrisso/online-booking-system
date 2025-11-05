# Auto-Login Développement - Guide de Production

## 📋 Vue d'ensemble

Le middleware `AutoLoginDevelopment` permet l'authentification automatique en tant qu'admin pendant le développement local pour accélérer les tests.

## 🔒 Sécurité

### Protection intégrée

Le middleware est **automatiquement désactivé en production** grâce à :

```php
// Ligne 51 de app/Http/Middleware/AutoLoginDevelopment.php
if (! app()->environment('local')) {
    return $next($request);
}
```

### Vérifications de sécurité

1. ✅ **Vérification environnement** : Ne fonctionne que si `APP_ENV=local`
2. ✅ **Skip si authentifié** : Ne fait rien si l'utilisateur est déjà connecté
3. ✅ **Logs d'audit** : Toutes les authentifications automatiques sont loggées
4. ✅ **Production safe** : Même si le code est déployé, il ne s'exécute pas en production

## 🚀 Déploiement en Production

### Option 1 : Déployer tel quel (RECOMMANDÉ)

**Aucune action requise.** Le middleware est sécurisé et ne s'active pas en production.

Avantages :
- Pas de modifications du code
- Pas de risque de casser quelque chose
- Le middleware reste disponible pour les environnements de staging

### Option 2 : Retrait complet (optionnel)

Si vous souhaitez retirer complètement le middleware en production :

#### Étape 1 : Retirer du stack web

Éditez `bootstrap/app.php` ligne 59-65 :

```php
// AVANT
$middleware->web(append: [
    AutoLoginDevelopment::class,  // <- RETIRER CETTE LIGNE
    HandleAppearance::class,
    SetLocale::class,
    HandleInertiaRequests::class,
    AddLinkHeadersForPreloadedAssets::class,
]);

// APRÈS
$middleware->web(append: [
    HandleAppearance::class,
    SetLocale::class,
    HandleInertiaRequests::class,
    AddLinkHeadersForPreloadedAssets::class,
]);
```

#### Étape 2 : Retirer l'alias (optionnel)

Éditez `bootstrap/app.php` ligne 45-53 :

```php
$middleware->alias([
    'appointment.confirmed' => AppointementConfirmMiddleware::class,
    'role' => CheckRole::class,
    'permission' => CheckPermission::class,
    'log.access' => CheckDataAccess::class,
    'partner.auth' => AuthenticateExternalPartner::class,
    'facility.feature' => CheckFacilityFeature::class,
    // 'dev.autologin' => AutoLoginDevelopment::class,  // <- COMMENTER OU RETIRER
]);
```

#### Étape 3 : Retirer l'import (optionnel)

Éditez `bootstrap/app.php` ligne 5 :

```php
// use App\Http\Middleware\AutoLoginDevelopment;  // <- COMMENTER
```

#### Étape 4 : Supprimer le fichier (optionnel)

```bash
rm app/Http/Middleware/AutoLoginDevelopment.php
```

## 🧪 Test de Production

Pour vérifier que le middleware est bien désactivé en production :

### Test 1 : Vérifier l'environnement

```bash
php artisan tinker
>>> app()->environment()
=> "production"  # Doit être "production", pas "local"
```

### Test 2 : Vérifier les logs

En production, vous ne devriez **jamais** voir ces logs :

```
Auto-login development: Logged in as admin
```

Si vous voyez ces logs en production, cela signifie que `APP_ENV` n'est pas configuré correctement.

### Test 3 : Tenter une connexion

1. Allez sur votre application en production
2. Essayez d'accéder à une page protégée sans vous connecter
3. Vous devriez être **redirigé vers /login**
4. Vous ne devriez **PAS** être automatiquement connecté

## ⚙️ Configuration de l'environnement

### Développement (.env.local)

```env
APP_ENV=local
APP_DEBUG=true
```

### Staging (.env.staging)

```env
APP_ENV=staging  # Le middleware restera actif
APP_DEBUG=true
```

### Production (.env.production)

```env
APP_ENV=production  # Le middleware est désactivé
APP_DEBUG=false
```

## 🔍 Dépannage

### Le middleware s'exécute en production

**Problème** : Vous voyez des logs "Auto-login development" en production.

**Solution** :
1. Vérifiez `APP_ENV` dans votre fichier `.env`
2. Assurez-vous qu'il est à `production` et non `local`
3. Effacez le cache de configuration :

```bash
php artisan config:clear
php artisan cache:clear
```

### Je veux le désactiver temporairement en local

**Solution** : Changez temporairement `APP_ENV` :

```env
APP_ENV=testing  # ou staging
```

Ou commentez le middleware dans `bootstrap/app.php`.

## 📝 Checklist de Déploiement

Avant de déployer en production :

- [ ] Vérifier que `APP_ENV=production` dans `.env`
- [ ] Vérifier que `APP_DEBUG=false` dans `.env`
- [ ] Tester la connexion manuelle fonctionne
- [ ] Vérifier qu'aucun log "Auto-login development" n'apparaît
- [ ] (Optionnel) Retirer le middleware si souhaité

## 🆘 Support

Si vous avez des questions ou des problèmes :

1. Vérifiez les logs : `storage/logs/laravel.log`
2. Vérifiez la configuration : `php artisan config:show`
3. Vérifiez l'environnement : `php artisan about`

## 📚 Références

- Fichier middleware : `app/Http/Middleware/AutoLoginDevelopment.php`
- Configuration : `bootstrap/app.php`
- Documentation Laravel : https://laravel.com/docs/middleware
- Guide de production : `ROADMAP_TO_PRODUCTION.md`
