# 🎯 Solution Finale - Port Forwarding WSL2 → Windows WiFi

## 📊 Configuration Réseau

### IPs:
- **IP WiFi Windows:** `192.168.2.155` ← Ton téléphone se connecte ici
- **IP WSL2:** `172.24.56.219` ← Laravel + Metro tournent ici
- **Port Forwarding:** Windows redirige automatiquement le trafic

## ✅ Étapes de Configuration (À FAIRE SUR WINDOWS)

### 1. Ouvrir PowerShell en Administrateur

Appuie sur **Windows + X** → **"Windows PowerShell (Admin)"**

### 2. Configurer Port Forwarding

```powershell
# Port 8081 (Metro Bundler)
netsh interface portproxy add v4tov4 listenport=8081 listenaddress=192.168.2.155 connectport=8081 connectaddress=172.24.56.219

# Port 8002 (Laravel Backend)
netsh interface portproxy add v4tov4 listenport=8002 listenaddress=192.168.2.155 connectport=8002 connectaddress=172.24.56.219
```

### 3. Vérifier Configuration

```powershell
netsh interface portproxy show all
```

**Résultat attendu:**
```
Écouter sur ipv4:             Connexion à ipv4:

Adresse         Port        Adresse         Port
--------------- ----------  --------------- ----------
192.168.2.155   8081        172.24.56.219   8081
192.168.2.155   8002        172.24.56.219   8002
```

### 4. Ajouter Règles Firewall (Si pas déjà fait)

```powershell
# Port 8081
New-NetFirewallRule -DisplayName "Expo Metro" -Direction Inbound -LocalPort 8081 -Protocol TCP -Action Allow

# Port 8002
New-NetFirewallRule -DisplayName "Laravel API" -Direction Inbound -LocalPort 8002 -Protocol TCP -Action Allow
```

## 📱 Test depuis Ton Téléphone

### Test 1 - Backend Laravel (Navigateur Chrome):

```
http://192.168.2.155:8002
```

✅ Devrait afficher la page Laravel

### Test 2 - Metro Bundler (Navigateur Chrome):

```
http://192.168.2.155:8081
```

✅ Devrait afficher une page HTML de Metro

### Test 3 - App Mobile (Expo Go):

**Option A - Scanner QR Code:**
1. Sur PC WSL, lance : `./start-expo.sh`
2. Scanne le QR code avec Expo Go

**Option B - URL Manuelle:**
1. Ouvre Expo Go
2. Appuie sur "Enter URL manually"
3. Tape : `exp://192.168.2.155:8081`
4. Appuie sur "Connect"

## 🚀 Démarrage Complet

### Sur PC (WSL):

```bash
# Terminal 1 - Laravel
cd /home/masin/phpStormProjects/online-booking-system
php artisan serve --host=0.0.0.0 --port=8002

# Terminal 2 - Expo
cd /home/masin/phpStormProjects/online-booking-system/medical-mobile
./start-expo.sh
```

### Sur Téléphone:

1. **Assure-toi d'être sur le même WiFi** (speedport.ip)
2. **Ouvre Expo Go**
3. **Scanne QR code** ou tape `exp://192.168.2.155:8081`
4. **L'app démarre** avec la bonne configuration ! 🎉

## 🧪 Vérification Configuration

### Depuis Windows PowerShell:

```powershell
# Test connectivité Metro
Test-NetConnection -ComputerName 192.168.2.155 -Port 8081

# Test connectivité Laravel
Test-NetConnection -ComputerName 192.168.2.155 -Port 8002
```

Les deux doivent afficher `TcpTestSucceeded : True`

### Depuis WSL:

```bash
# Vérifier Metro écoute
ss -tlnp | grep 8081

# Vérifier Laravel écoute
ss -tlnp | grep 8002
```

## 🔧 Dépannage

### "Connection Refused" depuis téléphone:

1. **Vérifier port forwarding existe:**
   ```powershell
   netsh interface portproxy show all
   ```

2. **Vérifier firewall ouvert:**
   ```powershell
   Get-NetFirewallRule -DisplayName "*Metro*"
   Get-NetFirewallRule -DisplayName "*Laravel*"
   ```

3. **Vérifier même WiFi:**
   - PC et téléphone doivent être sur "speedport.ip"

### Supprimer Port Forwarding (si besoin):

```powershell
netsh interface portproxy delete v4tov4 listenport=8081 listenaddress=192.168.2.155
netsh interface portproxy delete v4tov4 listenport=8002 listenaddress=192.168.2.155
```

### Redémarrer Services:

```bash
# Sur WSL
# Ctrl+C sur Laravel et Expo
# Relancer:
php artisan serve --host=0.0.0.0 --port=8002
./start-expo.sh
```

## 📊 Configuration Finale

### Fichier `src/constants/config.ts`:
```typescript
export const API_BASE_URL = __DEV__
  ? 'http://192.168.2.155:8002/api/mobile/v1'  // ✅ IP WiFi Windows
  : 'https://your-production-url.com/api/mobile/v1';
```

### Script `start-expo.sh`:
```bash
LOCAL_IP="192.168.2.155"  # IP WiFi Windows
export REACT_NATIVE_PACKAGER_HOSTNAME=$LOCAL_IP
npx expo start --host lan
```

## ✅ Ce Qui Devrait Maintenant Fonctionner

1. ✅ Téléphone se connecte à Metro via `192.168.2.155:8081`
2. ✅ App télécharge le bundle Expo
3. ✅ App communique avec Laravel via `192.168.2.155:8002`
4. ✅ Login, navigation, API calls fonctionnent
5. ✅ Test vidéoconférence #51 dans onglet "Vidéos"

## 🎉 Prochaines Étapes

Une fois l'app connectée:

1. **Login** avec compte test
2. **Tester onglet Vidéos** 📹 - voir vidéoconf #51
3. **Tester Messages** 💬
4. **Tester Famille** 👨‍👩‍👧‍👦
5. **Tester Profil** avec photo

---

**Date:** 25 Octobre 2025
**Status:** Configuration réseau complète ✅
**IP WiFi:** 192.168.2.155
**Port Forwarding:** Configuré pour 8081 et 8002
