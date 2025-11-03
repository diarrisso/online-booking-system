# 🔧 Session de Débogage - 25 Octobre 2025

## 🎯 Objectif Initial
Permettre à l'app mobile React Native/Expo de se connecter au backend Laravel depuis un téléphone physique.

## ❌ Problèmes Rencontrés

### 1. **Import Manquant `date-fns`**
**Symptôme:** Erreur de compilation Metro
**Solution:** `npm install date-fns` ✅

### 2. **Imports Incorrects `queryKeys`**
**Fichiers:** VideoConferencesListScreen.tsx, VideoConferenceDetailScreen.tsx
**Solution:** Changé de `../../constants/queryKeys` vers `../../constants/config` ✅

### 3. **Import Incorrect `api`**
**Fichier:** videoConferenceService.ts
**Solution:** Changé de `import api from './api'` vers `import { apiClient as api } from './apiClient'` ✅

### 4. **URL Backend Incorrecte**
**Symptôme:** App essaie de se connecter à `localhost:8000` au lieu de l'IP réseau
**Solution:** Configuré `API_BASE_URL` dans `config.ts` vers `http://172.24.56.219:8002` ✅

### 5. **Cache Expo Go Persistant**
**Symptôme:** App mobile continue d'utiliser l'ancienne configuration
**Solution:** Vider cache Expo Go sur téléphone ✅

### 6. **Metro N'écoute Pas Sur Réseau**
**Symptôme:** Metro écoute sur localhost au lieu de l'IP réseau
**Tentatives:**
- Ajout de `metro.config.js` avec CORS
- Variable d'environnement `REACT_NATIVE_PACKAGER_HOSTNAME`
- Option `--host lan` lors du démarrage
**Status:** Metro écoute bien sur `*:8081` ✅

### 7. **Firewall Windows Bloque Port 8081**
**Symptôme:** `ERR_CONNECTION_REFUSED` depuis téléphone
**Solution:** Ouvert port 8081 dans Windows Firewall ✅
**Test:** `Test-NetConnection` montre `TcpTestSucceeded : True` ✅

### 8. **Réseau WSL2 vs Réseau WiFi** ⏳
**Symptôme:** Téléphone ne peut pas accéder à `172.24.56.219:8081` malgré firewall ouvert
**Cause:** WSL2 utilise un réseau virtuel Hyper-V (`172.24.x.x`) différent du réseau WiFi Windows
**Status:** EN COURS - Besoin de l'IP WiFi Windows pour configurer port forwarding

## ✅ Ce Qui Fonctionne

1. **Backend Laravel** - Accessible sur `http://172.24.56.219:8002` ✅
2. **QR Code Admin** - Menu ajouté, page fonctionnelle ✅
3. **Vidéoconférence Test** - Créée avec ID #51 ✅
4. **Metro Bundler** - Compile avec succès (2064 modules) ✅
5. **Port 8081** - Ouvert dans firewall Windows ✅
6. **Code Mobile** - Tous les imports corrigés ✅

## 📋 Configuration Actuelle

### Backend Laravel:
- **Port:** 8002
- **IP WSL:** 172.24.56.219
- **Commande:** `php artisan serve --host=0.0.0.0 --port=8002`

### Metro Bundler:
- **Port:** 8081
- **IP:** Écoute sur toutes interfaces (`*:8081`)
- **Commande:** `REACT_NATIVE_PACKAGER_HOSTNAME=172.24.56.219 npx expo start --host lan`

### Configuration App:
```typescript
// src/constants/config.ts
export const API_BASE_URL = __DEV__
  ? 'http://172.24.56.219:8002/api/mobile/v1'
  : 'https://your-production-url.com/api/mobile/v1';
```

## 🔄 Prochaines Étapes

1. **Obtenir IP WiFi Windows** (`ipconfig` dans PowerShell)
2. **Configurer Port Forwarding** de IP WiFi:8081 → WSL:8081
3. **Mettre à jour URL Expo** pour utiliser IP WiFi
4. **Tester connexion** depuis téléphone

## 🛠️ Commandes Utiles

### Démarrer Expo:
```bash
cd /home/masin/phpStormProjects/online-booking-system/medical-mobile
./start-expo.sh
```

### Vérifier Ports:
```bash
# Port 8081 (Metro)
ss -tlnp | grep 8081
lsof -i :8081

# Port 8002 (Laravel)
lsof -i :8002
```

### Tester Connectivité:
```bash
# Depuis WSL
curl -I http://172.24.56.219:8081

# Depuis Windows PowerShell
Test-NetConnection -ComputerName 172.24.56.219 -Port 8081
```

### Créer Vidéoconférence Test:
```bash
php /tmp/create_test_videoconf.php
```

## 📁 Fichiers Créés/Modifiés

### Créés:
- `medical-mobile/metro.config.js` - Configuration Metro avec CORS
- `medical-mobile/start-expo.sh` - Script démarrage Expo
- `medical-mobile/start-clean.sh` - Script démarrage avec cache vidé
- `medical-mobile/CORRECTIONS_25OCT.md` - Liste corrections
- `medical-mobile/FIXES_AND_DEBUG_GUIDE.md` - Guide debug complet
- `medical-mobile/DEMARRAGE_MOBILE.md` - Guide démarrage
- `/tmp/create_test_videoconf.php` - Script création vidéoconf test

### Modifiés:
- `medical-mobile/src/constants/config.ts` - API_BASE_URL
- `medical-mobile/src/screens/video/VideoConferencesListScreen.tsx` - Import QUERY_KEYS
- `medical-mobile/src/screens/video/VideoConferenceDetailScreen.tsx` - Import QUERY_KEYS
- `medical-mobile/src/services/videoConferenceService.ts` - Import apiClient
- `resources/js/components/AppSidebar.vue` - Ajout menu QR Code
- `package.json` (mobile) - Ajout date-fns

## 💡 Leçons Apprises

1. **WSL2 Networking** - Réseau complexe entre WSL, Windows et appareils externes
2. **Expo Cache** - Très persistant, nécessite vidage complet
3. **Metro Bundler** - Doit écouter sur toutes interfaces pour accès réseau
4. **Firewall Windows** - Bloque par défaut les ports non standard
5. **IP Virtuelle vs Physique** - WSL utilise réseau virtuel différent du WiFi

## 🎯 Status Final

- ✅ Code mobile corrigé
- ✅ Backend accessible
- ✅ Metro fonctionne
- ✅ Firewall configuré
- ⏳ **Réseau WSL → WiFi** - En attente IP WiFi Windows

---

**Date:** 25 Octobre 2025
**Durée Session:** ~3 heures
**Problèmes Résolus:** 7/8
**Problème Restant:** Accès téléphone → Metro via réseau WSL2
