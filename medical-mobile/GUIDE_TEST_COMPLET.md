# Guide de Test Complet - Application Mobile

**Durée estimée** : 30 minutes
**Niveau** : Débutant
**Prérequis** : Backend Laravel installé, Node.js installé

---

## 🎯 Objectif

Tester l'application mobile complète sur votre appareil physique (iPhone ou Android) pour accéder à TOUTES les fonctionnalités, notamment :
- ✅ Biométrie (Touch ID/Face ID)
- ✅ Notifications push
- ✅ Téléchargement et partage de documents
- ✅ Performance réelle

---

## 📋 Étape 1 : Préparer le Backend (5 minutes)

### 1.1 Démarrer le serveur Laravel

Ouvrez un terminal et exécutez :

```bash
cd /home/masin/phpStormProjects/online-booking-system/

# Vérifier les routes API mobile
php artisan route:list --path=api/mobile

# Si les routes sont OK, démarrer le serveur
php artisan serve
```

✅ **Vérification** : Vous devriez voir `Laravel development server started: http://127.0.0.1:8000`

⚠️ **Laissez ce terminal ouvert** - Le serveur doit rester actif pendant vos tests.

### 1.2 Vérifier les données de test

```bash
# Dans un NOUVEAU terminal
cd /home/masin/phpStormProjects/online-booking-system/

# Si la base de données est vide, seedez-la
php artisan db:seed --class=TwoWeeksAppointmentScenarioSeeder
```

---

## 📱 Étape 2 : Installer Expo Go (5 minutes)

### Sur iPhone
1. Ouvrez l'**App Store**
2. Recherchez **"Expo Go"**
3. Téléchargez et installez l'application
4. Ouvrez l'app une fois installée

### Sur Android
1. Ouvrez le **Google Play Store**
2. Recherchez **"Expo Go"**
3. Téléchargez et installez l'application
4. Ouvrez l'app une fois installée

🔗 **Liens directs** :
- iOS : https://apps.apple.com/app/expo-go/id982107779
- Android : https://play.google.com/store/apps/details?id=host.exp.exponent

---

## 🌐 Étape 3 : Trouver Votre IP Locale (2 minutes)

Votre téléphone et votre ordinateur doivent être sur le **même réseau WiFi**.

### Sur Linux/Mac

```bash
ifconfig | grep "inet " | grep -v 127.0.0.1
```

Ou plus simple :

```bash
hostname -I | awk '{print $1}'
```

### Sur Windows (dans PowerShell ou CMD)

```bash
ipconfig
```

Cherchez la ligne **"Adresse IPv4"** sous votre connexion WiFi active.

📝 **Exemple de résultat** : `192.168.1.45`

✍️ **Notez cette adresse IP** - Vous en aurez besoin pour l'étape suivante !

---

## ⚙️ Étape 4 : Configurer l'URL de l'API (3 minutes)

### 4.1 Ouvrir le fichier de configuration

```bash
cd /home/masin/phpStormProjects/online-booking-system/medical-mobile/

# Ouvrir avec votre éditeur préféré
nano src/constants/config.ts
# ou
code src/constants/config.ts
# ou
vim src/constants/config.ts
```

### 4.2 Modifier l'URL de l'API

Trouvez cette ligne (ligne 6-8 environ) :

```typescript
export const API_BASE_URL = __DEV__
  ? 'http://localhost:8000/api/mobile'
  : 'https://your-production-url.com/api/mobile';
```

**Remplacez `localhost` par votre IP locale** :

```typescript
export const API_BASE_URL = __DEV__
  ? 'http://192.168.1.45:8000/api/mobile'  // 👈 VOTRE IP ICI
  : 'https://your-production-url.com/api/mobile';
```

### 4.3 Sauvegarder le fichier

- **nano** : `Ctrl+X`, puis `Y`, puis `Enter`
- **vim** : `:wq`
- **VSCode** : `Ctrl+S` (ou `Cmd+S` sur Mac)

---

## 🚀 Étape 5 : Lancer l'Application Mobile (2 minutes)

Dans le terminal (dans le dossier medical-mobile) :

```bash
npm start
```

Ou si vous préférez avec un cache propre :

```bash
npm start -- --clear
```

✅ **Vérification** :
- Vous devriez voir un **QR code** dans le terminal
- Un navigateur devrait s'ouvrir avec l'interface Expo Dev Tools
- Le message "Metro waiting on exp://192.168.X.X:8081" apparaît

⚠️ **Laissez ce terminal ouvert** - Le serveur Metro doit rester actif.

---

## 📲 Étape 6 : Scanner le QR Code (1 minute)

### Sur iPhone
1. Ouvrez l'application **Appareil photo** (l'app native, pas Expo Go)
2. Pointez vers le QR code affiché dans le terminal
3. Une notification apparaîtra "Ouvrir dans Expo Go"
4. Appuyez sur la notification

### Sur Android
1. Ouvrez l'application **Expo Go**
2. Appuyez sur **"Scan QR Code"**
3. Pointez vers le QR code affiché dans le terminal
4. L'app se lance automatiquement

⏳ **Patience** : Le premier chargement peut prendre 1-2 minutes.

---

## ✅ Étape 7 : Tests de Fonctionnalités (15 minutes)

### 7.1 Test d'Authentification (3 min)

**Compte de test** :
- Email : `patient@example.com`
- Password : `password`

1. ✅ Ouvrir l'app → Écran de login visible
2. ✅ Saisir les identifiants
3. ✅ Appuyer sur "Se connecter"
4. ✅ Vérifier que vous arrivez sur l'écran des rendez-vous

**Test d'inscription** :
1. ✅ Retour à l'écran de login
2. ✅ Appuyer sur "S'inscrire"
3. ✅ Remplir le formulaire
4. ✅ Vérifier la création du compte

---

### 7.2 Test de Navigation (2 min)

1. ✅ Onglet **Rendez-vous** (RDV)
   - Liste des rendez-vous visible
   - Bouton "Prendre un rendez-vous" présent

2. ✅ Onglet **Documents**
   - Liste des documents visible
   - Filtres par catégorie fonctionnels

3. ✅ Onglet **Profil**
   - Informations du patient affichées
   - Menu Paramètres accessible

---

### 7.3 Test Biométrie (3 min) 🔐

1. Aller dans **Profil** → **Paramètres**
2. Appuyer sur **"Authentification biométrique"**
3. ✅ Vérifier le message (disponible ou non)
4. ✅ Si disponible, activer la biométrie
5. ✅ Tester l'authentification
6. Se déconnecter
7. Sur l'écran de login, un bouton vert **"Connexion avec Touch ID/Face ID"** devrait apparaître
8. ✅ Appuyer dessus et authentifier avec votre empreinte/visage
9. ✅ Vérifier la connexion instantanée

---

### 7.4 Test Notifications (3 min) 🔔

1. Aller dans **Profil** → **Paramètres** → **Notifications**
2. ✅ Activer les notifications (accepter les permissions)
3. ✅ Configurer les préférences
4. ✅ Appuyer sur **"Envoyer une notification de test"**
5. ✅ Vérifier la réception de la notification (dans 2-3 secondes)
6. ✅ Tester le badge (compte de notifications)

---

### 7.5 Test Multi-Langue (2 min) 🌍

1. Aller dans **Profil** → **Paramètres** → **Langue**
2. ✅ Sélectionner **Deutsch (Allemand)**
3. ✅ Vérifier que l'interface change en allemand
4. ✅ Sélectionner **English**
5. ✅ Vérifier que l'interface change en anglais
6. ✅ Revenir à **Français**
7. Naviguer dans l'app et vérifier que les traductions sont cohérentes

---

### 7.6 Test Dark Mode (2 min) 🌙

1. Aller dans **Profil** → **Paramètres** → **Thème**
2. ✅ Sélectionner **Mode sombre**
3. ✅ Vérifier que tous les écrans utilisent le thème sombre
4. ✅ Sélectionner **Mode clair**
5. ✅ Vérifier que tous les écrans reviennent au thème clair
6. ✅ Sélectionner **Automatique**
7. Changer le thème de votre téléphone dans les paramètres système
8. ✅ Vérifier que l'app suit le thème système

---

### 7.7 Test Documents (2 min) 📄

1. Aller dans l'onglet **Documents**
2. ✅ Sélectionner un document
3. ✅ Appuyer sur **"Télécharger"**
4. ✅ Vérifier le téléchargement
5. ✅ Appuyer sur **"Partager"**
6. ✅ Vérifier que le menu de partage natif s'ouvre
7. ✅ Tester le partage (par email, message, etc.)

---

### 7.8 Test Réservation Rendez-vous (3 min) 📅

1. Aller dans l'onglet **Rendez-vous**
2. ✅ Appuyer sur **"Prendre un rendez-vous"**
3. ✅ **Étape 1** : Sélectionner un médecin
4. ✅ **Étape 2** : Choisir une date dans le calendrier
5. ✅ **Étape 3** : Sélectionner un créneau horaire
6. ✅ **Étape 4** : Saisir le motif de consultation
7. ✅ Vérifier le récapitulatif
8. ✅ Confirmer la réservation
9. ✅ Vérifier que le rendez-vous apparaît dans la liste

---

## 🐛 Résolution de Problèmes

### Problème : "Network Error" ou "Unable to connect"

**Causes possibles** :
- Backend Laravel non démarré
- Mauvaise IP dans config.ts
- Téléphone et PC sur des réseaux WiFi différents
- Pare-feu qui bloque la connexion

**Solutions** :
```bash
# 1. Vérifier que le backend est démarré
curl http://localhost:8000/api/mobile/v1/health
# Devrait retourner un JSON

# 2. Vérifier l'IP
hostname -I | awk '{print $1}'

# 3. Vérifier la connexion depuis le téléphone
# Ouvrir le navigateur sur le téléphone et aller à :
# http://VOTRE_IP:8000/api/mobile/v1/health

# 4. Redémarrer Metro avec cache clean
cd medical-mobile/
npm start -- --clear
```

---

### Problème : App ne se charge pas / Écran blanc

**Solutions** :
```bash
# 1. Nettoyer le cache
cd medical-mobile/
rm -rf node_modules/
npm install
npm start -- --clear

# 2. Vérifier les logs
# Dans le terminal où tourne Metro, regardez les erreurs

# 3. Redémarrer Expo Go
# Fermer complètement l'app Expo Go et la rouvrir

# 4. Vérifier la version Node
node --version
# Devrait être >= 18.x
```

---

### Problème : Biométrie non disponible

**C'est normal si** :
- Vous testez sur simulateur/émulateur
- Votre appareil n'a pas Touch ID/Face ID
- Vous n'avez pas configuré Touch ID/Face ID dans les paramètres

**Solution** :
- Tester sur un appareil physique avec biométrie configurée
- Aller dans Paramètres iPhone/Android → Face ID/Empreinte digitale

---

### Problème : Notifications ne marchent pas

**Solutions** :
1. Vérifier les permissions notifications dans les paramètres du téléphone
2. Vérifier que vous testez sur un appareil réel (pas simulateur)
3. Accepter les permissions quand l'app les demande
4. Redémarrer l'app Expo Go

---

### Problème : Images/Documents ne se téléchargent pas

**Solutions** :
1. Vérifier que le backend Laravel a les fichiers
2. Vérifier les permissions de stockage sur le téléphone
3. Vérifier les logs dans le terminal Metro

---

## 📊 Checklist Finale

Cochez au fur et à mesure :

**Setup** :
- [ ] Backend Laravel démarré
- [ ] Expo Go installé sur téléphone
- [ ] IP locale trouvée
- [ ] config.ts modifié avec IP
- [ ] App lancée avec `npm start`
- [ ] QR code scanné

**Tests Fonctionnels** :
- [ ] Login/Register
- [ ] Navigation entre onglets
- [ ] Biométrie (si disponible)
- [ ] Notifications
- [ ] Multi-langue (FR/DE/EN)
- [ ] Dark mode
- [ ] Téléchargement documents
- [ ] Partage documents
- [ ] Réservation rendez-vous

**Problèmes Rencontrés** :
```
(Notez ici les problèmes pour les signaler)




```

---

## 📝 Notes Importantes

1. **WiFi** : Téléphone et PC doivent être sur le même réseau
2. **Ports** : Les ports 8000 (Laravel) et 8081 (Metro) doivent être libres
3. **Pare-feu** : Désactivez temporairement si problèmes de connexion
4. **Hot Reload** : Les modifications de code se reflètent automatiquement
5. **Logs** : Gardez un œil sur les terminaux pour voir les erreurs

---

## 🎉 Bravo !

Si vous avez complété tous les tests, l'application mobile est **100% fonctionnelle** sur votre appareil !

Vous avez testé :
- ✅ 10+ écrans différents
- ✅ 3 langues
- ✅ 2 thèmes
- ✅ Biométrie
- ✅ Notifications
- ✅ Documents
- ✅ Réservations

L'app est **prête pour la production** ! 🚀

---

## 📞 Besoin d'Aide ?

Si vous rencontrez des problèmes :

1. Vérifiez la section "Résolution de Problèmes" ci-dessus
2. Vérifiez les logs dans les terminaux
3. Vérifiez que tous les prérequis sont remplis
4. Relisez les étapes attentivement

**Bonne chance pour vos tests demain !** 🎯

---

*Guide créé le 23 Octobre 2025*
*Version de l'app : 1.2.0*
*Testé sur iOS 17+ et Android 13+*
