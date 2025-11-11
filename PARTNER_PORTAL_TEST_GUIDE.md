# 🧪 GUIDE DE TEST - PORTAIL PARTENAIRE

## 📋 Prérequis

### 1. Lancer l'application
```bash
# Terminal 1: Laravel
php artisan serve

# Terminal 2: Vite (frontend)
npm run dev
```

### 2. Base de données
```bash
# Si besoin de rafraîchir
php artisan migrate:fresh --seed
```

---

## ✅ PHASE 1: Test Admin - Créer un Partenaire

### Étape 1.1: Connexion Admin
1. Ouvre le navigateur: `http://localhost:8000/login`
2. Connecte-toi comme **admin**:
   - Email: `admin@cabinet.com`
   - Password: `Admin@123`

### Étape 1.2: Accéder à la Gestion Partenaires
1. Dans la sidebar → Cherche **"Partenaires"** ou **"Partners"**
2. OU accède directement: `http://localhost:8000/admin/partners`
3. Tu devrais voir la liste (vide pour l'instant)

### Étape 1.3: Créer un Nouveau Partenaire
1. Clique sur **"Nouveau Partenaire"**
2. Remplis le formulaire:

**Type & Identité:**
- Type: `Laboratoire d'Analyses`
- Nom: `Laboratoire BioTest`
- Raison Sociale: `BioTest SAS`
- SIRET: `12345678901234`

**Contact:**
- Nom: `Marie Dupont`
- Email contact: `marie@biotest.fr`
- Téléphone: `01 23 45 67 89`

**Email de Connexion:**
- Email: `labo@biotest.fr` ⚠️ **IMPORTANT: Note ce email !**

**Adresse (optionnel):**
- Tu peux remplir ou laisser vide

3. Clique sur **"Créer le Partenaire"**
4. ✅ **IMPORTANT**: Tu verras un message avec le **mot de passe temporaire**
   - Exemple: `Partenaire créé avec succès. Mot de passe temporaire: AbC123XyZ456`
   - **📝 NOTE CE MOT DE PASSE !**

### Étape 1.4: Vérifier la Création
1. Tu devrais être redirigé vers la liste
2. Le partenaire `Laboratoire BioTest` doit apparaître avec:
   - Badge **"Actif"** (vert)
   - Type: `Laboratoire`
   - Status: `Jamais connecté`

---

## ✅ PHASE 2: Test Partenaire - Connexion & Dashboard

### Étape 2.1: Déconnexion Admin
1. Clique sur ton avatar en haut à droite
2. **Déconnexion**

### Étape 2.2: Connexion Partenaire
1. Accède à: `http://localhost:8000/partner/login`
2. Tu devrais voir une page de login avec:
   - Logo Building (icône)
   - Titre: **"Portail Partenaire"**
   - Message RGPD en bas (jaune)

3. Connecte-toi:
   - Email: `labo@biotest.fr`
   - Mot de passe: *[le mot de passe temporaire noté]*
   - ☑️ Coche "Se souvenir de moi" (optionnel)
4. Clique **"Se Connecter"**

### Étape 2.3: Vérifier le Dashboard
1. Tu devrais être redirigé vers: `/partner/dashboard`
2. Tu verras:
   - **Header** avec "Laboratoire BioTest"
   - **4 statistiques** (toutes à 0):
     - Total Résultats: `0`
     - En Attente: `0`
     - Ce Mois: `0`
     - Cette Semaine: `0`
   - **Tableau "Résultats Récents"**: vide
   - **2 boutons Quick Actions**:
     - Uploader un Résultat
     - Consulter les Résultats
   - **Sidebar** (desktop) avec navigation
   - **Message RGPD** dans la sidebar (🔒)

---

## ✅ PHASE 3: Test Upload de Résultat

### Étape 3.1: Préparer un PDF de Test
```bash
# Crée un PDF de test (si tu n'en as pas)
echo "Résultat de test - Hématologie complète" > /tmp/resultat_test.txt
# Sur Linux/Mac, convertis en PDF:
convert /tmp/resultat_test.txt /tmp/resultat_test.pdf

# OU utilise n'importe quel PDF que tu as
```

### Étape 3.2: Uploader le Résultat
1. Clique sur **"Nouveau Résultat"** (bouton bleu en haut)
2. OU clique sur la carte **"Uploader un Résultat"**
3. Tu arrives sur: `/partner/results/create`

**Remplis le formulaire:**

**Identification:**
- Patient: `Patient #1` ⚠️ **RGPD: Seul l'ID est visible !**
- Prescription ID: *(laisser vide)*

**Informations sur l'Analyse:**
- Type d'Analyse: `Hématologie`
- Nom de l'Analyse: `Hématologie complète`
- Date du Test: *(choisir aujourd'hui)*
- Date du Résultat: *(choisir aujourd'hui)*
- Commentaires: `Résultats dans les normes` *(optionnel)*
- ☑️ **Marquer comme URGENT**: *(laisser décoché pour le premier test)*

**Fichier PDF:**
- Clique sur la zone "Cliquez pour uploader"
- Sélectionne ton PDF de test
- Tu devrais voir le nom du fichier s'afficher

4. Clique **"Uploader le Résultat"**

### Étape 3.3: Vérifier le Succès
1. Tu es redirigé vers `/partner/results`
2. Message de succès avec **référence**: `Résultat uploadé avec succès. Référence: LAB-XXXXXXXX`
3. Le résultat apparaît dans le tableau:
   - Référence: `LAB-XXXXXXXX`
   - Patient ID: `Patient #1` 🔒
   - Type: `Hématologie`
   - Statut: Badge `En attente` (gris)

---

## ✅ PHASE 4: Test Consultation & Téléchargement

### Étape 4.1: Voir les Détails
1. Dans la liste des résultats, clique sur **"Voir"**
2. OU clique sur le Dashboard puis sur un résultat dans le tableau
3. Tu arrives sur: `/partner/results/show/{id}`

**Vérifie les informations:**
- Référence: `LAB-XXXXXXXX`
- Badge Statut: `En attente`
- Patient ID: `Patient #1` 🔒 *(aucune info personnelle)*
- Type & Nom de l'analyse
- Dates (test & résultat)
- Commentaires si tu en as mis
- Carte "Identification Patient" avec **message RGPD**

### Étape 4.2: Télécharger le PDF
1. Clique sur **"Télécharger PDF"** (bouton bleu)
2. Le PDF devrait se télécharger avec le nom: `resultat-LAB-XXXXXXXX.pdf`
3. Ouvre-le pour vérifier

---

## ✅ PHASE 5: Test Filtres & Recherche

### Étape 5.1: Créer Plus de Résultats
1. Retourne sur `/partner/results/create`
2. Crée 2-3 autres résultats avec:
   - Différents types (Biochimie, Scanner, etc.)
   - Différents patients (Patient #2, #3)
   - Un avec **☑️ URGENT**

### Étape 5.2: Tester les Filtres
1. Va sur `/partner/results`
2. **Test Recherche**:
   - Tape la référence d'un résultat (ex: `LAB-ABC`)
   - Appuie sur Entrée ou clique **"Filtrer"**
   - Seul ce résultat doit apparaître

3. **Test Filtre Statut**:
   - Sélectionne "En attente"
   - Clique **"Filtrer"**
   - Tous les résultats en attente s'affichent

### Étape 5.3: Vérifier le Dashboard
1. Retourne sur `/partner/dashboard`
2. Les statistiques doivent être à jour:
   - Total Résultats: `3` (ou le nombre créé)
   - En Attente: `3`
   - Ce Mois: `3`
   - Cette Semaine: `3`
3. Les 10 derniers résultats dans le tableau

---

## ✅ PHASE 6: Test Admin - Gestion du Partenaire

### Étape 6.1: Déconnexion & Reconnexion Admin
1. Déconnecte-toi du portail partenaire
2. Reconnecte-toi comme **admin**

### Étape 6.2: Voir les Détails du Partenaire
1. Va sur `/admin/partners`
2. Clique sur **"Voir"** (icône œil) pour `Laboratoire BioTest`
3. Tu verras:
   - **4 statistiques** avec les résultats uploadés
   - Informations de l'entreprise
   - Contact
   - **Dernière Connexion**: date/heure + IP
   - Badge: `Actif`

### Étape 6.3: Tester "Réinitialiser le Mot de Passe"
1. Clique sur **"Réinitialiser MDP"**
2. Confirme dans la popup
3. Un **nouveau mot de passe** s'affiche
4. **📝 Note-le pour tester la reconnexion**

### Étape 6.4: Tester "Désactiver"
1. Clique sur **"Désactiver"** (ou menu ︙ → Désactiver)
2. Le badge passe à `Inactif` (gris)
3. Teste la connexion partenaire:
   - Va sur `/partner/login`
   - Essaie de te connecter avec `labo@biotest.fr`
   - ❌ **Erreur**: "Compte partenaire introuvable ou désactivé"
   - ✅ C'est normal ! Le compte est désactivé

4. Retourne dans admin → **Réactive** le partenaire
5. Maintenant la connexion devrait fonctionner à nouveau

### Étape 6.5: Tester "Modifier"
1. Clique sur **"Modifier"**
2. Change par exemple:
   - Nom: `Laboratoire BioTest Plus`
   - Téléphone: `06 12 34 56 78`
3. **Enregistrer**
4. Vérifie que les changements apparaissent dans:
   - Liste des partenaires
   - Page détails
   - Dashboard partenaire (reconnecte-toi)

---

## ✅ PHASE 7: Vérification RGPD

### Test RGPD Critique ⚠️

**Objectif**: Vérifier que le partenaire ne voit JAMAIS les noms/adresses

1. **Côté Admin** - Vérifie qu'un patient existe avec nom:
   ```bash
   php artisan tinker

   # Dans tinker:
   $patient = \App\Models\Patient::first();
   echo "Patient ID: " . $patient->id . "\n";
   echo "Nom complet: " . $patient->user->name . "\n";
   exit
   ```

2. **Côté Partenaire** - Reconnecte-toi comme partenaire:
   - `/partner/results/create` → Liste des patients
   - ✅ Tu dois voir: `Patient #1`, `Patient #2`
   - ❌ Tu NE DOIS JAMAIS voir: "Jean Dupont", "Marie Martin"

3. **Dans les résultats**:
   - `/partner/results` → Tableau
   - `/partner/results/{id}` → Détails
   - `/partner/dashboard` → Récents
   - ✅ Partout: seulement `Patient #42`
   - ❌ Jamais: nom, prénom, adresse, téléphone

---

## 🐛 PROBLÈMES COURANTS

### Erreur 404 sur `/partner/login`
```bash
# Vérifie les routes
php artisan route:list | grep partner

# Tu dois voir:
# partner.login (GET/POST)
# partner.dashboard (GET)
# partner.results.* (GET/POST)
```

### Erreur "Class ExternalPartner not found"
```bash
# Lance les migrations
php artisan migrate

# Vérifie la table
php artisan tinker
\App\Models\ExternalPartner::count();
```

### Upload PDF ne fonctionne pas
```bash
# Vérifie les permissions du dossier storage
chmod -R 775 storage
php artisan storage:link

# Vérifie que le disque 'private' existe dans config/filesystems.php
```

### Routes TypeScript manquantes
```bash
# Regénère les routes
php artisan wayfinder:generate
npm run build
```

---

## 📊 CHECKLIST COMPLÈTE

### ✅ Tests Admin
- [ ] Créer un partenaire
- [ ] Voir la liste des partenaires
- [ ] Voir les détails d'un partenaire
- [ ] Modifier un partenaire
- [ ] Réinitialiser le mot de passe
- [ ] Activer/Désactiver un partenaire
- [ ] Voir les statistiques (après uploads)
- [ ] Supprimer un partenaire

### ✅ Tests Partenaire
- [ ] Connexion avec email/password
- [ ] Dashboard avec statistiques
- [ ] Uploader un résultat PDF
- [ ] Voir la liste des résultats
- [ ] Voir les détails d'un résultat
- [ ] Télécharger le PDF
- [ ] Filtrer par statut
- [ ] Rechercher par référence
- [ ] Déconnexion

### ✅ Tests RGPD
- [ ] Patient list montre SEULEMENT les IDs
- [ ] Aucun nom/prénom visible
- [ ] Aucune adresse visible
- [ ] Aucun téléphone visible
- [ ] Message RGPD affiché partout
- [ ] Partenaire désactivé ne peut pas se connecter

### ✅ Tests UI/UX
- [ ] Layout partenaire différent de l'admin
- [ ] Navigation sidebar (desktop)
- [ ] Navigation mobile (bottom bar)
- [ ] Badges de statut corrects
- [ ] Messages de succès/erreur
- [ ] Responsive design
- [ ] Dark mode fonctionne

---

## 🎯 TEST RAPIDE (5 minutes)

Si tu veux juste tester rapidement:

```bash
# 1. Lancer l'app
php artisan serve
npm run dev

# 2. Admin - Créer partenaire
# http://localhost:8000/login → admin@cabinet.com / Admin@123
# /admin/partners → Nouveau → Remplir → Noter le password

# 3. Partenaire - Login
# http://localhost:8000/partner/login
# Email: labo@biotest.fr / Password: [noté]

# 4. Upload résultat
# Dashboard → Nouveau Résultat → Remplir + PDF → Uploader

# 5. Vérifier RGPD
# ✅ Voir "Patient #1" partout
# ❌ Ne JAMAIS voir de nom
```

---

**✅ Si tous les tests passent → Le Portail Partenaire est 100% fonctionnel !** 🎉
