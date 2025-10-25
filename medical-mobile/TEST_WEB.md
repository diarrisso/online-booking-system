# Test Web - Application Mobile

## ✅ Configuration Actuelle

- **Backend Laravel:** `http://localhost:8000` ✅ Running
- **Expo Metro:** `http://localhost:8081` ✅ Running
- **API Config:** `http://localhost:8000/api/mobile` ✅ Configured

---

## 🌐 Accéder à l'App Web

L'application web devrait maintenant être accessible à:

```
http://localhost:8081
```

**OU si un navigateur ne s'est pas ouvert automatiquement**, ouvrez manuellement cette URL dans votre navigateur.

---

## 🔑 Credentials de Test

Pour vous connecter:

**Email:** `patient@example.com`
**Password:** `password`

---

## 🧪 Fonctionnalités à Tester

### 1. Authentification
- ✅ Page de login s'affiche
- ✅ Se connecter avec patient@example.com / password
- ✅ Navigation après connexion

### 2. Navigation (Tabs)
- ✅ Onglet **Rendez-vous** (Appointments)
- ✅ Onglet **Documents**
- ✅ Onglet **Profil** (Profile)

### 3. Multi-langue
- Profil → Paramètres → Langue
- ✅ Français
- ✅ Deutsch (Allemand)
- ✅ English

### 4. Dark Mode
- Profil → Paramètres → Thème
- ✅ Mode clair
- ✅ Mode sombre
- ✅ Automatique (suit le système)

### 5. Profil
- ✅ Voir les informations du patient
- ✅ Modifier le profil
- ✅ Changer le mot de passe

### 6. Rendez-vous
- ✅ Voir la liste des rendez-vous
- ✅ Prendre un nouveau rendez-vous (4 étapes)
- ✅ Voir les détails d'un rendez-vous

### 7. Documents
- ✅ Voir la liste des documents
- ✅ Filtrer par catégorie
- ✅ Voir les détails d'un document

---

## ⚠️ Limitations du Mode Web

Le mode web **ne supporte PAS** certaines fonctionnalités natives:

- ❌ **Biométrie** (Touch ID/Face ID) - Nécessite appareil physique
- ❌ **Notifications Push** - Nécessite appareil physique
- ❌ **Téléchargement de documents** - Peut être limité
- ❌ **Caméra** - Si l'app utilise la caméra

Pour tester ces fonctionnalités, vous devrez utiliser:
- Un simulateur iOS/Android
- **OU** un appareil physique (après avoir résolu le problème d'IP)

---

## 🐛 Si Ça Ne Marche Pas

### Problème: "Network Error" ou "ERR_CONNECTION_REFUSED"

**Vérifications:**

1. **Backend Laravel tourne?**
   ```bash
   curl http://localhost:8000/api/mobile/v1/health
   ```
   Devrait retourner du JSON.

2. **Config.ts utilise localhost?**
   Vérifiez que `src/constants/config.ts` contient:
   ```typescript
   'http://localhost:8000/api/mobile'
   ```

3. **Rechargez la page** (Ctrl+R ou Cmd+R)

4. **Videz le cache du navigateur:**
   - Chrome: Ctrl+Shift+Delete
   - Firefox: Ctrl+Shift+Delete
   - Safari: Cmd+Option+E

5. **Console du navigateur:**
   - Ouvrez les DevTools (F12)
   - Onglet **Console**
   - Regardez les erreurs

---

## 🔄 Recharger l'App

Si vous modifiez le code:

- **Auto-reload:** Le navigateur devrait recharger automatiquement
- **Manuel:** Rechargez la page (Ctrl+R / Cmd+R)
- **Hard reload:** Ctrl+Shift+R / Cmd+Shift+R

---

## 📊 Console de Développement

Ouvrez les **DevTools** du navigateur (F12) pour:
- Voir les logs de l'application
- Inspecter les requêtes réseau (onglet Network)
- Déboguer les erreurs JavaScript

---

## 🎯 Prochaines Étapes

Une fois le test web validé:

1. Si tout fonctionne en web → Le problème est uniquement la connexion IP pour mobile
2. Suivez les instructions dans **`README_PROBLEME_IP.md`** pour configurer le port forwarding
3. Testez sur votre téléphone physique

---

## 📝 Status des Serveurs

**Laravel Backend:**
```bash
# Vérifier
curl http://localhost:8000/api/mobile/v1/health
```

**Expo Metro:**
```bash
# Vérifier
curl http://localhost:8081/status
```

Les deux doivent retourner une réponse positive.

---

## ✨ Astuce: Mode Responsive

Dans le navigateur:
1. Ouvrez DevTools (F12)
2. Cliquez sur l'icône "Toggle device toolbar" (Ctrl+Shift+M)
3. Sélectionnez un appareil mobile (iPhone 12, Pixel 5, etc.)
4. L'app s'affiche en mode mobile!

---

**Date:** 24 Octobre 2025
**Port Backend:** 8000
**Port Expo:** 8081
**Mode:** Web Development
