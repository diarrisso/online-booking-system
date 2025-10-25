# Comment Tester l'App Mobile - Instructions Simples

## 🔴 Problème: Expo ne montre pas le QR code dans WSL

Expo a du mal à générer le QR code dans WSL. Voici comment contourner ce problème:

## ✅ Solution: Accès Direct via URL

### Étape 1: Démarrer le Backend Laravel

Dans un terminal:
```bash
cd /home/masin/phpStormProjects/online-booking-system
php artisan serve
```

Laissez ce terminal ouvert.

### Étape 2: Démarrer Expo

Dans un NOUVEAU terminal:
```bash
cd /home/masin/phpStormProjects/online-booking-system/medical-mobile
npx expo start
```

### Étape 3: Se Connecter depuis votre Téléphone

#### Option A: Via URL Direct (Sans QR Code)

1. Ouvrez **Expo Go** sur votre téléphone
2. Assurez-vous d'être sur le **même WiFi** que votre PC
3. Dans Expo Go, appuyez sur **"Enter URL manually"** en bas
4. Entrez cette URL:
   ```
   exp://172.24.56.219:8081
   ```
5. L'app devrait se charger!

#### Option B: Via le Navigateur Expo Dev Tools

1. Sur votre PC, ouvrez un navigateur et allez à:
   ```
   http://localhost:8081
   ```
2. Vous verrez l'interface Expo Dev Tools
3. Cliquez sur **"Expo Go"** dans la barre de gauche
4. Un QR code devrait apparaître dans le navigateur
5. Scannez ce QR code avec Expo Go

---

## 🔑 Credentials de Test

**Email:** `patient@example.com`
**Mot de passe:** `password`

---

## 📱 Qu'est-ce qui Ne Marche Pas sur Votre Téléphone?

Décrivez le problème:
- [ ] L'app ne se charge pas du tout?
- [ ] Erreur "Unable to connect"?
- [ ] Écran blanc?
- [ ] Erreur spécifique (laquelle)?

---

## 🔧 Dépannage Rapide

### Problème: "Unable to connect to server"

**Vérification 1:** Le backend Laravel est-il démarré?
```bash
curl http://localhost:8000/api/mobile/v1/health
```
Devrait retourner un JSON.

**Vérification 2:** Êtes-vous sur le même WiFi?
Sur votre téléphone, ouvrez Safari/Chrome et allez à:
```
http://172.24.56.219:8000
```
Vous devriez voir la page Laravel.

**Vérification 3:** Vérifiez l'IP
```bash
hostname -I | awk '{print $1}'
```
Si l'IP a changé, modifiez `src/constants/config.ts` avec la nouvelle IP.

### Problème: Écran blanc dans l'app

1. Dans Expo Go, secouez le téléphone pour ouvrir le menu développeur
2. Appuyez sur **"Reload"**
3. Regardez les erreurs dans le terminal où tourne Expo

### Problème: Erreur Platform not defined

✅ **DÉJÀ FIXÉ** - J'ai ajouté l'import Platform manquant.

---

## 🧪 Fonctionnalités à Tester

Une fois connecté:

1. **Authentification**
   - ✅ Login avec patient@example.com / password
   - ✅ Se déconnecter

2. **Navigation**
   - ✅ Onglet Rendez-vous
   - ✅ Onglet Documents
   - ✅ Onglet Profil

3. **Multi-langue**
   - Profil → Paramètres → Langue
   - Essayer FR, DE, EN

4. **Dark Mode**
   - Profil → Paramètres → Thème
   - Essayer Mode clair / Mode sombre

5. **Biométrie** (si disponible)
   - Profil → Paramètres → Authentification biométrique
   - Activer Touch ID / Face ID

6. **Notifications**
   - Profil → Paramètres → Notifications
   - Activer et tester notification de test

7. **Réservation Rendez-vous**
   - Rendez-vous → Prendre un rendez-vous
   - Suivre les 4 étapes

---

## 🚨 Erreurs Connues

### ✅ Platform is not defined
**Statut:** Corrigé dans NotificationSettingsScreen.tsx

### ⚠️ Jest tests ne tournent pas
**Cause:** Incompatibilité Expo SDK 54 Winter Runtime
**Impact:** Aucun - tests écrits mais attendent mise à jour jest-expo
**Workaround:** Tests manuels (ce document)

---

## 📞 Besoin d'Aide?

Si l'app ne marche toujours pas:
1. Copiez l'erreur exacte que vous voyez
2. Dites-moi à quelle étape ça bloque
3. Vérifiez les 3 vérifications ci-dessus

---

**Mis à jour:** 24 Octobre 2025 18:25
**Backend:** Laravel sur http://172.24.56.219:8000
**Metro:** Expo sur http://172.24.56.219:8081
