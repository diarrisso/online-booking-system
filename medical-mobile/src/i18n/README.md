# i18n - Internationalisation de l'Application Mobile

## 📂 Structure

```
src/i18n/
├── index.ts          # Configuration i18next
├── locales/
│   ├── fr.json       # Traductions françaises
│   ├── en.json       # Traductions anglaises
│   └── de.json       # Traductions allemandes
└── README.md         # Ce fichier
```

## 🌍 Langues Supportées

| Langue | Code | Statut | Complétude |
|--------|------|--------|-----------|
| Français | `fr` | ✅ Actif | 100% |
| Anglais | `en` | ✅ Actif | 100% |
| Allemand | `de` | ✅ Actif | 100% |

## 🔧 Configuration

### Bibliothèques Utilisées
- **i18next** - Framework d'internationalisation
- **react-i18next** - Intégration React
- **expo-localization** - Détection locale du système

### Initialisation

Le système i18n est initialisé dans `index.ts` avec:
- Détection automatique de la langue système
- Fallback sur anglais si langue non supportée
- Persistance AsyncStorage de la préférence utilisateur
- Interpolation de paramètres activée

## 📝 Utilisation

### Dans un Composant

```typescript
import { useTranslation } from 'react-i18next';

export default function MyComponent() {
  const { t, i18n } = useTranslation();

  return (
    <View>
      <Text>{t('common.loading')}</Text>
      <Text>Current language: {i18n.language}</Text>
    </View>
  );
}
```

### Changer la Langue

```typescript
import i18n from '../i18n';

// Changer la langue
await i18n.changeLanguage('de'); // 'fr' | 'en' | 'de'

// Obtenir la langue actuelle
const currentLanguage = i18n.language;
```

## 🗂️ Organisation des Traductions

### Structure des Fichiers JSON

```json
{
  "common": { ... },          // Actions générales (save, cancel, etc.)
  "auth": { ... },            // Authentification
  "appointments": { ... },    // Rendez-vous
  "documents": { ... },       // Documents médicaux
  "profile": { ... },         // Profil utilisateur
  "settings": { ... },        // Paramètres
  "notifications": { ... },   // Notifications
  "biometric": { ... },       // Authentification biométrique
  "password": { ... },        // Gestion mot de passe
  "errors": { ... }           // Messages d'erreur
}
```

### Conventions de Nommage

✅ **Bonnes pratiques:**
- Utiliser `camelCase` pour les clés
- Être descriptif et spécifique
- Grouper par fonctionnalité

❌ **À éviter:**
- `snake_case` ou `kebab-case`
- Noms génériques (text1, text2)
- UPPERCASE sans raison

## 🔍 Rechercher une Traduction

### Par clé
```bash
# Dans medical-mobile/
grep -r "myKey" src/i18n/locales/
```

### Par valeur (texte)
```bash
# Dans medical-mobile/
grep -r "Mot de passe" src/i18n/locales/
```

## ➕ Ajouter une Nouvelle Traduction

### Étapes:

1. **Ajouter dans `fr.json`:**
```json
{
  "mySection": {
    "myKey": "Mon texte en français"
  }
}
```

2. **Traduire dans `en.json`:**
```json
{
  "mySection": {
    "myKey": "My text in English"
  }
}
```

3. **Traduire dans `de.json`:**
```json
{
  "mySection": {
    "myKey": "Mein Text auf Deutsch"
  }
}
```

4. **Utiliser dans le code:**
```typescript
<Text>{t('mySection.myKey')}</Text>
```

## 🎨 Fonctionnalités Avancées

### Paramètres

```typescript
// Traduction
"welcome": "Bienvenue {{name}}"

// Utilisation
t('welcome', { name: 'Jean' })
// Résultat: "Bienvenue Jean"
```

### Pluralisation

```json
{
  "items": "{{count}} élément",
  "items_plural": "{{count}} éléments"
}
```

```typescript
t('items', { count: 1 }) // "1 élément"
t('items', { count: 5 }) // "5 éléments"
```

### Formatage des Dates

```typescript
const { i18n } = useTranslation();

const formatDate = (dateString: string): string => {
  const date = new Date(dateString);
  return date.toLocaleDateString(i18n.language, {
    weekday: 'long',
    day: 'numeric',
    month: 'long',
    year: 'numeric',
  });
};
```

## 📊 Statistiques

| Métrique | Valeur |
|----------|--------|
| Clés par langue | ~200+ |
| Sections | 10 |
| Composants migrés | 2/14 |
| Couverture | ~15% |

## 🔗 Cohérence avec Backend Laravel

Les traductions mobiles sont alignées avec le backend Laravel:

| Terme FR | EN | DE | Backend |
|----------|----|----|---------|
| Ordonnance | Prescription | Rezept | ✅ `/lang/{locale}/ui.php` |
| Certificat | Certificate | Attest | ✅ `/lang/{locale}/ui.php` |
| Rendez-vous | Appointment | Termin | ✅ `/lang/{locale}/ui.php` |
| Facture | Invoice | Rechnung | ✅ `/lang/{locale}/ui.php` |

## 📚 Documentation Complète

Pour plus d'informations:
- **Guide Complet:** `/medical-mobile/I18N_IMPLEMENTATION_COMPLETE.md`
- **Guide Rapide:** `/medical-mobile/I18N_QUICK_GUIDE.md`
- **Exemples de Code:** `/medical-mobile/I18N_CODE_EXAMPLES.md`
- **Statut Global:** `/MOBILE_I18N_STATUS_25OCT.md`

## 🛠️ Outils

### Script de Détection de Textes en Dur
```bash
cd medical-mobile
./scripts/find-hardcoded-text.sh
```

## 🐛 Debugging

### La traduction ne s'affiche pas

1. Vérifier que la clé existe dans tous les fichiers (fr/en/de)
2. Vérifier la syntaxe JSON (pas de virgules en trop)
3. Console.log pour debug:
   ```typescript
   console.log(t('myKey')); // Affiche la traduction ou la clé si manquante
   console.log(i18n.language); // Affiche 'fr', 'en' ou 'de'
   ```
4. Recharger l'application (secouer + Reload dans Expo)

## ⚠️ Important

### Ne PAS modifier directement les fichiers de traduction pendant l'exécution
Les changements ne seront pas pris en compte sans redémarrage de l'app.

### Toujours maintenir les 3 fichiers synchronisés
Chaque clé doit exister dans fr.json, en.json ET de.json.

### Tester dans les 3 langues
Avant de valider, tester chaque écran dans FR, EN et DE.

---

**Dernière mise à jour:** 25 Octobre 2025
**Mainteneur:** Équipe Dev Mobile
**Questions:** #dev-mobile ou voir documentation complète
