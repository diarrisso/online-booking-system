# Configuration Files - Best Practices
**Date:** 5 novembre 2025
**Contexte:** Prévention erreur "A facade root has not been set"

---

## 🚫 Problème Identifié (Déjà Corrigé)

### Erreur Originale
```
RuntimeException: A facade root has not been set.
at app/Models/Setting.php(17)
```

### Cause
Les fichiers de configuration sont chargés **AVANT** que Laravel bootstrap les facades, les modèles Eloquent et le conteneur IoC.

**Erreur à éviter:**
```php
// ❌ INCORRECT - config/ai.php (ANCIEN CODE)
return [
    'enabled' => \App\Models\Setting::get('ai_enabled', false),  // ERREUR!
    'provider' => \App\Models\Setting::get('ai_provider', 'ollama'),
];
```

**Pourquoi ça échoue:**
1. Laravel charge `config/ai.php` lors du bootstrap
2. Le code appelle `Setting::get()`
3. `Setting::get()` utilise `Cache::remember()`
4. `Cache` est une Facade qui nécessite que l'application soit bootstrapée
5. 💥 **CRASH:** "A facade root has not been set"

---

## ✅ Solution Actuelle (Correcte)

### Version Corrigée - config/ai.php
```php
// ✅ CORRECT - config/ai.php (CODE ACTUEL)
return [
    'enabled' => env('AI_ENABLED', false),
    'provider' => env('AI_PROVIDER', 'ollama'),
    'api_key' => env('AI_API_KEY'),
    'model' => env('AI_MODEL', 'llama3:70b'),

    // Toutes les valeurs viennent de env(), pas de modèles/facades
];
```

**Pourquoi ça fonctionne:**
- `env()` est une fonction helper native PHP
- Pas de dépendance sur facades, Eloquent ou conteneur IoC
- Chargement ultra-rapide sans side-effects
- Valeurs mises en cache par Laravel automatiquement

---

## 📚 Règles des Fichiers de Configuration

### ❌ INTERDICTIONS dans config/

**1. Pas de modèles Eloquent**
```php
// ❌ NE JAMAIS FAIRE
User::first();
Setting::get('key');
DB::table('settings')->first();
```

**2. Pas de facades (avant bootstrap)**
```php
// ❌ NE JAMAIS FAIRE
Cache::get('key');
Log::info('message');
Storage::get('file');
```

**3. Pas de requêtes HTTP**
```php
// ❌ NE JAMAIS FAIRE
Http::get('https://api.example.com');
```

**4. Pas de services du conteneur**
```php
// ❌ NE JAMAIS FAIRE
app('some.service')->method();
resolve(SomeClass::class);
```

### ✅ AUTORISATIONS dans config/

**1. Fonction env()**
```php
// ✅ OUI
env('APP_NAME', 'Laravel')
env('DB_CONNECTION', 'mysql')
```

**2. Valeurs statiques**
```php
// ✅ OUI
'timeout' => 60,
'max_retries' => 3,
'allowed_types' => ['image/jpeg', 'image/png'],
```

**3. Fonctions PHP natives**
```php
// ✅ OUI
'path' => dirname(__DIR__) . '/storage',
'hash' => hash('sha256', 'value'),
'time' => time(),
```

**4. Calculs simples**
```php
// ✅ OUI
'max_size' => 1024 * 1024 * 10, // 10MB
'cache_ttl' => 60 * 60, // 1 hour
```

---

## 🔧 Alternative: Utiliser Settings dans les Contrôleurs

### Si besoin de configuration dynamique (base de données):

**Option 1: Service Provider**
```php
// app/Providers/DynamicConfigServiceProvider.php
public function boot(): void
{
    // APRÈS le bootstrap, dans boot()
    if (Schema::hasTable('settings')) {
        $aiEnabled = Setting::get('ai_enabled', false);
        config(['ai.enabled' => $aiEnabled]);
    }
}
```

**Option 2: Middleware**
```php
// app/Http/Middleware/LoadDynamicConfig.php
public function handle(Request $request, Closure $next)
{
    config(['ai.enabled' => Setting::get('ai_enabled', false)]);
    return $next($request);
}
```

**Option 3: Directement dans le Contrôleur (RECOMMANDÉ)**
```php
// app/Http/Controllers/Admin/MedicalAIController.php
public function index()
{
    // Lire directement quand nécessaire
    $aiEnabled = Setting::get('ai_enabled', config('ai.enabled'));

    return Inertia::render('Admin/MedicalAI/Index', [
        'aiEnabled' => $aiEnabled,
    ]);
}
```

---

## 🎯 Workflow Recommandé

### Pour Configuration Statique (ne change pas)
```
.env → config/*.php → Controllers/Services
```
**Exemple:** `DB_CONNECTION`, `APP_KEY`, `API_URLS`

### Pour Configuration Dynamique (modifiable par admin)
```
Database (settings table) → Setting Model → Controllers
```
**Exemple:** Feature flags, Tarifs, Configurations métier

### Pour Configuration Hybride
```
.env (défaut) → config/*.php → Setting Model (override) → Controllers
```
**Exemple:**
```php
// config/ai.php (défaut depuis env)
'enabled' => env('AI_ENABLED', false),

// Controller (peut être overridé par admin)
$aiEnabled = Setting::get('ai_enabled', config('ai.enabled'));
```

---

## 🧪 Test de Validation

Pour vérifier qu'aucun fichier config n'appelle des facades/modèles:

```bash
# Chercher les usages problématiques
grep -r "Cache::" config/
grep -r "DB::" config/
grep -r "Setting::" config/
grep -r "::" config/ | grep -v "class\|namespace\|use"
```

**Résultat attendu:** Aucun résultat (ou seulement `use` statements)

---

## 📝 Checklist Code Review

Avant de merger une PR qui modifie `config/`:

- [ ] Aucun appel à `Model::find()`, `Model::get()`, etc.
- [ ] Aucun usage de facades (`Cache::`, `DB::`, `Log::`)
- [ ] Uniquement `env()` pour valeurs dynamiques
- [ ] Pas de requêtes HTTP ou services externes
- [ ] Tests passent (y compris `php artisan config:cache`)
- [ ] Documentation mise à jour si changement d'env variable

---

## 🔗 Ressources

- Laravel Config Docs: https://laravel.com/docs/11.x/configuration
- Environment Variables: https://laravel.com/docs/11.x/configuration#environment-configuration
- Service Providers: https://laravel.com/docs/11.x/providers

---

**Status:** ✅ Projet actuel conforme aux bonnes pratiques
**Prochaine révision:** À chaque ajout/modification de fichier config
