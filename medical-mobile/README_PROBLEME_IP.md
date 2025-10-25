# 🔴 PROBLÈME: L'app ne se connecte pas depuis votre téléphone

## Diagnostic

**Erreur:** `Failed to load resource: net::ERR_CONNECTION_REFUSED`
**Cause:** Vous utilisez **WSL** et l'IP `172.24.56.219` n'est pas accessible depuis votre téléphone

---

## ✅ SOLUTION SIMPLE (3 étapes)

### Étape 1: Trouvez votre IP Windows

**Sur Windows PowerShell:**
```powershell
ipconfig
```

Notez l'**"Adresse IPv4"** (exemple: `192.168.1.45`)

---

### Étape 2: Configuration Windows (Administrateur)

**Ouvrez PowerShell en Administrateur** et exécutez:

```powershell
# Forward port Laravel (WSL → Windows)
netsh interface portproxy add v4tov4 listenport=8000 listenaddress=0.0.0.0 connectport=8000 connectaddress=172.24.56.219

# Forward port Expo (WSL → Windows)
netsh interface portproxy add v4tov4 listenport=8081 listenaddress=0.0.0.0 connectport=8081 connectaddress=172.24.56.219

# Autoriser dans le pare-feu
New-NetFirewallRule -DisplayName "Laravel WSL" -Direction Inbound -LocalPort 8000 -Protocol TCP -Action Allow
New-NetFirewallRule -DisplayName "Expo WSL" -Direction Inbound -LocalPort 8081 -Protocol TCP -Action Allow
```

---

### Étape 3: Modifiez config.ts

**Fichier:** `src/constants/config.ts`

Remplacez `172.24.56.219` par **votre IP Windows** (exemple: `192.168.1.45`):

```typescript
export const API_BASE_URL = __DEV__
  ? 'http://192.168.1.45:8000/api/mobile'  // ← Mettez VOTRE IP Windows ici
  : 'https://your-production-url.com/api/mobile';
```

**Sauvegardez le fichier.**

---

## 🚀 Test

1. **Redémarrez tout** dans WSL:
   ```bash
   pkill -9 node
   pkill php

   # Terminal 1
   cd /home/masin/phpStormProjects/online-booking-system
   php artisan serve --host=0.0.0.0

   # Terminal 2
   cd medical-mobile
   npx expo start --lan
   ```

2. **Sur votre téléphone (navigateur)**, testez:
   ```
   http://VOTRE_IP_WINDOWS:8000
   ```

   Vous devriez voir la page Laravel.

3. **Ouvrez Expo Go** et scannez le QR code

4. **Connectez-vous:**
   - Email: `patient@example.com`
   - Password: `password`

---

## 📚 Documentation Complète

Pour plus de détails, voir:
- **`SOLUTION_IP_WSL.md`** - Guide complet étape par étape
- **`TROUVER_IP.md`** - Comment trouver votre IP
- **`setup-port-forward.ps1`** - Script PowerShell automatique
- **`TEST_CREDENTIALS.md`** - Comptes de test
- **`COMMENT_TESTER.md`** - Guide de test complet

---

## ⚡ Résumé Rapide

**Le problème:** WSL IP (172.24.56.219) ≠ accessible depuis téléphone
**La solution:** Utiliser IP Windows + port forwarding
**Fichier à modifier:** `src/constants/config.ts`
**Credentials:** `patient@example.com` / `password`

---

**Date:** 24 Octobre 2025
