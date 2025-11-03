# 📱 Guide de Démarrage - App Mobile

## 🎯 Problème Résolu

L'app mobile ne pouvait pas se connecter car Metro Bundler écoutait sur `localhost` au lieu de l'IP réseau.

## ✅ Solution Mise en Place

### Fichiers Créés/Modifiés:

1. **`metro.config.js`** - Configuration Metro avec CORS
2. **`start-expo.sh`** - Script de démarrage automatique
3. **`src/constants/config.ts`** - API_BASE_URL corrigée

## 🚀 Comment Démarrer l'App Mobile

### Sur Ton PC (WSL2):

```bash
cd /home/masin/phpStormProjects/online-booking-system/medical-mobile
./start-expo.sh
```

**OU manuellement:**

```bash
export REACT_NATIVE_PACKAGER_HOSTNAME=172.24.56.219
npx expo start --host lan
```

### Sur Ton Téléphone:

**Option 1 - Scanner QR Code (Recommandé):**
1. Ouvre **Expo Go**
2. Scanne le **QR code** qui s'affiche dans le terminal
3. L'app va télécharger et démarrer

**Option 2 - URL Manuelle:**
1. Ouvre **Expo Go**
2. Appuie sur **"Enter URL manually"**
3. Tape: `exp://172.24.56.219:8081`
4. Appuie sur **"Connect"**

## 🔧 Configuration Réseau

### IP et Ports:

| Service | URL | Description |
|---------|-----|-------------|
| Laravel Backend | `http://172.24.56.219:8002` | API + Web admin |
| Metro Bundler | `http://172.24.56.219:8081` | Dev server Expo |
| API Mobile | `http://172.24.56.219:8002/api/mobile/v1` | Endpoints mobiles |

### Configuration dans le Code:

**`src/constants/config.ts`:**
```typescript
export const API_BASE_URL = __DEV__
  ? 'http://172.24.56.219:8002/api/mobile/v1'  // ✅ Bon!
  : 'https://your-production-url.com/api/mobile/v1';
```

## ⚠️ Important - Vider le Cache

Si tu vois encore "localhost:8000 inaccessible":

**Sur Android:**
1. Paramètres → Applications → Expo Go
2. Stockage → **Vider le cache**
3. **Effacer les données**

**Sur iOS:**
1. **Désinstaller** Expo Go
2. **Réinstaller** depuis App Store

## 🧪 Tests à Faire

### 1. Test Backend Web (sur navigateur mobile):

```
http://172.24.56.219:8002
```

Login: `admin@cabinet.com` / `Admin@123`

### 2. Test QR Code Admin:

```
http://172.24.56.219:8002/admin/patient-registration-qr
```

### 3. Test App Mobile:

Après avoir lancé `./start-expo.sh`, l'app devrait:
- ✅ Se connecter à Metro
- ✅ Télécharger le bundle
- ✅ Afficher l'écran de connexion
- ✅ Communiquer avec l'API sur `172.24.56.219:8002`

## 🐛 Dépannage

### Metro ne démarre pas:

```bash
# Tuer tous les processus
fuser -k 8081/tcp 2>/dev/null
pkill -f "expo"

# Redémarrer
./start-expo.sh
```

### "Connection Refused" depuis téléphone:

1. **Vérifie le firewall WSL2** (Windows PowerShell en admin):
   ```powershell
   New-NetFirewallRule -DisplayName "Expo Metro" -Direction Inbound -LocalPort 8081 -Protocol TCP -Action Allow
   ```

2. **Vérifie que PC et téléphone sont sur le même WiFi**

3. **Teste la connexion** depuis le PC d'abord:
   ```bash
   curl http://172.24.56.219:8081
   ```

### "Failed to download remote update":

1. Vide le cache Expo Go (voir ci-dessus)
2. Redémarre Metro avec `./start-expo.sh`
3. Scanne le QR code à nouveau

## 📊 Vérification

**Pour vérifier que tout fonctionne:**

```bash
# IP locale
hostname -I | awk '{print $1}'
# Devrait afficher: 172.24.56.219

# Metro écoute sur 8081
lsof -i :8081
# Devrait montrer un processus node

# Laravel écoute sur 8002
lsof -i :8002
# Devrait montrer php artisan serve
```

## 🎉 Prêt!

Une fois Metro démarré avec `./start-expo.sh`:

1. ✅ Le QR code s'affiche dans le terminal
2. ✅ Scan avec Expo Go sur ton téléphone
3. ✅ L'app démarre avec la bonne configuration
4. ✅ Test de la vidéoconférence #51 dans l'onglet "Vidéos" 📹

---

**Date:** 25 Octobre 2025
**Status:** Configuration réseau complète ✅
