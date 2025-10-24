# 🚀 Guide de Démarrage Rapide

Ce guide vous permettra de lancer l'application mobile en **moins de 5 minutes**.

---

## ⚡ Démarrage Ultra-Rapide

```bash
# 1. Installer les dépendances (si pas déjà fait)
npm install

# 2. Démarrer le serveur Expo
npm start

# 3. Scanner le QR code avec :
#    - iOS: App "Caméra" native
#    - Android: App "Expo Go"
```

---

## 📱 Tester l'Application

### Option 1 : Sur votre téléphone (Recommandé)

1. **Installer Expo Go** sur votre téléphone :
   - [iOS App Store](https://apps.apple.com/app/expo-go/id982107779)
   - [Android Play Store](https://play.google.com/store/apps/details?id=host.exp.exponent)

2. **Lancer le serveur :**
   ```bash
   npm start
   ```

3. **Scanner le QR code :**
   - **iOS** : Utilisez l'app "Caméra" native
   - **Android** : Utilisez l'app "Expo Go" (bouton "Scan QR Code")

4. **Attendre le chargement** (~10-30 secondes)

### Option 2 : Sur émulateur/simulateur

#### iOS Simulator (macOS uniquement)

```bash
# Installer iOS Simulator via Xcode
# Puis :
npm run ios
```

#### Android Emulator

```bash
# 1. Installer Android Studio
# 2. Créer un AVD (Android Virtual Device)
# 3. Lancer l'émulateur
# 4. Puis :
npm run android
```

#### Web (pour tester rapidement)

```bash
npm run web
```

---

## 🔧 Configuration Backend

### 1. S'assurer que le backend Laravel tourne

```bash
# Dans le dossier racine du projet Laravel
php artisan serve
```

Le backend devrait être accessible à `http://localhost:8000`

### 2. Configurer l'URL de l'API

**Fichier :** `src/constants/config.ts`

```typescript
// Pour téléphone sur le même réseau WiFi
export const API_BASE_URL = 'http://192.168.1.X:8000/api/mobile'; // Remplacer X par votre IP

// Pour émulateur Android
export const API_BASE_URL = 'http://10.0.2.2:8000/api/mobile';

// Pour simulateur iOS
export const API_BASE_URL = 'http://localhost:8000/api/mobile';
```

**Trouver votre IP locale :**

```bash
# macOS / Linux
ifconfig | grep "inet " | grep -v 127.0.0.1

# Windows
ipconfig | findstr IPv4
```

---

## 👤 Comptes de Test

### Patient
```
Email: patient@cabinet.com
Mot de passe: Patient@123
```

### Créer un nouveau compte
Utilisez l'écran d'inscription dans l'app (bouton "S'inscrire")

---

## 🧭 Navigation de l'Application

### Écrans d'Authentification
1. **Login** : Connexion avec email/mot de passe
2. **Register** : Création de compte patient

### Écrans Principaux (Tabs)
1. **📅 Rendez-vous** : Liste des rendez-vous
   - Filtres : À venir / Passés
   - Tap sur un RDV → Détail
2. **📄 Documents** : Documents médicaux
   - Filtres : Tous / Ordonnances / Rapports / Résultats / Factures
   - Tap sur un document → Détail → Télécharger
3. **👤 Profil** : Informations patient
   - Données personnelles
   - Données médicales
   - Déconnexion

---

## 🐛 Résolution de Problèmes

### Problème : "Network request failed"

**Cause :** Le mobile ne peut pas accéder au backend

**Solutions :**

1. **Vérifier que le backend tourne :**
   ```bash
   curl http://localhost:8000/api/mobile/v1/doctors
   ```

2. **Vérifier l'URL dans config.ts :**
   - Utilisez votre IP locale (pas `localhost`)
   - Exemple : `http://192.168.1.50:8000/api/mobile`

3. **Vérifier le pare-feu :**
   - Autoriser le port 8000
   - Désactiver temporairement le pare-feu pour tester

4. **Vérifier que mobile et ordinateur sont sur le même WiFi**

### Problème : "Unable to resolve module"

**Solution :**

```bash
# Nettoyer le cache et réinstaller
rm -rf node_modules
npm install
npm start -- --clear
```

### Problème : "Error: ENOSPC: System limit for number of file watchers reached"

**Solution (Linux) :**

```bash
echo fs.inotify.max_user_watches=524288 | sudo tee -a /etc/sysctl.conf
sudo sysctl -p
```

### Problème : L'app ne se met pas à jour

**Solution :**

1. Dans le terminal Expo, appuyez sur `r` (reload)
2. Ou secouez le téléphone → "Reload"

---

## 🔍 Commandes Utiles

```bash
# Démarrer le serveur (mode interactif)
npm start

# Démarrer avec clear cache
npm start -- --clear

# Lancer directement sur Android
npm run android

# Lancer directement sur iOS (macOS uniquement)
npm run ios

# Lancer sur Web
npm run web

# Vérifier les types TypeScript
npx tsc --noEmit

# Lister les devices connectés
adb devices  # Android
xcrun simctl list devices  # iOS
```

---

## 📊 Données de Test

Pour avoir des données de test, exécutez les seeders du backend :

```bash
# Dans le dossier Laravel
php artisan migrate:fresh --seed

# Ou seeder spécifique
php artisan db:seed --class=AppointmentSeeder
php artisan db:seed --class=PatientDocumentSeeder
```

---

## 🎯 Fonctionnalités à Tester (Checklist)

### ✅ Authentification
- [ ] Se connecter avec patient@cabinet.com
- [ ] Se déconnecter
- [ ] Créer un nouveau compte
- [ ] Vérifier la persistance (fermer/rouvrir l'app)

### ✅ Rendez-vous
- [ ] Voir la liste des rendez-vous
- [ ] Filtrer par "À venir" / "Passés"
- [ ] Taper sur un RDV pour voir le détail
- [ ] Pull-to-refresh pour actualiser

### ✅ Documents
- [ ] Voir la liste des documents
- [ ] Filtrer par catégorie
- [ ] Taper sur un document pour voir le détail
- [ ] Télécharger un document
- [ ] Partager un document (Share Sheet)

### ✅ Profil
- [ ] Voir les informations personnelles
- [ ] Voir les données médicales
- [ ] Se déconnecter

---

## 🚀 Prochaines Fonctionnalités (Phase 2)

- Prise de rendez-vous (sélection médecin + créneau)
- Modification du profil
- Changement de mot de passe
- Notifications push
- Authentification biométrique
- Mode sombre
- Multi-langue (FR/DE/EN)

---

## 📚 Documentation Complète

- **README.md** : Documentation générale
- **CHANGELOG.md** : Historique des versions
- **DEVELOPMENT_REPORT.md** : Rapport technique détaillé
- **QUICK_START.md** : Ce guide

---

## 💡 Conseils

1. **Garder le terminal Expo ouvert** : Il affiche les logs et erreurs
2. **Activer le mode Debug** : Secouer le téléphone → "Debug Remote JS"
3. **Utiliser les React DevTools** : Pour inspecter les composants
4. **Tester sur un vrai device** : Meilleur que les émulateurs pour les performances
5. **Recharger en cas de bug** : Secouer → "Reload" ou `r` dans le terminal

---

## 🆘 Besoin d'Aide ?

1. **Logs Expo** : Consultez le terminal où vous avez lancé `npm start`
2. **Documentation Expo** : https://docs.expo.dev/
3. **Documentation React Navigation** : https://reactnavigation.org/
4. **Stack Overflow** : Tag `expo` ou `react-native`

---

**Bon développement ! 🎉**

**Généré avec Claude Code**
