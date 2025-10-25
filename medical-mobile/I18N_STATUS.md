# État de l'Internationalisation (i18n)

## ✅ Infrastructure Configurée

L'infrastructure de traduction est **complètement configurée** :

1. **Librairie:** `i18next` + `react-i18next` ✅
2. **Configuration:** `src/i18n/index.ts` ✅
3. **Fichiers de traduction:**
   - `src/i18n/locales/fr.json` ✅
   - `src/i18n/locales/de.json` ✅
   - `src/i18n/locales/en.json` ✅
4. **Initialisation:** `App.tsx` ligne 7 ✅
5. **Stockage:** AsyncStorage (`@medical_cabinet:language`) ✅

## ❌ Problème: Texte en Dur dans les Composants

Les écrans React Native utilisent du **texte français en dur** au lieu d'utiliser les clés de traduction i18n.

### Exemple du problème

**ProfileScreen.tsx (ligne 88):**
```tsx
❌ <Text style={styles.cardTitle}>Informations personnelles</Text>
```

**Devrait être:**
```tsx
✅ const { t } = useTranslation();
✅ <Text style={styles.cardTitle}>{t('profile.personalInfo')}</Text>
```

## 📊 Fichiers à Internationaliser

### Écrans Principaux
1. **LoginScreen.tsx** - Texte connexion
2. **RegisterScreen.tsx** - Texte inscription
3. **AppointmentsScreen.tsx** - Texte rendez-vous
4. **DocumentsScreen.tsx** - Texte documents
5. **ProfileScreen.tsx** - Texte profil
6. **SettingsScreen.tsx** - Texte paramètres

### Composants
7. **Navigation tabs** - Labels onglets
8. **Boutons communs** - Actions (Annuler, Confirmer, etc.)
9. **Messages d'erreur** - Validations

## 🔧 Comment Ajouter la Traduction

### Étape 1: Importer useTranslation

```typescript
import { useTranslation } from 'react-i18next';

export default function MonEcran() {
  const { t } = useTranslation();

  return (
    <Text>{t('welcome.title')}</Text>
  );
}
```

### Étape 2: Ajouter les clés dans les fichiers JSON

**fr.json:**
```json
{
  "welcome": {
    "title": "Bienvenue",
    "subtitle": "Gérez vos rendez-vous facilement"
  }
}
```

**en.json:**
```json
{
  "welcome": {
    "title": "Welcome",
    "subtitle": "Manage your appointments easily"
  }
}
```

**de.json:**
```json
{
  "welcome": {
    "title": "Willkommen",
    "subtitle": "Verwalten Sie Ihre Termine einfach"
  }
}
```

### Étape 3: Utiliser les traductions

```tsx
<Text style={styles.title}>{t('welcome.title')}</Text>
<Text style={styles.subtitle}>{t('welcome.subtitle')}</Text>
```

## 🎯 Exemple Complet: ProfileScreen

### Avant (Texte en dur)

```tsx
export default function ProfileScreen() {
  return (
    <View>
      <Text>Informations personnelles</Text>
      <Text>Prénom :</Text>
      <Text>Nom :</Text>
      <TouchableOpacity onPress={handleLogout}>
        <Text>Se déconnecter</Text>
      </TouchableOpacity>
    </View>
  );
}
```

### Après (Avec i18n)

```tsx
import { useTranslation } from 'react-i18next';

export default function ProfileScreen() {
  const { t } = useTranslation();

  return (
    <View>
      <Text>{t('profile.personalInfo')}</Text>
      <Text>{t('profile.firstName')} :</Text>
      <Text>{t('profile.lastName')} :</Text>
      <TouchableOpacity onPress={handleLogout}>
        <Text>{t('profile.logout')}</Text>
      </TouchableOpacity>
    </View>
  );
}
```

**fr.json:**
```json
{
  "profile": {
    "personalInfo": "Informations personnelles",
    "firstName": "Prénom",
    "lastName": "Nom",
    "logout": "Se déconnecter"
  }
}
```

## 📱 Changement de Langue

### Via Settings Screen

```typescript
import { useTranslation } from 'react-i18next';

export default function LanguageSettings() {
  const { i18n } = useTranslation();

  const changeLanguage = (lang: 'fr' | 'en' | 'de') => {
    i18n.changeLanguage(lang);
  };

  return (
    <View>
      <TouchableOpacity onPress={() => changeLanguage('fr')}>
        <Text>Français</Text>
      </TouchableOpacity>
      <TouchableOpacity onPress={() => changeLanguage('en')}>
        <Text>English</Text>
      </TouchableOpacity>
      <TouchableOpacity onPress={() => changeLanguage('de')}>
        <Text>Deutsch</Text>
      </TouchableOpacity>
    </View>
  );
}
```

## 🚀 Plan d'Action Recommandé

### Option 1: MVP en Français Uniquement
**Pour le test web actuel:**
- ✅ Laisser le texte en français
- ✅ Infrastructure i18n reste en place
- ⏳ Internationaliser plus tard pour mobile complet

**Avantages:**
- Plus rapide pour tests MVP
- Fonctionnel immédiatement
- Infrastructure déjà prête

### Option 2: Internationaliser les Écrans Clés
**Priorité 1 (Critique):**
1. LoginScreen - 10 min
2. RegisterScreen - 10 min
3. ProfileScreen - 15 min

**Priorité 2 (Important):**
4. AppointmentsScreen - 20 min
5. DocumentsScreen - 15 min

**Priorité 3 (Nice-to-have):**
6. Navigation tabs - 5 min
7. SettingsScreen - 10 min

**Temps total estimé:** ~1h30

## 📝 Clés de Traduction Suggérées

Voici une structure de clés recommandée pour les fichiers JSON :

```json
{
  "common": {
    "cancel": "Annuler",
    "confirm": "Confirmer",
    "save": "Enregistrer",
    "delete": "Supprimer",
    "edit": "Modifier",
    "loading": "Chargement...",
    "error": "Erreur",
    "success": "Succès"
  },
  "auth": {
    "login": "Connexion",
    "register": "Inscription",
    "logout": "Déconnexion",
    "email": "Email",
    "password": "Mot de passe",
    "confirmPassword": "Confirmer le mot de passe"
  },
  "profile": {
    "title": "Profil",
    "personalInfo": "Informations personnelles",
    "firstName": "Prénom",
    "lastName": "Nom",
    "phone": "Téléphone",
    "address": "Adresse"
  },
  "appointments": {
    "title": "Rendez-vous",
    "upcoming": "À venir",
    "past": "Passés",
    "book": "Prendre un rendez-vous"
  },
  "documents": {
    "title": "Documents",
    "prescriptions": "Ordonnances",
    "certificates": "Certificats",
    "invoices": "Factures"
  }
}
```

## ✅ Recommandation Finale

**Pour votre test web actuel:**

1. **Logout:** ✅ **FIXÉ** (utilise Platform.OS)
2. **Traduction:** ⏳ **OPTIONNEL** pour test MVP

**Si vous voulez tester le changement de langue:**
- Implémenter juste ProfileScreen (~15 min)
- Ajouter sélecteur de langue dans Settings
- Tester FR → EN → DE

**Si vous voulez juste tester les fonctionnalités:**
- Laisser en français
- Se concentrer sur tester login/logout/appointments/documents

---

**Prochaine étape:** Recharger le navigateur (Ctrl+Shift+R) et tester le logout!

**Date:** 24 Octobre 2025
