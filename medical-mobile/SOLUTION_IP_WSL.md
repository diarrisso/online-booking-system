# Solution: Problème de Connexion IP avec WSL

## 🔴 Le Problème

Vous utilisez **WSL (Windows Subsystem for Linux)** et l'IP `172.24.56.219` est **interne à WSL**. Votre téléphone ne peut pas accéder à cette IP depuis votre réseau WiFi.

**Erreur:** `Failed to load resource: net::ERR_CONNECTION_REFUSED`

---

## ✅ Solution en 3 Étapes

### Étape 1: Trouver Votre IP Windows

Sur **Windows** (pas WSL), ouvrez **PowerShell** et tapez:

```powershell
ipconfig
```

Cherchez votre **"Adresse IPv4"** dans la section Wi-Fi ou Ethernet.
**Exemple:** `192.168.1.45` ou `192.168.0.10`

📝 **Notez cette IP**, on va l'appeler **`VOTRE_IP_WINDOWS`**.

---

### Étape 2: Configurer le Port Forwarding

Vous devez faire en sorte que votre IP Windows redirige les connexions vers WSL.

**Sur Windows PowerShell (En tant qu'Administrateur):**

1. **Clic droit** sur l'icône PowerShell → **"Exécuter en tant qu'administrateur"**

2. Naviguez vers le dossier du projet:
   ```powershell
   cd "C:\path\to\your\project\medical-mobile"
   ```

3. **Exécutez le script PowerShell** que j'ai créé:
   ```powershell
   .\setup-port-forward.ps1
   ```

   **OU manuellement:**
   ```powershell
   # Forward port Laravel
   netsh interface portproxy add v4tov4 listenport=8000 listenaddress=0.0.0.0 connectport=8000 connectaddress=172.24.56.219

   # Forward port Expo
   netsh interface portproxy add v4tov4 listenport=8081 listenaddress=0.0.0.0 connectport=8081 connectaddress=172.24.56.219

   # Vérifier
   netsh interface portproxy show all
   ```

4. **Autoriser dans le pare-feu Windows:**
   ```powershell
   New-NetFirewallRule -DisplayName "Laravel Dev (WSL)" -Direction Inbound -LocalPort 8000 -Protocol TCP -Action Allow
   New-NetFirewallRule -DisplayName "Expo Metro (WSL)" -Direction Inbound -LocalPort 8081 -Protocol TCP -Action Allow
   ```

---

### Étape 3: Mettre à Jour l'IP dans l'App

**Fichier:** `src/constants/config.ts`

Remplacez l'IP WSL par **VOTRE IP Windows**:

```typescript
// ❌ AVANT (IP WSL)
export const API_BASE_URL = __DEV__
  ? 'http://172.24.56.219:8000/api/mobile'
  : 'https://your-production-url.com/api/mobile';

// ✅ APRÈS (Votre IP Windows - exemple)
export const API_BASE_URL = __DEV__
  ? 'http://192.168.1.45:8000/api/mobile'  // 👈 Mettez VOTRE_IP_WINDOWS ici
  : 'https://your-production-url.com/api/mobile';
```

⚠️ **Important:** Remplacez `192.168.1.45` par l'IP que vous avez trouvée à l'Étape 1!

---

## 🧪 Test de Connexion

Avant de tester l'app, vérifiez que tout fonctionne:

### 1. Sur Votre Téléphone (Safari/Chrome)

Ouvrez le navigateur et allez à:
```
http://VOTRE_IP_WINDOWS:8000
```

**Exemple:**
```
http://192.168.1.45:8000
```

✅ **Si vous voyez la page Laravel** → Parfait! Passez au test de l'app.
❌ **Si timeout/erreur** → Vérifiez le pare-feu Windows ou le port forwarding.

### 2. Test de l'API

Sur votre téléphone, testez l'endpoint health:
```
http://VOTRE_IP_WINDOWS:8000/api/mobile/v1/health
```

Vous devriez voir du JSON.

---

## 🚀 Démarrer l'App

Dans **WSL** (vos terminaux Linux actuels):

### Terminal 1: Laravel
```bash
cd /home/masin/phpStormProjects/online-booking-system
php artisan serve --host=0.0.0.0
```

### Terminal 2: Expo
```bash
cd /home/masin/phpStormProjects/online-booking-system/medical-mobile
pkill -9 node  # Nettoyer les vieux processus
npx expo start --lan
```

### Sur Votre Téléphone:
1. Ouvrez **Expo Go**
2. Scannez le QR code qui apparaît dans le terminal
3. **OU** entrez manuellement:
   ```
   exp://VOTRE_IP_WINDOWS:8081
   ```

---

## 🔑 Credentials de Test

**Email:** `patient@example.com`
**Mot de passe:** `password`

---

## 🐛 Dépannage

### Problème: Port forwarding ne marche pas

**Vérification:**
```powershell
# Sur Windows PowerShell (Admin)
netsh interface portproxy show all
```

Vous devriez voir:
```
Écouter sur ipv4:             Connexion à ipv4:
Adresse         Port        Adresse         Port
--------------- ----------  --------------- ----------
0.0.0.0         8000        172.24.56.219   8000
0.0.0.0         8081        172.24.56.219   8081
```

**Si vide**, réexécutez les commandes netsh.

---

### Problème: Pare-feu bloque toujours

**Solution rapide (test seulement):**
1. Ouvrez **Paramètres Windows**
2. **Mise à jour et sécurité** → **Sécurité Windows** → **Pare-feu et protection réseau**
3. Cliquez sur votre réseau actif (Privé)
4. Désactivez temporairement le pare-feu Windows Defender
5. Testez l'app
6. **N'oubliez pas de le réactiver après!**

---

### Problème: IP Windows change souvent

Si vous êtes sur un réseau WiFi où l'IP change (DHCP dynamique):

**Option 1:** Configurer une IP statique dans Windows
**Option 2:** Utiliser le mode tunnel Expo (nécessite @expo/ngrok)
**Option 3:** Mettre à jour config.ts à chaque changement d'IP

---

## 📋 Checklist Rapide

- [ ] Trouvé l'IP Windows avec `ipconfig`
- [ ] Exécuté le script PowerShell en Admin
- [ ] Modifié `src/constants/config.ts` avec la bonne IP
- [ ] Testé `http://VOTRE_IP:8000` depuis le téléphone
- [ ] Démarré Laravel avec `--host=0.0.0.0`
- [ ] Démarré Expo avec `--lan`
- [ ] Scanné le QR code avec Expo Go
- [ ] Connecté avec patient@example.com / password

---

## 🎉 Ça Marche!

Si vous voyez l'écran de login sur votre téléphone, **bravo!** Vous avez résolu le problème WSL.

Testez maintenant toutes les fonctionnalités:
- ✅ Login/Logout
- ✅ Navigation
- ✅ Multi-langue (FR/DE/EN)
- ✅ Dark mode
- ✅ Biométrie
- ✅ Notifications
- ✅ Réservation rendez-vous

---

**Créé:** 24 Octobre 2025
**WSL IP:** 172.24.56.219 (interne)
**Windows IP:** À trouver avec `ipconfig`
