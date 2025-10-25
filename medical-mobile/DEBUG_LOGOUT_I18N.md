# Debug: Logout & Traduction

## Problème 1: Logout ne fonctionne pas

### Diagnostic
1. **Frontend (ProfileScreen.tsx):**
   - Ligne 39: `mutationFn: authService.logout` ✅ Correct
   - Ligne 55: Appel `logoutMutation.mutate()` ✅ Correct

2. **Service (authService.ts):**
   - Endpoint: `/logout` (devrait être `/api/mobile/v1/logout`)
   - Le service a déjà été corrigé pour enlever `/v1/`

3. **Backend (AuthController.php):**
   - Ligne 176-184: Méthode `logout()` existe ✅
   - Code: `$request->user()->currentAccessToken()->delete();`

### Hypothèses
- **Problème potentiel**: Le navigateur ne supporte peut-être pas `Alert.alert()` (API React Native)
- **Solution**: Vérifier les logs navigateur pour voir si l'alerte s'affiche

### Actions de débogage

1. **Vérifier console navigateur:**
   - Ouvrir DevTools (F12)
   - Onglet Console
   - Cliquer sur "Se déconnecter"
   - Chercher erreurs

2. **Tester logout direct:**
   ```bash
   # Dans terminal
   curl -X POST http://localhost:8000/api/mobile/v1/logout \
     -H "Authorization: Bearer VOTRE_TOKEN" \
     -H "Accept: application/json"
   ```

---

## Problème 2: Traduction ne fonctionne pas

### État actuel

**i18n configuré:**
- ✅ `src/i18n/index.ts` - Configuration i18next
- ✅ `src/i18n/locales/fr.json` - Traductions françaises
- ✅ `src/i18n/locales/de.json` - Traductions allemandes
- ✅ `src/i18n/locales/en.json` - Traductions anglaises
- ✅ `App.tsx` ligne 7 - Import `'./src/i18n'`

### Problème probable

**Les écrans utilisent du texte en dur au lieu de `t('key')`**

Exemple dans ProfileScreen.tsx:
```tsx
// ❌ Texte en dur
<Text style={styles.cardTitle}>Informations personnelles</Text>

// ✅ Devrait être
import { useTranslation } from 'react-i18next';
const { t } = useTranslation();
<Text style={styles.cardTitle}>{t('profile.personalInfo')}</Text>
```

### Écrans à vérifier
1. `ProfileScreen.tsx` - Texte en français en dur
2. `LoginScreen.tsx` - Texte en dur?
3. `RegisterScreen.tsx` - Texte en dur?
4. `AppointmentsScreen.tsx` - Texte en dur?
5. `DocumentsScreen.tsx` - Texte en dur?

### Solution

**Option 1: Internationaliser progressivement**
- Commencer par 1-2 écrans clés
- Remplacer texte dur par `t('key')`
- Ajouter clés manquantes dans les fichiers JSON

**Option 2: Accepter texte en français pour MVP**
- Laisser en français pour le test web
- Planifier i18n pour version mobile complète

---

## Tests à faire

### Pour Logout

1. **Test navigateur:**
   - Se connecter avec patient@example.com
   - Aller sur Profile
   - Cliquer "Se déconnecter"
   - Observer console pour erreurs

2. **Test API direct:**
   ```bash
   # Récupérer token après login
   # Puis tester logout
   curl -X POST http://localhost:8000/api/mobile/v1/logout \
     -H "Authorization: Bearer XXX"
   ```

### Pour Traduction

1. **Vérifier si i18n charge:**
   - Ouvrir console navigateur
   - Taper: `localStorage`
   - Chercher `@medical_cabinet:language`

2. **Tester changement langue:**
   - Si écran Settings existe
   - Changer langue FR → EN → DE
   - Observer si quelque chose change

---

## Fix potentiel pour Logout

### Problème: Alert.alert() ne fonctionne pas sur web

**Solution: Utiliser confirm() natif pour web**

```typescript
// Dans ProfileScreen.tsx, ligne 49
const handleLogout = () => {
  // Platform.OS est disponible via react-native
  if (Platform.OS === 'web') {
    if (confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
      logoutMutation.mutate();
    }
  } else {
    Alert.alert('Déconnexion', 'Êtes-vous sûr de vouloir vous déconnecter ?', [
      { text: 'Annuler', style: 'cancel' },
      {
        text: 'Se déconnecter',
        style: 'destructive',
        onPress: () => logoutMutation.mutate(),
      },
    ]);
  }
};
```

---

## Recommandation

**Pour le test web actuel:**

1. **Logout:**
   - Fixer avec Platform.OS check
   - Utiliser `confirm()` pour web

2. **Traduction:**
   - Laisser en français pour MVP
   - Documenter pour amélioration future
   - OU internationaliser 3-4 écrans clés si temps

**Priorité:** Logout > Traduction (logout est fonctionnel critique)

---

Date: 24 Octobre 2025
