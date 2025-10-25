# Exemples de Code i18n - React Native Mobile

Ce document contient des exemples pratiques de migration de composants vers i18n.

---

## 📝 Template de Base

### Avant (sans i18n)

```typescript
import React, { useState } from 'react';
import { View, Text, Button, Alert } from 'react-native';

export default function MyScreen() {
  const handlePress = () => {
    Alert.alert('Succès', 'Opération réussie !');
  };

  return (
    <View>
      <Text>Bienvenue</Text>
      <Text>Ceci est mon application</Text>
      <Button title="Cliquer ici" onPress={handlePress} />
    </View>
  );
}
```

### Après (avec i18n)

```typescript
import React, { useState } from 'react';
import { View, Text, Button, Alert } from 'react-native';
import { useTranslation } from 'react-i18next';

export default function MyScreen() {
  const { t } = useTranslation();

  const handlePress = () => {
    Alert.alert(t('common.success'), t('myScreen.successMessage'));
  };

  return (
    <View>
      <Text>{t('myScreen.welcome')}</Text>
      <Text>{t('myScreen.description')}</Text>
      <Button title={t('myScreen.buttonText')} onPress={handlePress} />
    </View>
  );
}
```

**Fichiers de traduction:**

```json
// fr.json
{
  "common": {
    "success": "Succès"
  },
  "myScreen": {
    "welcome": "Bienvenue",
    "description": "Ceci est mon application",
    "buttonText": "Cliquer ici",
    "successMessage": "Opération réussie !"
  }
}

// en.json
{
  "common": {
    "success": "Success"
  },
  "myScreen": {
    "welcome": "Welcome",
    "description": "This is my application",
    "buttonText": "Click here",
    "successMessage": "Operation successful!"
  }
}

// de.json
{
  "common": {
    "success": "Erfolg"
  },
  "myScreen": {
    "welcome": "Willkommen",
    "description": "Das ist meine Anwendung",
    "buttonText": "Hier klicken",
    "successMessage": "Operation erfolgreich!"
  }
}
```

---

## 🔐 Exemple: LoginScreen

### Avant

```typescript
export default function LoginScreen({ navigation }: Props) {
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');

  const handleLogin = async () => {
    if (!email || !password) {
      Alert.alert('Erreur', 'Veuillez remplir tous les champs');
      return;
    }

    try {
      // ... login logic
      Alert.alert('Succès', 'Connexion réussie !');
    } catch (error) {
      Alert.alert('Erreur', 'Identifiants incorrects');
    }
  };

  return (
    <View>
      <Text style={styles.title}>Connexion</Text>
      <TextInput placeholder="Email" value={email} onChangeText={setEmail} />
      <TextInput placeholder="Mot de passe" value={password} onChangeText={setPassword} secureTextEntry />
      <Button title="Se connecter" onPress={handleLogin} />
      <TouchableOpacity onPress={() => navigation.navigate('Register')}>
        <Text>Pas de compte ? S'inscrire</Text>
      </TouchableOpacity>
    </View>
  );
}
```

### Après

```typescript
import { useTranslation } from 'react-i18next';

export default function LoginScreen({ navigation }: Props) {
  const { t } = useTranslation();
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');

  const handleLogin = async () => {
    if (!email || !password) {
      Alert.alert(t('common.error'), t('auth.fillAllFields'));
      return;
    }

    try {
      // ... login logic
      Alert.alert(t('common.success'), t('auth.loginSuccess'));
    } catch (error) {
      Alert.alert(t('common.error'), t('auth.invalidCredentials'));
    }
  };

  return (
    <View>
      <Text style={styles.title}>{t('auth.loginTitle')}</Text>
      <TextInput
        placeholder={t('auth.emailPlaceholder')}
        value={email}
        onChangeText={setEmail}
      />
      <TextInput
        placeholder={t('auth.password')}
        value={password}
        onChangeText={setPassword}
        secureTextEntry
      />
      <Button title={t('auth.signIn')} onPress={handleLogin} />
      <TouchableOpacity onPress={() => navigation.navigate('Register')}>
        <Text>{t('auth.noAccount')} {t('auth.signUp')}</Text>
      </TouchableOpacity>
    </View>
  );
}
```

**Traductions supplémentaires nécessaires:**

```json
// fr.json
{
  "auth": {
    "invalidCredentials": "Identifiants incorrects"
  }
}

// en.json
{
  "auth": {
    "invalidCredentials": "Invalid credentials"
  }
}

// de.json
{
  "auth": {
    "invalidCredentials": "Ungültige Anmeldedaten"
  }
}
```

---

## 👤 Exemple: ProfileScreen

### Avant

```typescript
export default function ProfileScreen() {
  const patient = usePatientStore((state) => state.patient);

  return (
    <View>
      <Text style={styles.sectionTitle}>Informations personnelles</Text>
      <View>
        <Text style={styles.label}>Nom complet</Text>
        <Text>{patient?.first_name} {patient?.last_name}</Text>
      </View>
      <View>
        <Text style={styles.label}>Email</Text>
        <Text>{patient?.email || 'Non renseigné'}</Text>
      </View>
      <View>
        <Text style={styles.label}>Téléphone</Text>
        <Text>{patient?.phone || 'Non renseigné'}</Text>
      </View>
      <Button title="Modifier mon profil" onPress={handleEdit} />
    </View>
  );
}
```

### Après

```typescript
import { useTranslation } from 'react-i18next';

export default function ProfileScreen() {
  const { t } = useTranslation();
  const patient = usePatientStore((state) => state.patient);

  return (
    <View>
      <Text style={styles.sectionTitle}>{t('profile.personalInfo')}</Text>
      <View>
        <Text style={styles.label}>{t('profile.fullName')}</Text>
        <Text>{patient?.first_name} {patient?.last_name}</Text>
      </View>
      <View>
        <Text style={styles.label}>{t('auth.email')}</Text>
        <Text>{patient?.email || t('profile.notProvided')}</Text>
      </View>
      <View>
        <Text style={styles.label}>{t('profile.phone')}</Text>
        <Text>{patient?.phone || t('profile.notProvided')}</Text>
      </View>
      <Button title={t('profile.editProfile')} onPress={handleEdit} />
    </View>
  );
}
```

**Traductions (déjà présentes dans les fichiers):**

```json
{
  "profile": {
    "personalInfo": "Informations personnelles",
    "fullName": "Nom complet",
    "phone": "Téléphone",
    "notProvided": "Non renseigné",
    "editProfile": "Modifier mon profil"
  }
}
```

---

## 📄 Exemple: DocumentsScreen avec Statuts Dynamiques

### Avant

```typescript
export default function DocumentsScreen() {
  const documents = useDocumentStore((state) => state.documents);

  const getTypeLabel = (type: string) => {
    const labels = {
      prescription: 'Ordonnance',
      certificate: 'Certificat',
      invoice: 'Facture',
      result: 'Résultats',
      other: 'Autre',
    };
    return labels[type] || type;
  };

  return (
    <View>
      <Text style={styles.title}>Mes Documents</Text>
      {documents.length === 0 ? (
        <Text>Aucun document disponible</Text>
      ) : (
        <FlatList
          data={documents}
          renderItem={({ item }) => (
            <View>
              <Text>{item.title}</Text>
              <Text>Type: {getTypeLabel(item.type)}</Text>
            </View>
          )}
        />
      )}
    </View>
  );
}
```

### Après

```typescript
import { useTranslation } from 'react-i18next';

export default function DocumentsScreen() {
  const { t } = useTranslation();
  const documents = useDocumentStore((state) => state.documents);

  const getTypeLabel = (type: string) => {
    const typeKey = `documents.type${type.charAt(0).toUpperCase() + type.slice(1)}`;
    return t(typeKey);
  };

  return (
    <View>
      <Text style={styles.title}>{t('documents.title')}</Text>
      {documents.length === 0 ? (
        <View>
          <Text>{t('documents.noDocuments')}</Text>
          <Text>{t('documents.noDocumentsMessage')}</Text>
        </View>
      ) : (
        <FlatList
          data={documents}
          renderItem={({ item }) => (
            <View>
              <Text>{item.title}</Text>
              <Text>{t('documents.documentType')}: {getTypeLabel(item.type)}</Text>
            </View>
          )}
        />
      )}
    </View>
  );
}
```

**Traductions supplémentaires nécessaires:**

```json
// fr.json
{
  "documents": {
    "documentType": "Type",
    "noDocumentsMessage": "Vous n'avez aucun document médical pour le moment"
  }
}

// en.json
{
  "documents": {
    "documentType": "Type",
    "noDocumentsMessage": "You have no medical documents at the moment"
  }
}

// de.json
{
  "documents": {
    "documentType": "Typ",
    "noDocumentsMessage": "Sie haben derzeit keine medizinischen Dokumente"
  }
}
```

---

## 📅 Exemple: Formatage de Dates selon Locale

### Code

```typescript
import { useTranslation } from 'react-i18next';

export default function AppointmentCard({ appointment }: Props) {
  const { t, i18n } = useTranslation();

  // Format court: 25/10/2025
  const formatShortDate = (dateString: string): string => {
    const date = new Date(dateString);
    return date.toLocaleDateString(i18n.language);
  };

  // Format long: vendredi 25 octobre 2025
  const formatLongDate = (dateString: string): string => {
    const date = new Date(dateString);
    return date.toLocaleDateString(i18n.language, {
      weekday: 'long',
      day: 'numeric',
      month: 'long',
      year: 'numeric',
    });
  };

  // Format avec heure: 25/10/2025 à 14:30
  const formatDateTime = (dateString: string, timeString: string): string => {
    return `${formatShortDate(dateString)} ${t('common.at')} ${timeString}`;
  };

  return (
    <View>
      <Text>{formatLongDate(appointment.date)}</Text>
      <Text>{formatDateTime(appointment.date, appointment.time)}</Text>
    </View>
  );
}
```

**Résultats selon la locale:**

| Locale | Format Court | Format Long | Format Complet |
|--------|--------------|-------------|----------------|
| FR | 25/10/2025 | vendredi 25 octobre 2025 | 25/10/2025 à 14:30 |
| EN | 10/25/2025 | Friday, October 25, 2025 | 10/25/2025 at 2:30 PM |
| DE | 25.10.2025 | Freitag, 25. Oktober 2025 | 25.10.2025 um 14:30 |

---

## ⚠️ Exemple: Gestion des Erreurs Multilingues

### Code

```typescript
import { useTranslation } from 'react-i18next';
import { getErrorMessage, getValidationErrors } from '../services/apiClient';

export default function MyForm() {
  const { t } = useTranslation();

  const handleSubmit = async () => {
    try {
      await apiService.submit(formData);
      Alert.alert(t('common.success'), t('myForm.submitSuccess'));
    } catch (error) {
      // Gestion des erreurs de validation
      const validationErrors = getValidationErrors(error);
      if (validationErrors) {
        const errorMessages = Object.values(validationErrors).flat().join('\n');
        Alert.alert(t('auth.validationError'), errorMessages);
        return;
      }

      // Gestion des erreurs génériques
      const errorMessage = getErrorMessage(error);
      Alert.alert(t('common.error'), errorMessage);
    }
  };

  return (
    <View>
      {/* Form fields */}
      <Button title={t('common.save')} onPress={handleSubmit} />
    </View>
  );
}
```

**Traductions pour les erreurs:**

```json
// fr.json
{
  "myForm": {
    "submitSuccess": "Formulaire envoyé avec succès"
  },
  "errors": {
    "network": "Erreur réseau. Vérifiez votre connexion.",
    "serverError": "Erreur serveur. Réessayez plus tard.",
    "unauthorized": "Session expirée. Veuillez vous reconnecter."
  }
}
```

---

## 🔢 Exemple: Paramètres Multiples

### Code

```typescript
const { t } = useTranslation();

// Avec 1 paramètre
<Text>{t('auth.passwordMinLength', { count: 8 })}</Text>
// FR: "Le mot de passe doit contenir au moins 8 caractères"

// Avec plusieurs paramètres
<Text>{t('appointments.confirmationMessage', {
  doctor: 'Dr. Martin',
  date: '25 octobre 2025',
  time: '14:30'
})}</Text>
// FR: "Rendez-vous confirmé avec Dr. Martin le 25 octobre 2025 à 14:30"
```

**Traductions:**

```json
{
  "auth": {
    "passwordMinLength": "Le mot de passe doit contenir au moins {{count}} caractères"
  },
  "appointments": {
    "confirmationMessage": "Rendez-vous confirmé avec {{doctor}} le {{date}} à {{time}}"
  }
}
```

---

## 🌐 Exemple: Pluralisation

### Code

```typescript
const { t } = useTranslation();

// Affiche "1 document" ou "5 documents"
<Text>{t('documents.count', { count: documentCount })}</Text>
```

**Traductions avec pluriel:**

```json
// fr.json
{
  "documents": {
    "count": "{{count}} document",
    "count_plural": "{{count}} documents"
  }
}

// en.json
{
  "documents": {
    "count": "{{count}} document",
    "count_plural": "{{count}} documents"
  }
}

// de.json
{
  "documents": {
    "count": "{{count}} Dokument",
    "count_plural": "{{count}} Dokumente"
  }
}
```

---

## 🎨 Exemple: Navigation avec Titres Traduits

### Code

```typescript
// Dans App.tsx ou Navigation config
import { useTranslation } from 'react-i18next';

export default function Navigation() {
  const { t } = useTranslation();

  return (
    <Stack.Navigator>
      <Stack.Screen
        name="Appointments"
        component={AppointmentsScreen}
        options={{ title: t('navigation.appointments') }}
      />
      <Stack.Screen
        name="Profile"
        component={ProfileScreen}
        options={{ title: t('navigation.profile') }}
      />
      <Stack.Screen
        name="Documents"
        component={DocumentsScreen}
        options={{ title: t('navigation.documents') }}
      />
    </Stack.Navigator>
  );
}
```

**Traductions:**

```json
{
  "navigation": {
    "home": "Accueil",
    "appointments": "Rendez-vous",
    "documents": "Documents",
    "messages": "Messages",
    "profile": "Profil",
    "settings": "Paramètres"
  }
}
```

---

## ✅ Checklist de Migration

Pour chaque composant à migrer:

1. [ ] Importer `useTranslation` de `react-i18next`
2. [ ] Déclarer `const { t, i18n } = useTranslation();`
3. [ ] Identifier tous les textes en dur:
   - [ ] Titres et sous-titres
   - [ ] Labels de formulaire
   - [ ] Placeholders
   - [ ] Boutons et liens
   - [ ] Messages d'erreur et succès
   - [ ] Textes de statut
   - [ ] Messages vides (no data)
4. [ ] Vérifier si les clés existent dans fr.json, en.json, de.json
5. [ ] Ajouter les clés manquantes dans les 3 fichiers
6. [ ] Remplacer tous les textes en dur par `t('key')`
7. [ ] Formater les dates avec `i18n.language`
8. [ ] Tester dans les 3 langues (FR, EN, DE)
9. [ ] Vérifier avec le script: `./scripts/find-hardcoded-text.sh`

---

**Besoin d'aide ?** Voir `I18N_QUICK_GUIDE.md` pour plus d'exemples.
