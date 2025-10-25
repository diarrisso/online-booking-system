# Guide Rapide i18n - Application Mobile

## 🚀 Démarrage Rapide

### Importer le hook dans votre composant

```typescript
import { useTranslation } from 'react-i18next';

export default function MyScreen() {
  const { t, i18n } = useTranslation();

  return (
    <View>
      <Text>{t('common.loading')}</Text>
    </View>
  );
}
```

---

## 📖 Exemples Communs

### 1. Texte simple

```typescript
// ❌ AVANT (en dur)
<Text>Bonjour</Text>

// ✅ APRÈS (traduit)
<Text>{t('common.hello')}</Text>
```

### 2. Texte avec paramètre

```typescript
// ❌ AVANT
<Text>Mot de passe (min. 8 caractères)</Text>

// ✅ APRÈS
<Text>{t('auth.passwordMinLengthWith', { count: 8 })}</Text>
```

Fichier de traduction:
```json
{
  "auth": {
    "passwordMinLengthWith": "Mot de passe * (min. {{count}} caractères)"
  }
}
```

### 3. Placeholder de formulaire

```typescript
// ❌ AVANT
<TextInput placeholder="votre.email@exemple.com" />

// ✅ APRÈS
<TextInput placeholder={t('auth.emailPlaceholder')} />
```

### 4. Alert / Messages

```typescript
// ❌ AVANT
Alert.alert('Erreur', 'Veuillez remplir tous les champs');

// ✅ APRÈS
Alert.alert(t('common.error'), t('auth.fillAllFields'));
```

### 5. Statut dynamique

```typescript
// ❌ AVANT
const statusLabels = {
  pending: 'En attente',
  confirmed: 'Confirmé'
};

// ✅ APRÈS
const getStatusLabel = (status: string) => {
  return t(`appointments.status.${status}`);
};

// Utilisation:
<Text>{getStatusLabel(item.status)}</Text>
```

### 6. Formatage de date selon la locale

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

// Résultat:
// FR: "vendredi 25 octobre 2025"
// EN: "Friday, October 25, 2025"
// DE: "Freitag, 25. Oktober 2025"
```

---

## 🗂️ Structure des Clés de Traduction

### Localisation des fichiers:
- `medical-mobile/src/i18n/locales/fr.json`
- `medical-mobile/src/i18n/locales/en.json`
- `medical-mobile/src/i18n/locales/de.json`

### Organisation hiérarchique:

```json
{
  "common": { ... },         // Boutons généraux, actions communes
  "auth": { ... },           // Connexion, inscription, mot de passe
  "appointments": { ... },   // Rendez-vous
  "documents": { ... },      // Documents médicaux
  "profile": { ... },        // Profil utilisateur
  "settings": { ... },       // Paramètres
  "errors": { ... }          // Messages d'erreur
}
```

---

## ✅ Checklist Migration d'un Composant

### Avant de commencer:
- [ ] Lire le fichier de traduction existant (`fr.json`, `en.json`, `de.json`)
- [ ] Identifier tous les textes en dur dans le composant

### Étapes:

1. **Importer le hook**
```typescript
import { useTranslation } from 'react-i18next';

const { t, i18n } = useTranslation();
```

2. **Vérifier si les clés existent déjà**
- Chercher dans `fr.json`, `en.json`, `de.json`
- Si la clé n'existe pas, l'ajouter (voir section suivante)

3. **Remplacer les textes en dur**
```typescript
// Avant
<Text>Mon texte</Text>

// Après
<Text>{t('section.myKey')}</Text>
```

4. **Tester dans les 3 langues**
- Lancer l'app
- Aller dans Settings > Language
- Changer entre FR, EN, DE
- Vérifier que tous les textes changent

---

## ➕ Ajouter une Nouvelle Traduction

### Étape 1: Ajouter dans `fr.json`

```json
{
  "myFeature": {
    "title": "Mon Nouveau Titre",
    "description": "Description de ma fonctionnalité",
    "action": "Cliquez ici"
  }
}
```

### Étape 2: Traduire dans `en.json`

```json
{
  "myFeature": {
    "title": "My New Title",
    "description": "Description of my feature",
    "action": "Click here"
  }
}
```

### Étape 3: Traduire dans `de.json`

```json
{
  "myFeature": {
    "title": "Mein Neuer Titel",
    "description": "Beschreibung meiner Funktion",
    "action": "Hier klicken"
  }
}
```

### Étape 4: Utiliser dans le composant

```typescript
<Text>{t('myFeature.title')}</Text>
<Text>{t('myFeature.description')}</Text>
<Button title={t('myFeature.action')} />
```

---

## 🌍 Changer la Langue

### Dans l'interface utilisateur:
1. Aller dans **Settings** > **Language**
2. Sélectionner **Français**, **English** ou **Deutsch**
3. L'application se met à jour immédiatement

### Programmatiquement:

```typescript
import i18n from '../i18n';

// Changer la langue
await i18n.changeLanguage('de'); // 'fr' | 'en' | 'de'

// Obtenir la langue actuelle
const currentLanguage = i18n.language; // 'fr', 'en', ou 'de'
```

---

## 🔍 Rechercher les Textes en Dur

### Commande bash pour trouver les textes en dur:

```bash
# Dans le dossier medical-mobile/
grep -r "Text.*>" src/screens/ | grep -v "t('" | grep -v "styles"
```

Cette commande affichera les composants `<Text>` qui ne utilisent pas encore `t()`.

---

## 🎨 Conventions de Nommage

### ✅ Bonnes pratiques:

```json
{
  "auth": {
    "loginTitle": "...",        // camelCase
    "emailPlaceholder": "...",  // descriptif
    "passwordMinLength": "..."
  }
}
```

### ❌ À éviter:

```json
{
  "auth": {
    "login_title": "...",       // Éviter snake_case
    "text1": "...",             // Pas descriptif
    "EMAIL": "..."              // Éviter UPPERCASE
  }
}
```

---

## 📱 Termes Médicaux Clés

### Utiliser TOUJOURS ces traductions cohérentes:

| Français | Anglais | Allemand | Clé JSON |
|----------|---------|----------|----------|
| Ordonnance | Prescription | Rezept | `documents.typePrescription` |
| Certificat | Certificate | Attest | `documents.typeCertificate` |
| Rendez-vous | Appointment | Termin | `appointments.title` |
| Facture | Invoice | Rechnung | `documents.typeInvoice` |
| Consultation | Consultation | Konsultation | - |
| Dossier médical | Medical Record | Krankenakte | - |

---

## 🐛 Debugging

### La traduction ne s'affiche pas:

1. **Vérifier que la clé existe:**
```typescript
console.log(t('auth.loginTitle')); // Affiche le texte ou la clé si manquante
```

2. **Vérifier la langue actuelle:**
```typescript
console.log(i18n.language); // 'fr', 'en', ou 'de'
```

3. **Vérifier la syntaxe JSON:**
- Ouvrir `fr.json`, `en.json`, `de.json`
- Vérifier qu'il n'y a pas d'erreur de syntaxe
- Utiliser un validateur JSON en ligne si nécessaire

4. **Recharger l'application:**
- Parfois un redémarrage est nécessaire après modification des fichiers de traduction
- Dans Expo: secouer le téléphone > Reload

---

## 📚 Ressources Utiles

### Documentation:
- **i18next:** https://www.i18next.com/
- **react-i18next:** https://react.i18next.com/

### Fichiers de référence:
- **Composants corrigés:**
  - `medical-mobile/src/screens/auth/RegisterScreen.tsx`
  - `medical-mobile/src/screens/appointments/AppointmentsScreen.tsx`
  - `medical-mobile/src/screens/settings/LanguageSettingsScreen.tsx`

- **Traductions complètes:**
  - `medical-mobile/src/i18n/locales/fr.json`
  - `medical-mobile/src/i18n/locales/en.json`
  - `medical-mobile/src/i18n/locales/de.json`

---

## 💡 Astuces Rapides

### 1. Utiliser l'autocomplétion TypeScript:
Le fichier `fr.json` sert de référence. Utiliser les mêmes clés dans `en.json` et `de.json`.

### 2. Tester rapidement une traduction:
```typescript
// Dans n'importe quel composant
console.log(t('auth.loginTitle')); // Affiche: "Cabinet Médical" (si FR)
```

### 3. Paramètres multiples:
```json
{
  "message": "Bonjour {{name}}, vous avez {{count}} messages"
}
```
```typescript
t('message', { name: 'Jean', count: 5 })
// Résultat: "Bonjour Jean, vous avez 5 messages"
```

### 4. Pluralisation:
```json
{
  "items": "{{count}} article",
  "items_plural": "{{count}} articles"
}
```
```typescript
t('items', { count: 1 }) // "1 article"
t('items', { count: 5 }) // "5 articles"
```

---

## ✅ Prochaines Actions

### Composants prioritaires à migrer:
1. ✅ RegisterScreen - **FAIT**
2. ✅ AppointmentsScreen - **FAIT**
3. 🔲 LoginScreen
4. 🔲 ProfileScreen
5. 🔲 EditProfileScreen
6. 🔲 DocumentsScreen
7. 🔲 ChangePasswordScreen

### Comment contribuer:
1. Choisir un composant dans la liste ci-dessus
2. Suivre la **Checklist Migration** de ce guide
3. Tester dans les 3 langues
4. Créer une pull request

---

**Aide supplémentaire:** Voir `I18N_IMPLEMENTATION_COMPLETE.md` pour le rapport détaillé.

**Contact:** Équipe Dev / Canal Slack #dev-mobile
