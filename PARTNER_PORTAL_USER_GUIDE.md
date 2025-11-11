# 📘 GUIDE UTILISATEUR - PORTAIL PARTENAIRES EXTERNES

## 🎯 Vue d'ensemble

Le **Portail Partenaires Externes** permet au cabinet médical de collaborer avec des laboratoires d'analyses, centres d'imagerie, pharmacies et autres partenaires externes. Ce système modulable permet de :

- ✅ Créer des comptes pour **plusieurs partenaires** (illimité)
- ✅ Chaque partenaire a son **propre login sécurisé**
- ✅ Les partenaires peuvent **uploader des résultats** (PDF)
- ✅ **Protection RGPD stricte** : les partenaires ne voient que les IDs patients
- ✅ Gestion centralisée par l'administrateur

---

## 👥 POUR LES ADMINISTRATEURS

### 📍 Accéder à la gestion des partenaires

**Depuis le dashboard admin** :
1. Connectez-vous comme administrateur : `http://localhost:8000/login`
   - Email : `admin@cabinet.com`
   - Mot de passe : `Admin@123`

2. **Option 1** : Menu latéral
   - Cliquez sur **"Partenaires Externes"** dans la sidebar
   - Puis **"Gestion des Partenaires"**

3. **Option 2** : URL directe
   - Accédez directement à : `http://localhost:8000/admin/partners`

---

### ➕ Créer un nouveau partenaire

#### Étape 1 : Ouvrir le formulaire
1. Sur la page de gestion des partenaires
2. Cliquez sur le bouton **"Nouveau Partenaire"** (en haut à droite)

#### Étape 2 : Remplir les informations

**Section 1 : Type & Identité**
```
┌─────────────────────────────────────────┐
│ Type de Partenaire *                    │
│ ▼ Sélectionner un type                  │
│   → Laboratoire d'Analyses              │
│   → Centre d'Imagerie                   │
│   → Pharmacie                           │
│   → Fournisseur                         │
│   → Autre                               │
└─────────────────────────────────────────┘

┌─────────────────────────────────────────┐
│ Nom du Partenaire *                     │
│ Laboratoire BioTest                     │
└─────────────────────────────────────────┘

┌─────────────────────────────────────────┐
│ Raison Sociale *                        │
│ BioTest SAS                             │
└─────────────────────────────────────────┘

┌─────────────────────────────────────────┐
│ Numéro SIRET *                          │
│ 12345678901234                          │
└─────────────────────────────────────────┘
```

**Section 2 : Contact**
```
┌─────────────────────────────────────────┐
│ Nom du Contact *                        │
│ Marie Dupont                            │
└─────────────────────────────────────────┘

┌─────────────────────────────────────────┐
│ Email de Contact *                      │
│ contact@biotest.fr                      │
└─────────────────────────────────────────┘

┌─────────────────────────────────────────┐
│ Téléphone *                             │
│ 01 23 45 67 89                          │
└─────────────────────────────────────────┘
```

**Section 3 : Identifiants de Connexion**
```
┌─────────────────────────────────────────┐
│ Email de Connexion *                    │
│ labo@biotest.fr                         │
│                                         │
│ ⚠️ Cet email sera utilisé pour la      │
│    connexion au portail partenaire     │
└─────────────────────────────────────────┘
```

**Section 4 : Adresse (Optionnel)**
```
┌─────────────────────────────────────────┐
│ Adresse                                 │
│ 123 Rue de la Santé                     │
└─────────────────────────────────────────┘

┌───────────────────┐ ┌──────────────────┐
│ Ville             │ │ Code Postal      │
│ Paris             │ │ 75001            │
└───────────────────┘ └──────────────────┘

┌─────────────────────────────────────────┐
│ Pays                                    │
│ France                                  │
└─────────────────────────────────────────┘

┌─────────────────────────────────────────┐
│ Site Web (Optionnel)                    │
│ https://www.biotest.fr                  │
└─────────────────────────────────────────┘
```

#### Étape 3 : Créer le partenaire
1. Cliquez sur **"Créer le Partenaire"**

2. ✅ **MESSAGE IMPORTANT** s'affiche :
   ```
   ✓ Partenaire créé avec succès !

   📝 Mot de passe temporaire : AbC123XyZ456

   ⚠️ IMPORTANT : Notez ce mot de passe et
      communiquez-le au partenaire de manière sécurisée.
      Ce mot de passe ne sera plus affiché.
   ```

3. **COPIEZ LE MOT DE PASSE** immédiatement !

#### Étape 4 : Transmettre les identifiants au partenaire

**Email type à envoyer** :
```
Objet : Accès au Portail Partenaire - Cabinet Médical

Bonjour,

Votre compte partenaire a été créé avec succès.

🔐 IDENTIFIANTS DE CONNEXION
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
URL d'accès : http://localhost:8000/partner/login
Email       : labo@biotest.fr
Mot de passe: AbC123XyZ456

⚠️ Pour des raisons de sécurité, nous vous recommandons
   de changer votre mot de passe après la première connexion.

Cordialement,
L'équipe du Cabinet Médical
```

---

### 👀 Consulter les partenaires existants

Sur la page **`/admin/partners`**, vous verrez :

```
╔═══════════════════════════════════════════════════════════╗
║  📊 STATISTIQUES                                          ║
╠═══════════════════════════════════════════════════════════╣
║  Total Partenaires: 5  │  Actifs: 4  │  Inactifs: 1      ║
║  Laboratoires: 3       │  Imagerie: 2                     ║
╚═══════════════════════════════════════════════════════════╝

╔═══════════════════════════════════════════════════════════╗
║  🔍 FILTRES                                               ║
╠═══════════════════════════════════════════════════════════╣
║  [Rechercher...]  [Type ▼]  [Statut ▼]  [Filtrer]        ║
╚═══════════════════════════════════════════════════════════╝

╔══════════════════════════════════════════════════════════════════╗
║  LISTE DES PARTENAIRES                                           ║
╠══════════════════════════════════════════════════════════════════╣
║  Nom                │ Type          │ Contact        │ Actions   ║
╠──────────────────────────────────────────────────────────────────╣
║  🏥 Lab BioTest     │ Laboratoire   │ labo@bio.fr    │ 👁️ ✏️ 🔄  ║
║  🏥 Centre ImagiX   │ Imagerie      │ img@imag.fr    │ 👁️ ✏️ 🔄  ║
║  🏥 Pharma Plus     │ Pharmacie     │ pharma@ph.fr   │ 👁️ ✏️ 🔄  ║
╚══════════════════════════════════════════════════════════════════╝
```

**Actions disponibles** :
- 👁️ **Voir** : Consulter les détails et statistiques
- ✏️ **Modifier** : Éditer les informations
- 🔄 **Réinitialiser MDP** : Générer un nouveau mot de passe
- ✅/❌ **Activer/Désactiver** : Bloquer/Débloquer l'accès
- 🗑️ **Supprimer** : Supprimer définitivement

---

### 🔧 Gérer un partenaire existant

#### Option 1 : Voir les détails
1. Cliquez sur l'icône **👁️ Voir**
2. Vous verrez :
   - Statistiques d'utilisation (résultats uploadés, ce mois, cette semaine)
   - Informations complètes
   - Dernière connexion (date, heure, IP)
   - Statut actuel

#### Option 2 : Modifier les informations
1. Cliquez sur l'icône **✏️ Modifier**
2. Modifiez les champs souhaités
3. **Note** : L'email de connexion peut être modifié
4. Cliquez **"Enregistrer les modifications"**

#### Option 3 : Réinitialiser le mot de passe
1. Cliquez sur **"Réinitialiser MDP"** ou le menu ︙
2. Confirmez l'action
3. Un **nouveau mot de passe** s'affiche
4. **Copiez-le** et transmettez-le au partenaire

```
✓ Mot de passe réinitialisé avec succès !

📝 Nouveau mot de passe : XyZ789AbC123

⚠️ Communiquez ce mot de passe au partenaire.
```

#### Option 4 : Désactiver temporairement
1. Cliquez sur **"Désactiver"**
2. Le partenaire ne pourra **plus se connecter**
3. Ses données restent **conservées**
4. Pour réactiver : cliquez sur **"Activer"**

**Cas d'usage** :
- Suspension temporaire du contrat
- Problème de sécurité
- Changement de partenaire

---

### 📊 Consulter les statistiques

Sur la page de détails d'un partenaire, vous verrez :

```
╔════════════════════════════════════════════════════════════╗
║  📈 STATISTIQUES D'UTILISATION                             ║
╠════════════════════════════════════════════════════════════╣
║  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐    ║
║  │ Total        │  │ En Attente   │  │ Ce Mois      │    ║
║  │ 156 résultats│  │ 12 résultats │  │ 45 résultats │    ║
║  └──────────────┘  └──────────────┘  └──────────────┘    ║
║                                                            ║
║  ┌──────────────────────────────────────────────────────┐ ║
║  │ Cette Semaine : 18 résultats                         │ ║
║  └──────────────────────────────────────────────────────┘ ║
╚════════════════════════════════════════════════════════════╝

╔════════════════════════════════════════════════════════════╗
║  🔐 DERNIÈRE CONNEXION                                     ║
╠════════════════════════════════════════════════════════════╣
║  Date : 10/11/2025 à 14:32                                 ║
║  IP   : 192.168.1.45                                       ║
╚════════════════════════════════════════════════════════════╝
```

---

## 🔐 POUR LES PARTENAIRES EXTERNES

### 🚪 Se connecter au portail

#### Étape 1 : Accéder à la page de connexion
```
URL : http://localhost:8000/partner/login
```

**Depuis la page d'accueil** :
- Scrollez jusqu'au footer
- Section **"Partenaires"**
- Cliquez sur **"Connexion Partenaire"**

#### Étape 2 : Entrer les identifiants
```
┌─────────────────────────────────────────┐
│  🏢 PORTAIL PARTENAIRE                  │
├─────────────────────────────────────────┤
│                                         │
│  Email                                  │
│  ┌───────────────────────────────────┐ │
│  │ labo@biotest.fr                   │ │
│  └───────────────────────────────────┘ │
│                                         │
│  Mot de passe                           │
│  ┌───────────────────────────────────┐ │
│  │ ••••••••••••                      │ │
│  └───────────────────────────────────┘ │
│                                         │
│  ☑️ Se souvenir de moi                  │
│                                         │
│  [ Se Connecter ]                       │
│                                         │
│  ℹ️ Contactez l'administration pour     │
│     obtenir vos identifiants           │
└─────────────────────────────────────────┘
```

#### Étape 3 : Accéder au dashboard
Après connexion, vous êtes redirigé vers :
```
http://localhost:8000/partner/dashboard
```

---

### 📊 Utiliser le dashboard partenaire

**Vue d'ensemble** :
```
╔════════════════════════════════════════════════════════════╗
║  🏥 Laboratoire BioTest                     [Déconnexion]  ║
╠════════════════════════════════════════════════════════════╣
║  📈 VOS STATISTIQUES                                       ║
║  ┌────────────┐ ┌────────────┐ ┌────────────┐ ┌─────────┐║
║  │ Total      │ │ En Attente │ │ Ce Mois    │ │ Semaine │║
║  │ 156        │ │ 12         │ │ 45         │ │ 18      │║
║  └────────────┘ └────────────┘ └────────────┘ └─────────┘║
╠════════════════════════════════════════════════════════════╣
║  🎯 ACTIONS RAPIDES                                        ║
║  ┌──────────────────────┐  ┌─────────────────────────┐   ║
║  │ 📤 Uploader un       │  │ 📋 Consulter les        │   ║
║  │    Résultat          │  │    Résultats            │   ║
║  └──────────────────────┘  └─────────────────────────┘   ║
╠════════════════════════════════════════════════════════════╣
║  📋 RÉSULTATS RÉCENTS                                      ║
║  Référence      Patient    Type         Date      Statut  ║
║  LAB-ABC123     Patient #1 Hématologie  10/11/25  ✓ Lu    ║
║  LAB-XYZ789     Patient #5 Biochimie    09/11/25  ⏳ Att. ║
║  LAB-DEF456     Patient #2 Scanner      08/11/25  ✓ Validé║
╚════════════════════════════════════════════════════════════╝
```

---

### 📤 Uploader un résultat

#### Étape 1 : Accéder au formulaire
- Cliquez sur **"Nouveau Résultat"** (bouton bleu en haut)
- OU cliquez sur la carte **"Uploader un Résultat"**

#### Étape 2 : Remplir le formulaire

**Section 1 : Identification**
```
┌─────────────────────────────────────────┐
│ Patient *                               │
│ ▼ Sélectionner un patient               │
│   → Patient #1 🔒                       │
│   → Patient #2 🔒                       │
│   → Patient #5 🔒                       │
└─────────────────────────────────────────┘

⚠️ RGPD : Seul l'ID du patient est visible
          pour protéger les données personnelles

┌─────────────────────────────────────────┐
│ Numéro de Prescription (optionnel)      │
│ 12345                                   │
└─────────────────────────────────────────┘
```

**Section 2 : Informations sur l'Analyse**
```
┌─────────────────────────────────────────┐
│ Type d'Analyse *                        │
│ ▼ Sélectionner un type                  │
│   → Biologie                            │
│   → Hématologie                         │
│   → Biochimie                           │
│   → Microbiologie                       │
│   → Immunologie                         │
│   → Radiologie                          │
│   → Scanner (CT)                        │
│   → IRM                                 │
│   → Échographie                         │
│   → Mammographie                        │
│   → Autre                               │
└─────────────────────────────────────────┘

┌─────────────────────────────────────────┐
│ Nom de l'Analyse *                      │
│ Hématologie complète                    │
└─────────────────────────────────────────┘

┌──────────────────────┐ ┌───────────────┐
│ Date du Test *       │ │ Date Résultat*│
│ [10/11/2025]        │ │ [11/11/2025]  │
└──────────────────────┘ └───────────────┘

┌─────────────────────────────────────────┐
│ Commentaires (optionnel)                │
│ Résultats dans les normes              │
│                                         │
└─────────────────────────────────────────┘

☑️ Marquer comme URGENT (résultat critique)
```

**Section 3 : Fichier PDF**
```
┌─────────────────────────────────────────┐
│                                         │
│         📄                              │
│    Cliquez pour uploader               │
│    ou glissez-déposez                  │
│                                         │
│    PDF uniquement, max 10MB            │
│                                         │
└─────────────────────────────────────────┘

ℹ️ Format requis :
   • PDF uniquement
   • Taille max : 10MB
   • Lisible et de bonne qualité
```

#### Étape 3 : Valider l'upload
1. Vérifiez toutes les informations
2. Cliquez sur **"Uploader le Résultat"**
3. Un message de succès s'affiche avec la **référence** :

```
✓ Résultat uploadé avec succès !
  Référence : LAB-ABC12345

Le résultat est maintenant disponible pour le cabinet médical.
```

---

### 📋 Consulter vos résultats

Sur la page **`/partner/results`** :

```
╔════════════════════════════════════════════════════════════╗
║  🔍 FILTRES                                                ║
╠════════════════════════════════════════════════════════════╣
║  [Rechercher par référence...]  [Statut ▼]  [Filtrer]     ║
╚════════════════════════════════════════════════════════════╝

╔════════════════════════════════════════════════════════════╗
║  📋 LISTE DES RÉSULTATS (156)                              ║
╠════════════════════════════════════════════════════════════╣
║  Référence   Patient    Type         Date      Statut      ║
╠────────────────────────────────────────────────────────────╣
║  LAB-ABC123  Patient #1 Hématologie  10/11/25 ✓ Lu        ║
║  LAB-XYZ789  Patient #5 Biochimie    09/11/25 ⏳ En attente║
║  LAB-DEF456  Patient #2 Scanner      08/11/25 ✓ Validé    ║
║  LAB-GHI111  Patient #3 IRM     🔴  07/11/25 ✓ Lu (Urgent)║
╚════════════════════════════════════════════════════════════╝

< Précédent  [ 1 ] [ 2 ] [ 3 ]  Suivant >
```

**Signification des statuts** :
- ⏳ **En attente** : Non encore consulté par le médecin
- ✓ **Lu** : Consulté par le médecin
- ✓ **Validé** : Validé et intégré au dossier patient
- ❌ **Rejeté** : Résultat rejeté (rare)

**Actions disponibles** :
- 👁️ **Voir** : Consulter les détails
- 📥 **Télécharger** : Récupérer le PDF original

---

### 🔍 Voir les détails d'un résultat

Cliquez sur un résultat pour voir :

```
╔════════════════════════════════════════════════════════════╗
║  📄 RÉSULTAT : LAB-ABC123                                  ║
╠════════════════════════════════════════════════════════════╣
║  Référence : LAB-ABC123                                    ║
║  Statut    : ✓ Lu                    [📥 Télécharger PDF] ║
║                                                            ║
║  🧪 INFORMATIONS SUR L'ANALYSE                             ║
║  Type           : Hématologie                              ║
║  Nom            : Hématologie complète                     ║
║  Date du test   : 10/11/2025                               ║
║  Date du résultat: 11/11/2025                              ║
║                                                            ║
║  🔒 IDENTIFICATION PATIENT (RGPD)                          ║
║  Patient ID     : Patient #1                               ║
║  ⚠️ Seul l'ID est visible pour protéger les données       ║
║     personnelles conformément au RGPD                      ║
║                                                            ║
║  💬 COMMENTAIRES                                           ║
║  Résultats dans les normes                                 ║
║                                                            ║
║  📊 MÉTADONNÉES                                            ║
║  Uploadé le : 11/11/2025 à 14:32                           ║
║  Par        : Laboratoire BioTest                          ║
╚════════════════════════════════════════════════════════════╝
```

---

## 🔐 PROTECTION RGPD

### Principe de base
Les partenaires externes **NE VOIENT JAMAIS** :
- ❌ Nom du patient
- ❌ Prénom du patient
- ❌ Adresse
- ❌ Téléphone
- ❌ Email
- ❌ Date de naissance
- ❌ Toute information personnelle

### Ce que les partenaires voient
- ✅ **Patient #1**, **Patient #2**, etc. (ID anonymisé uniquement)
- ✅ Les résultats qu'ils ont uploadés eux-mêmes
- ✅ Les dates et types d'analyses

### Messages RGPD affichés
Partout dans l'interface partenaire :
```
┌─────────────────────────────────────────┐
│ 🔒 Protection RGPD                      │
│                                         │
│ Conformément au RGPD, seul l'ID du     │
│ patient est visible. Aucune donnée     │
│ personnelle identifiable n'est         │
│ accessible aux partenaires externes.   │
└─────────────────────────────────────────┘
```

---

## ⚙️ GESTION MODULAIRE

### Ajouter de nouveaux types de partenaires

Le système est **extensible**. Vous pouvez ajouter :
- 🏥 Cliniques partenaires
- 🚑 Services d'ambulances
- 💊 Réseaux de pharmacies
- 🏨 Maisons de retraite
- 💉 Centres de vaccination
- 🔬 Laboratoires de recherche

**Processus** :
1. Même formulaire de création
2. Choisissez le type approprié ou "Autre"
3. Le partenaire a immédiatement accès

### Permissions par type (futur)
Possibilité d'ajouter des permissions spécifiques :
- Laboratoires → Upload résultats analyses
- Pharmacies → Accès prescriptions
- Imagerie → Upload radiographies
- Fournisseurs → Gestion stocks

---

## 📞 SUPPORT & ASSISTANCE

### Pour les administrateurs
- **Documentation technique** : `PARTNER_PORTAL_IMPLEMENTATION_SUMMARY.md`
- **Guide de test** : `PARTNER_PORTAL_TEST_GUIDE.md`

### Pour les partenaires
Contactez l'administration du cabinet médical :
- Email : admin@cabinet.com
- Téléphone : [à définir]

### Questions fréquentes

**Q : J'ai perdu mon mot de passe**
R : Contactez l'administrateur qui peut le réinitialiser

**Q : Je ne peux pas me connecter**
R : Vérifiez que votre compte est actif (contactez l'admin)

**Q : Puis-je voir tous les patients ?**
R : Non, vous ne voyez que les IDs anonymisés (RGPD)

**Q : Puis-je modifier un résultat uploadé ?**
R : Non, les résultats sont immuables une fois uploadés

**Q : Combien de résultats puis-je uploader ?**
R : Illimité

---

## 🎯 RÉSUMÉ RAPIDE

### Pour créer un partenaire (Admin)
```bash
1. /admin/partners → Nouveau Partenaire
2. Remplir le formulaire
3. Noter le mot de passe temporaire
4. Transmettre les identifiants au partenaire
```

### Pour se connecter (Partenaire)
```bash
1. /partner/login
2. Email + Mot de passe reçu
3. Dashboard → Uploader résultats
```

### RGPD
```bash
✅ Partenaires voient : Patient #ID
❌ Partenaires ne voient JAMAIS : noms, adresses, etc.
```

---

**✅ Système 100% fonctionnel et prêt à l'emploi !**

*Dernière mise à jour : 11/11/2025*
