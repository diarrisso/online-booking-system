# Rapport d'Audit de Sécurité - Système de Gestion Médicale
**Date:** 5 novembre 2025
**Projet:** Online Booking System - Cabinet Médical
**Version:** Laravel 12 + Vue 3 + Inertia.js
**Niveau de Criticité:** 🔴 CRITIQUE | 🟠 ÉLEVÉ | 🟡 MOYEN | 🟢 FAIBLE

---

## 📋 Résumé Exécutif

Le système contient des **données médicales sensibles** (RGPD/HIPAA) et nécessite une attention particulière à la sécurité. Cet audit a identifié **18 vulnérabilités** réparties en 4 catégories de criticité.

### Statistiques
- ✅ **Points Forts:** 8 bonnes pratiques identifiées
- 🔴 **Critique:** 3 vulnérabilités
- 🟠 **Élevé:** 5 vulnérabilités
- 🟡 **Moyen:** 7 vulnérabilités
- 🟢 **Faible:** 3 améliorations recommandées

---

## ✅ Points Forts Identifiés

1. ✅ **Chiffrement des documents patients** via `DocumentEncryptionService`
2. ✅ **Audit trail complet** via `CheckDataAccess` middleware (logs d'accès RGPD)
3. ✅ **Authentification externe sécurisée** avec IP whitelisting et scopes (`AuthenticateExternalPartner`)
4. ✅ **Rate limiting** sur les endpoints de login (5 tentatives/minute)
5. ✅ **Hachage sécurisé** des tokens API (SHA-256)
6. ✅ **Soft deletes** sur les modèles critiques (Patient, Doctor, Appointment)
7. ✅ **Fortify 2FA** implémenté pour l'authentification à deux facteurs
8. ✅ **Protection CSRF** activée via Sanctum middleware

---

## 🔴 VULNÉRABILITÉS CRITIQUES (À CORRIGER IMMÉDIATEMENT)

### 1. 🔴 Middleware Auto-Login en Production (CRITIQUE)
**Fichier:** `app/Http/Middleware/AutoLoginDevelopment.php`
**Impact:** Authentification automatique bypass en production si `APP_ENV` est mal configuré

**Problème:**
```php
// bootstrap/app.php:60
$middleware->web(append: [
    AutoLoginDevelopment::class,  // ❌ TOUJOURS ACTIF
    HandleAppearance::class,
    SetLocale::class,
]);
```

**Risque:**
- Si `APP_ENV=local` est accidentellement déployé en production → **accès admin automatique**
- Contournement total de l'authentification
- Exposition de toutes les données patients

**Solution:**
```php
// Option 1: Retirer complètement du middleware stack
$middleware->web(append: [
    // AutoLoginDevelopment::class,  // ✅ Retiré en production
    HandleAppearance::class,
    SetLocale::class,
]);

// Option 2: Ajouter une vérification de l'environnement dans bootstrap/app.php
if (app()->environment('local')) {
    $middleware->web(append: [AutoLoginDevelopment::class]);
}
```

**Fichiers à modifier:**
- `bootstrap/app.php` (ligne 60)

---

### 2. 🔴 Sessions Non-Chiffrées (CRITIQUE pour données médicales)
**Fichier:** `.env.example`, `config/session.php`
**Impact:** Exposition des données de session (potentiellement médicales) en clair

**Problème:**
```env
SESSION_ENCRYPT=false  # ❌ Sessions en clair
SESSION_DRIVER=redis   # Stockage en Redis non chiffré
```

**Risque:**
- Vol de session via accès Redis
- Exposition de données patients en session
- Non-conformité RGPD/HIPAA

**Solution:**
```env
SESSION_ENCRYPT=true  # ✅ Chiffrement obligatoire
SESSION_LIFETIME=60   # Réduire de 120 à 60 minutes
SESSION_EXPIRE_ON_CLOSE=true  # Fermeture navigateur = logout
```

**Fichiers à modifier:**
- `.env.example`
- `.env` (production)
- Documentation de déploiement

---

### 3. 🔴 Tokens API Sans Expiration (CRITIQUE)
**Fichier:** `config/sanctum.php`
**Impact:** Tokens API valides indéfiniment, risque de compromission permanente

**Problème:**
```php
'expiration' => null,  // ❌ Jamais d'expiration
```

**Risque:**
- Token volé = accès permanent aux données médicales
- Impossible de révoquer l'accès automatiquement
- Non-conformité avec les standards de sécurité API

**Solution:**
```php
// config/sanctum.php
'expiration' => 60,  // ✅ Expiration après 60 minutes

// Ajouter dans .env
SANCTUM_EXPIRATION=60
SANCTUM_TOKEN_PREFIX=medical_  // Détection GitHub Secret Scanning
```

**Implémentation additionnelle:**
```php
// Ajouter rotation de tokens dans AuthController
public function refreshToken(Request $request)
{
    $request->user()->currentAccessToken()->delete();
    return $request->user()->createToken('mobile')->plainTextToken;
}
```

**Fichiers à modifier:**
- `config/sanctum.php`
- `.env.example`
- `app/Http/Controllers/Api/Mobile/AuthController.php`

---

## 🟠 VULNÉRABILITÉS ÉLEVÉES

### 4. 🟠 Debug Mode Activé par Défaut
**Fichier:** `config/app.php`, `.env.example`
**Impact:** Stack traces exposées en production

**Problème:**
```php
'debug' => (bool) env('APP_DEBUG', true),  // ❌ Défaut = true
```

**Solution:**
```php
'debug' => (bool) env('APP_DEBUG', false),  // ✅ Défaut = false
```

```env
# .env.example
APP_DEBUG=false  # ✅ Production par défaut
APP_ENV=production
```

---

### 5. 🟠 Absence d'Headers de Sécurité HTTP
**Impact:** Vulnérabilités XSS, Clickjacking, MIME sniffing

**Headers manquants:**
- `X-Frame-Options: DENY` (protection Clickjacking)
- `Content-Security-Policy` (protection XSS)
- `X-Content-Type-Options: nosniff`
- `Strict-Transport-Security` (HTTPS forcé)
- `Permissions-Policy`

**Solution:**
Créer middleware `app/Http/Middleware/SecurityHeaders.php`:

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // CSP pour application médicale
        $response->headers->set('Content-Security-Policy',
            "default-src 'self'; " .
            "script-src 'self' 'unsafe-inline' 'unsafe-eval'; " .
            "style-src 'self' 'unsafe-inline'; " .
            "img-src 'self' data: https:; " .
            "font-src 'self' data:; " .
            "connect-src 'self' ws: wss:; " .
            "frame-ancestors 'none';"
        );

        // HSTS uniquement si HTTPS
        if ($request->secure()) {
            $response->headers->set('Strict-Transport-Security',
                'max-age=31536000; includeSubDomains; preload'
            );
        }

        return $response;
    }
}
```

**Enregistrer dans `bootstrap/app.php`:**
```php
use App\Http\Middleware\SecurityHeaders;

$middleware->web(append: [
    SecurityHeaders::class,  // ✅ Ajouter
    // ...
]);
```

---

### 6. 🟠 Trust Proxies Désactivé
**Fichier:** `bootstrap/app.php:55`
**Impact:** Détection incorrecte des IPs clients derrière reverse proxy

**Problème:**
```php
/*$middleware->trustProxies(
    at: '*',
);*/  // ❌ Commenté
```

**Solution:**
```php
// Pour production avec Nginx/Cloudflare
$middleware->trustProxies(
    at: ['127.0.0.1', '10.0.0.0/8'],  // IPs des proxies
    headers: Request::HEADER_X_FORWARDED_FOR |
             Request::HEADER_X_FORWARDED_HOST |
             Request::HEADER_X_FORWARDED_PORT |
             Request::HEADER_X_FORWARDED_PROTO
);
```

---

### 7. 🟠 Password Timeout Trop Long
**Fichier:** `config/auth.php`
**Impact:** Fenêtre de 3h pour opérations sensibles sans re-authentification

**Problème:**
```php
'password_timeout' => 10800,  // ❌ 3 heures
```

**Solution:**
```php
'password_timeout' => 900,  // ✅ 15 minutes pour données médicales
```

---

### 8. 🟠 Absence de Rate Limiting sur API Mobile
**Fichier:** `routes/mobile.php`
**Impact:** Attaques brute-force possibles sur endpoints API

**Problème:**
```php
// Aucun throttle sur la plupart des routes
Route::prefix('v1')->name('mobile.v1.')->middleware(['auth:sanctum'])->group(function () {
    // ❌ Pas de rate limiting
});
```

**Solution:**
```php
// Ajouter throttle middleware
Route::prefix('v1')
    ->name('mobile.v1.')
    ->middleware(['auth:sanctum', 'throttle:api'])  // ✅ Rate limiting
    ->group(function () {
        // Routes protégées
    });

// Dans RouteServiceProvider ou bootstrap/app.php
RateLimiter::for('api', function (Request $request) {
    return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
});

// Pour endpoints sensibles (upload, export)
RateLimiter::for('api-sensitive', function (Request $request) {
    return Limit::perMinute(10)->by($request->user()?->id ?: $request->ip());
});
```

**Routes à protéger spécifiquement:**
- `/privacy/export-data` → `throttle:1,60` (1 export/heure)
- `/privacy/delete-account` → `throttle:1,1440` (1 suppression/jour)
- `/documents` upload → `throttle:api-sensitive`

---

## 🟡 VULNÉRABILITÉS MOYENNES

### 9. 🟡 Cookies Appearance et Sidebar Non-Chiffrés
**Fichier:** `bootstrap/app.php:43`
**Impact:** Manipulation client-side possible

**Problème:**
```php
$middleware->encryptCookies(except: ['appearance', 'sidebar_state']);
```

**Solution:**
Retirer l'exception sauf si absolument nécessaire:
```php
$middleware->encryptCookies(except: []);  // ✅ Tout chiffrer
```

Si nécessaire de garder en clair, ajouter signature:
```php
// Utiliser cookies signés au lieu de non-chiffrés
Cookie::queue('appearance', $value, 525600, '/', null, true, true, false, 'lax');
```

---

### 10. 🟡 Injection SQL Potentielle (DB::raw)
**Impact:** Risque d'injection SQL si input utilisateur non sanitisé

**Fichiers concernés:**
- `app/Http/Controllers/Admin/DashboardController.php`
- `app/Http/Controllers/Doctor/AppointmentController.php`
- `app/Http/Controllers/Admin/WaitingRoomController.php`
- 10 autres fichiers

**Recommandation:**
Audit manuel de chaque usage de `DB::raw()`, `whereRaw()`, `selectRaw()` pour vérifier:

```php
// ❌ DANGEREUX
DB::raw("SELECT * FROM users WHERE name = '{$request->name}'")

// ✅ SÛR - Paramètres bindés
DB::raw("SELECT * FROM users WHERE name = ?", [$request->name])

// ✅ MEILLEUR - Query Builder
User::where('name', $request->name)->get()
```

**Action requise:** Révision code manuelle de ces 13 fichiers.

---

### 11. 🟡 Pas de CORS Configuration
**Fichier:** `config/cors.php` (n'existe pas)
**Impact:** Risque de requêtes cross-origin non autorisées

**Solution:**
Créer `config/cors.php`:

```php
<?php

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],

    'allowed_origins' => explode(',', env('CORS_ALLOWED_ORIGINS', 'http://localhost:3000')),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => true,
];
```

**Ajouter dans `.env`:**
```env
CORS_ALLOWED_ORIGINS=https://medical-app.com,https://mobile.medical-app.com
```

---

### 12. 🟡 Configuration AI avec Modèle Setting Problématique
**Fichier:** `config/ai.php`, `app/Models/Setting.php`
**Impact:** Erreurs au boot + risque de mauvaise config AI

**Problème détecté dans les logs:**
```
RuntimeException: A facade root has not been set.
at app/Models/Setting.php(17)
```

**Analyse:**
Le modèle `Setting` est appelé dans `config/ai.php` avant que l'application soit bootstrap.

**Solution:**
```php
// config/ai.php - NE PAS utiliser de modèles
return [
    'enabled' => env('AI_ENABLED', false),
    'provider' => env('AI_PROVIDER', 'ollama'),
    // ... reste de la config depuis .env uniquement
];

// Utiliser Setting::get() dans les contrôleurs, pas dans config/
```

---

### 13. 🟡 SameSite Cookie = lax (devrait être strict)
**Fichier:** `config/session.php:202`
**Impact:** Vulnérabilité CSRF réduite mais présente

**Problème:**
```php
'same_site' => env('SESSION_SAME_SITE', 'lax'),
```

**Solution:**
```php
'same_site' => env('SESSION_SAME_SITE', 'strict'),  // ✅ Plus sûr
```

**Note:** Tester que les redirects OAuth/externes fonctionnent toujours.

---

### 14. 🟡 Secure Cookie Non Forcé
**Fichier:** `config/session.php:172`
**Impact:** Cookies envoyés en HTTP (risque man-in-the-middle)

**Problème:**
```php
'secure' => env('SESSION_SECURE_COOKIE'),  // ❌ Pas de défaut
```

**Solution:**
```php
'secure' => env('SESSION_SECURE_COOKIE', true),  // ✅ HTTPS uniquement par défaut
```

**Ajouter dans `.env.example`:**
```env
SESSION_SECURE_COOKIE=true  # Force HTTPS
```

---

### 15. 🟡 Mass Assignment Protection à Vérifier
**Impact:** Risque de modification de champs non autorisés

**Modèles avec $fillable:**
- `User` (ligne 28-41) - Inclut `is_admin` ⚠️
- `Patient` (ligne 20-40)
- 18 autres modèles

**Risque spécifique sur User:**
```php
protected $fillable = [
    'name',
    'email',
    'password',
    'is_admin',  // ⚠️ DANGEREUX si accepté depuis request
    'role',      // ⚠️ DANGEREUX
];
```

**Solution:**
```php
// Option 1: Retirer les champs sensibles
protected $fillable = [
    'name',
    'email',
    'password',
    // is_admin et role retirés
];

protected $guarded = ['is_admin', 'role'];

// Option 2: Valider dans FormRequest
class UpdateUserRequest extends FormRequest
{
    public function rules()
    {
        return [
            'name' => 'required',
            'email' => 'required|email',
            // is_admin et role absents = non modifiables
        ];
    }
}
```

**Action:** Audit de tous les contrôleurs qui font `Model::create($request->all())`.

---

## 🟢 AMÉLIORATIONS RECOMMANDÉES (Priorité faible)

### 16. 🟢 Implémenter Content Security Policy Strict
**Solution:** Après avoir testé le CSP en mode report-only:

```php
// Démarrer en mode report
$response->headers->set('Content-Security-Policy-Report-Only', $csp);

// Puis passer en mode enforce après validation
$response->headers->set('Content-Security-Policy', $csp);
```

---

### 17. 🟢 Ajouter Subresource Integrity (SRI)
**Pour les CDN externes:**

```html
<script src="https://cdn.example.com/lib.js"
        integrity="sha384-hash"
        crossorigin="anonymous"></script>
```

---

### 18. 🟢 Implémenter Certificate Pinning pour Mobile
**Fichier:** `medical-mobile/` (React Native)

```typescript
// App.tsx - Ajouter certificate pinning
const apiClient = axios.create({
  httpsAgent: new https.Agent({
    ca: fs.readFileSync('path/to/ca-certificate.pem'),
  }),
});
```

---

## 📊 Plan d'Action Priorisé

### Phase 1: URGENT (Cette semaine)
1. ✅ Retirer `AutoLoginDevelopment` du middleware stack production
2. ✅ Activer `SESSION_ENCRYPT=true`
3. ✅ Configurer `SANCTUM_EXPIRATION=60`
4. ✅ Changer `APP_DEBUG=false` par défaut

### Phase 2: IMPORTANT (Ce mois)
5. ✅ Implémenter `SecurityHeaders` middleware
6. ✅ Configurer Trust Proxies correctement
7. ✅ Ajouter rate limiting sur API mobile
8. ✅ Réduire `password_timeout` à 900s
9. ✅ Audit des `DB::raw()` pour injection SQL

### Phase 3: MAINTENANCE (Prochain sprint)
10. ✅ Configurer CORS proprement
11. ✅ Fixer erreur `Setting` model dans config
12. ✅ Passer SameSite à `strict`
13. ✅ Forcer `secure` cookies
14. ✅ Audit mass assignment sur tous les modèles

### Phase 4: AMÉLIORATION CONTINUE
15. ✅ CSP report-only puis enforcement
16. ✅ Subresource Integrity pour CDN
17. ✅ Certificate pinning mobile
18. ✅ Penetration testing externe

---

## 🔧 Checklist de Déploiement Sécurisé

```bash
# Avant chaque déploiement production:

# 1. Vérifier variables d'environnement
□ APP_ENV=production
□ APP_DEBUG=false
□ APP_KEY généré (php artisan key:generate)
□ SESSION_ENCRYPT=true
□ SESSION_SECURE_COOKIE=true
□ SANCTUM_EXPIRATION=60

# 2. Optimisations Laravel
□ php artisan config:cache
□ php artisan route:cache
□ php artisan view:cache
□ composer install --no-dev --optimize-autoloader

# 3. Sécurité fichiers
□ Permissions storage/ = 775
□ Permissions .env = 600
□ Vérifier .gitignore contient .env

# 4. Headers HTTP
□ SecurityHeaders middleware actif
□ HSTS configuré (si HTTPS)
□ CSP testé et actif

# 5. Rate Limiting
□ Throttle actif sur API
□ Redis fonctionnel pour cache

# 6. Monitoring
□ Logs configurés (daily rotation)
□ Telescope désactivé en prod
□ Erreurs envoyées à service monitoring

# 7. Base de données
□ Backup automatique configuré
□ SSL/TLS connexion DB active
□ User DB avec privilèges minimum
```

---

## 📚 Ressources et Standards

- **OWASP Top 10 2021:** https://owasp.org/Top10/
- **RGPD Article 32:** Sécurité du traitement
- **HIPAA Security Rule:** Standards données médicales US
- **Laravel Security Best Practices:** https://laravel.com/docs/11.x/security
- **ANSSI Guide:** Recommandations de sécurité pour applications web

---

## 👥 Responsabilités

| Vulnérabilité | Responsable | Deadline |
|--------------|-------------|----------|
| #1-4 (Critiques) | Lead Dev | Semaine 1 |
| #5-8 (Élevées) | Backend Team | Semaine 2-3 |
| #9-15 (Moyennes) | Full Team | Mois 1 |
| #16-18 (Faibles) | DevOps | Mois 2 |

---

**Rapport généré par:** Claude Code Security Auditor
**Dernière mise à jour:** 2025-11-05
**Prochaine révision:** 2025-12-05 (mensuel)
