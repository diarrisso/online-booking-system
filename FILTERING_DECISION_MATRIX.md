# Matrice de Décision - Système de Filtrage et Recherche

Guide pour choisir la meilleure solution de filtrage/recherche pour votre application Laravel 12.

## Résumé Exécutif

| Solution | Cas d'Usage | Complexité | Coût |
|----------|-------------|------------|------|
| **SQL LIKE + Scopes** | < 1K enregistrements | ⭐ Très simple | Gratuit |
| **Spatie Query Builder** | 1K - 100K enregistrements | ⭐⭐ Simple | Gratuit |
| **Typesense** | > 100K enregistrements | ⭐⭐⭐ Moyen | Gratuit (auto-hébergé) |
| **Hybrid (Spatie + Typesense)** | Application complète | ⭐⭐⭐⭐ Avancé | Gratuit |

---

## Matrice de Décision

### 1. Taille de la Base de Données

| Nombre d'Enregistrements | Solution Recommandée | Performance Attendue |
|-------------------------|----------------------|---------------------|
| < 1,000 | SQL LIKE + Scopes | Très rapide (< 100ms) |
| 1,000 - 10,000 | Spatie Query Builder | Rapide (100-300ms) |
| 10,000 - 100,000 | Spatie QB + Indexes | Acceptable (300-800ms) |
| > 100,000 | Typesense | Excellent (< 50ms) |
| > 1,000,000 | Typesense + Sharding | Excellent (< 100ms) |

### 2. Type de Recherche

| Besoin | SQL LIKE | Spatie QB | Typesense |
|--------|----------|-----------|-----------|
| Recherche exacte | ✅ | ✅ | ✅ |
| Recherche partielle | ✅ | ✅ | ✅ |
| Tolérance aux fautes | ❌ | ❌ | ✅ |
| Recherche phonétique | ❌ | ❌ | ✅ |
| Recherche multi-langues | ⚠️ | ⚠️ | ✅ |
| Highlighting | ❌ | ❌ | ✅ |
| Synonymes | ❌ | ❌ | ✅ |
| Ranking par pertinence | ❌ | ❌ | ✅ |

### 3. Filtrage

| Fonctionnalité | SQL LIKE | Spatie QB | Typesense |
|----------------|----------|-----------|-----------|
| Filtres exacts | ✅ | ✅ | ✅ |
| Filtres partiels | ✅ | ✅ | ✅ |
| Filtres multiples | ✅ | ✅ | ✅ |
| Facettes dynamiques | ❌ | ❌ | ✅ |
| Filtres avec compteurs | ❌ | ❌ | ✅ |
| Plages de dates | ✅ | ✅ | ✅ |
| Géolocalisation | ❌ | ❌ | ✅ |

### 4. Performance

| Métrique | SQL LIKE | Spatie QB | Typesense |
|----------|----------|-----------|-----------|
| Temps recherche (10K) | ~500ms | ~200ms | ~5ms |
| Temps recherche (100K) | ~5s | ~1s | ~15ms |
| Temps recherche (1M) | ~50s | ~10s | ~50ms |
| Index automatique | ❌ | ❌ | ✅ |
| Optimisation auto | ❌ | ❌ | ✅ |

---

## Recommandations par Contexte

### Contexte 1: Petite Clinique (< 1,000 patients)

**Solution:** Spatie Query Builder seul

**Pourquoi:**
- ✅ Assez performant pour la volumétrie
- ✅ Pas d'infrastructure supplémentaire
- ✅ Simple à maintenir
- ✅ Gratuit

**Installation:**
```bash
composer require spatie/laravel-query-builder
```

**Code:**
```php
QueryBuilder::for(Patient::class)
    ->allowedFilters([
        AllowedFilter::custom('search', new SearchFilter([...])),
        AllowedFilter::exact('gender'),
    ])
    ->paginate(15);
```

**Coût annuel:** 0€

---

### Contexte 2: Clinique Moyenne (1,000 - 50,000 patients)

**Solution:** Spatie Query Builder + Indexes DB

**Pourquoi:**
- ✅ Performance acceptable
- ✅ Indexes DB améliorent drastiquement la recherche
- ✅ Pas de dépendance externe
- ✅ Coût minimal

**Optimisations:**
```php
// Migration
Schema::table('patients', function (Blueprint $table) {
    $table->fullText(['first_name', 'last_name', 'email']); // Laravel 12
    $table->index(['gender', 'blood_type']);
    $table->index('created_at');
});
```

**Code:**
```php
// Utiliser fulltext search MySQL
Patient::whereRaw(
    "MATCH(first_name, last_name, email) AGAINST(? IN BOOLEAN MODE)",
    [$search]
)->get();
```

**Coût annuel:** 0€

---

### Contexte 3: Grosse Clinique / Hôpital (> 50,000 patients)

**Solution:** Typesense + Spatie Query Builder

**Pourquoi:**
- ✅ Performance excellente même avec 1M+ enregistrements
- ✅ Tolérance aux fautes de frappe
- ✅ Facettes dynamiques pour filtres avancés
- ✅ Auto-hébergé (gratuit)

**Architecture:**
```
User Search → Typesense (full-text) → IDs
           ↓
IDs + Filters → Spatie QB → SQL → Results
```

**Installation:**
```bash
# Docker
docker run -d \
  -p 8108:8108 \
  -v /tmp/typesense-data:/data \
  typesense/typesense:27.1 \
  --data-dir=/data \
  --api-key=xyz

# Laravel
composer require laravel/scout typesense/typesense-php
```

**Code:**
```php
// Recherche Typesense
if ($search) {
    $ids = Patient::search($search)
        ->options(['num_typos' => 2])
        ->keys()
        ->all();

    $patients = QueryBuilder::for(Patient::class)
        ->whereIn('id', $ids)
        ->allowedFilters([...])
        ->paginate(15);
}
```

**Coût annuel:**
- Serveur dédié: ~50-100€/mois (VPS)
- Ou gratuit sur serveur existant

---

### Contexte 4: Réseau de Cliniques / SaaS Multi-tenant

**Solution:** Typesense Cloud ou Auto-hébergé

**Pourquoi:**
- ✅ Scalabilité horizontale
- ✅ Haute disponibilité
- ✅ Isolation par tenant
- ✅ Monitoring avancé

**Architecture:**
```
Tenant A → Typesense Collection A
Tenant B → Typesense Collection B
Tenant C → Typesense Collection C
```

**Coût annuel:**
- Typesense Cloud: ~200€/mois (managed)
- Auto-hébergé: ~100€/mois (VPS haute performance)

---

## Recommandation pour Votre Projet

### Données Actuelles (Estimation)

Selon votre git status, vous avez:
- ✅ Patients
- ✅ Appointments
- ✅ Doctors
- ✅ Medical Records
- ✅ Invoices

**Estimation volumétrie:**
- Patients: ?
- Rendez-vous: ?
- Factures: ?

### Solution Recommandée: **Spatie Query Builder** ⭐

**Phase 1 (Immédiat):**
```bash
# Installer Spatie Query Builder
composer require spatie/laravel-query-builder

# Créer les filtres réutilisables
php artisan make:class QueryFilters/SearchFilter
php artisan make:class QueryFilters/DateRangeFilter

# Ajouter les scopes aux modèles
# Patient::active(), hasInsurance(), etc.

# Refactoriser PatientController
# Refactoriser AppointmentController
```

**Phase 2 (Si croissance > 50K patients):**
```bash
# Ajouter Typesense
docker-compose up -d typesense
composer require laravel/scout typesense/typesense-php

# Configurer Scout
php artisan vendor:publish --provider="Laravel\Scout\ScoutServiceProvider"

# Indexer les données
php artisan scout:import "App\Models\Patient"
```

---

## Plan de Migration Détaillé

### Semaine 1: Préparation

**Jour 1-2: Audit**
```bash
# Compter les enregistrements
php artisan tinker
>>> Patient::count()
>>> Appointment::count()
>>> Invoice::count()

# Identifier les tables critiques
# Lister les filtres actuels
```

**Jour 3-5: Choix de la solution**
- Analyser la volumétrie
- Estimer la croissance (1 an, 3 ans, 5 ans)
- Choisir la stack (voir matrice ci-dessus)

### Semaine 2: Installation

**Option A: Spatie QB seul**
```bash
composer require spatie/laravel-query-builder

# Créer les fichiers
touch app/QueryFilters/SearchFilter.php
touch app/QueryFilters/DateRangeFilter.php
touch app/Traits/Filterable.php
```

**Option B: Spatie QB + Typesense**
```bash
# Spatie
composer require spatie/laravel-query-builder

# Typesense
docker-compose up -d typesense
composer require laravel/scout typesense/typesense-php
php artisan vendor:publish --provider="Laravel\Scout\ScoutServiceProvider"
```

### Semaine 3: Implémentation

**Jour 1-2: Models**
```php
// Ajouter scopes à Patient.php
public function scopeActive(Builder $query): Builder { ... }
public function scopeHasInsurance(Builder $query): Builder { ... }

// Ajouter scopes à Appointment.php
public function scopeToday(Builder $query): Builder { ... }
public function scopeUpcoming(Builder $query): Builder { ... }

// Si Typesense: ajouter Searchable trait
use Laravel\Scout\Searchable;
```

**Jour 3-4: Controllers**
```php
// Refactoriser PatientController
QueryBuilder::for(Patient::class)
    ->allowedFilters([...])
    ->paginate(15);

// Refactoriser AppointmentController
// Refactoriser InvoiceController
```

**Jour 5: Frontend**
```typescript
// Créer composable
useQueryFilters()

// Mettre à jour les pages Vue
Admin/Patients/Index.vue
Admin/Appointments/Index.vue
```

### Semaine 4: Tests et Déploiement

**Tests:**
```bash
# Tester les filtres
php artisan test --filter=PatientFilterTest

# Tester la recherche
php artisan test --filter=PatientSearchTest

# Performance testing
php artisan test --filter=PerformanceTest
```

**Déploiement:**
```bash
# Backup DB
php artisan backup:run

# Déployer sur staging
git push staging main

# Tester en staging
# Déployer en production si OK
```

---

## Checklist de Migration

### Avant

- [ ] Audit de la volumétrie actuelle
- [ ] Estimation de la croissance future
- [ ] Choix de la solution (SQL / Spatie / Typesense)
- [ ] Backup de la base de données
- [ ] Tests de performance actuels (baseline)

### Pendant

- [ ] Installation des packages
- [ ] Création des filtres réutilisables
- [ ] Ajout des scopes aux modèles
- [ ] Refactorisation des controllers (1 par jour)
- [ ] Mise à jour du frontend
- [ ] Tests unitaires des filtres
- [ ] Tests d'intégration

### Après

- [ ] Tests de performance (comparaison)
- [ ] Documentation technique
- [ ] Formation de l'équipe
- [ ] Monitoring des performances
- [ ] Optimisations si nécessaire

---

## Métriques de Succès

### Performance

| Métrique | Avant | Objectif | Mesure Réelle |
|----------|-------|----------|---------------|
| Recherche (10K) | 500ms | < 200ms | ___ ms |
| Recherche (100K) | 5s | < 500ms | ___ ms |
| Filtres multiples | 1s | < 300ms | ___ ms |
| Page load | 2s | < 1s | ___ s |

### Code Quality

| Métrique | Avant | Objectif | Mesure Réelle |
|----------|-------|----------|---------------|
| Duplication code | High | Low | ___ % |
| Tests coverage | 28% | 60% | ___ % |
| Controllers LOC | ~80 | ~40 | ___ lines |
| Maintenabilité | C | A | ___ |

---

## FAQ

**Q: Dois-je migrer tous les controllers en une fois ?**
R: Non, migrez progressivement (1-2 controllers par semaine).

**Q: Spatie QB ralentit-il les requêtes ?**
R: Non, c'est un wrapper au-dessus d'Eloquent. Impact négligeable (< 5ms).

**Q: Typesense nécessite-t-il un serveur dédié ?**
R: Pour < 100K enregistrements, il peut tourner sur le même serveur que l'application.

**Q: Comment gérer les mises à jour Typesense ?**
R: Laravel Scout synchronise automatiquement via les events Eloquent.

**Q: Peut-on combiner SQL LIKE et Typesense ?**
R: Oui, utilisez Typesense pour la recherche, SQL pour les filtres exacts.

---

## Conclusion

### Décision Simplifiée

```
Si (patients < 10,000) {
    → Spatie Query Builder seul
}
Sinon Si (patients < 100,000 ET pas de typo tolerance nécessaire) {
    → Spatie Query Builder + DB Indexes
}
Sinon {
    → Typesense + Spatie Query Builder (hybrid)
}
```

### Next Steps

1. ✅ Compter vos enregistrements actuels
2. ✅ Choisir la solution adaptée
3. ✅ Lire le guide correspondant:
   - `FILTERING_GUIDE.md` (Spatie QB)
   - `TYPESENSE_INTEGRATION_GUIDE.md` (Typesense)
   - `REFACTORING_EXAMPLE.md` (Migration code)
4. ✅ Commencer la migration progressive
5. ✅ Mesurer les performances
6. ✅ Optimiser si nécessaire

---

**Besoin d'aide pour choisir ?**

Répondez à ces questions:
1. Combien de patients avez-vous actuellement ? ___
2. Combien prévoyez-vous dans 1 an ? ___
3. Les utilisateurs font-ils souvent des fautes de frappe ? Oui/Non
4. Avez-vous un serveur disponible pour Typesense ? Oui/Non
5. Budget serveur mensuel accepté ? ___€

Selon vos réponses, je recommande: _______________
