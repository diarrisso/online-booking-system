# Comment Trouver Votre Vraie IP

## Le Problème

L'IP `172.24.56.219` est l'IP de WSL (Linux virtuel), mais votre téléphone ne peut pas accéder à cette IP. Vous devez trouver l'IP de votre **PC Windows**.

---

## Solution: Trouver l'IP Windows

### Sur Windows 10/11:

**Méthode 1: PowerShell**
1. Appuyez sur `Windows + X`
2. Cliquez sur **"Windows PowerShell"** ou **"Terminal"**
3. Tapez:
   ```powershell
   ipconfig
   ```
4. Cherchez la section **"Carte réseau sans fil Wi-Fi"** ou **"Ethernet"**
5. Notez l'**"Adresse IPv4"** (exemple: `192.168.1.45` ou `192.168.0.10`)

**Méthode 2: Paramètres Windows**
1. Ouvrez **Paramètres** (Win + I)
2. Allez dans **Réseau et Internet**
3. Cliquez sur **Wi-Fi** (ou Ethernet)
4. Cliquez sur votre réseau connecté
5. Faites défiler vers le bas et cherchez **"Adresse IPv4"**

---

## Mise à Jour de l'App

Une fois que vous avez votre IP Windows (par exemple `192.168.1.45`), modifiez le fichier:

**Fichier:** `src/constants/config.ts`

**Changez de:**
```typescript
export const API_BASE_URL = __DEV__
  ? 'http://172.24.56.219:8000/api/mobile'  // ❌ IP WSL - ne marche pas
  : 'https://your-production-url.com/api/mobile';
```

**À:**
```typescript
export const API_BASE_URL = __DEV__
  ? 'http://192.168.1.45:8000/api/mobile'  // ✅ Votre vraie IP Windows
  : 'https://your-production-url.com/api/mobile';
```

⚠️ **Remplacez `192.168.1.45` par VOTRE vraie IP Windows!**

---

## Redémarrer Tout

Après avoir modifié l'IP:

```bash
# 1. Tuer tous les processus
pkill -9 node

# 2. Dans un terminal Windows PowerShell (PAS WSL)
cd "C:\path\to\your\project\medical-mobile"  # Ajustez le chemin
npx expo start --lan

# 3. Dans un autre terminal Windows PowerShell
cd "C:\path\to\your\project"
php artisan serve --host=0.0.0.0

# 4. Scanner le QR code avec Expo Go
```

---

## Alternative: Utiliser localhost avec Port Forwarding

Si vous voulez continuer à utiliser WSL, vous devez configurer le port forwarding Windows → WSL:

**Dans PowerShell (Admin):**
```powershell
# Port Laravel
netsh interface portproxy add v4tov4 listenport=8000 listenaddress=0.0.0.0 connectport=8000 connectaddress=172.24.56.219

# Port Expo
netsh interface portproxy add v4tov4 listenport=8081 listenaddress=0.0.0.0 connectport=8081 connectaddress=172.24.56.219

# Voir les forwards actifs
netsh interface portproxy show all

# Pour supprimer (si besoin)
# netsh interface portproxy delete v4tov4 listenport=8000 listenaddress=0.0.0.0
```

Ensuite, utilisez votre IP Windows dans config.ts au lieu de l'IP WSL.

---

## Pourquoi Ce Problème?

- **WSL** crée un réseau virtuel Linux dans Windows
- L'IP `172.24.56.219` est **interne à WSL** et n'est accessible que depuis Windows
- Votre **téléphone** est sur votre réseau WiFi et ne peut pas accéder au réseau virtuel WSL
- Il faut soit:
  1. Utiliser l'IP Windows directement
  2. Configurer le port forwarding pour exposer WSL à votre réseau

---

## Test Rapide

Pour vérifier que votre IP fonctionne:

1. Trouvez votre IP Windows (ex: `192.168.1.45`)
2. Sur votre téléphone, ouvrez Safari/Chrome
3. Allez à: `http://192.168.1.45:8000`
4. Si vous voyez la page Laravel → ✅ Ça marche!
5. Si timeout/erreur → ❌ Vérifiez le pare-feu Windows

---

**Date:** 24 Octobre 2025
