# 📘 Guide Utilisateur - Administrateur

## Table des matières
1. [Connexion](#connexion)
2. [Dashboard](#dashboard)
3. [Gestion des patients](#gestion-des-patients)
4. [Gestion des rendez-vous](#gestion-des-rendez-vous)
5. [Gestion des médecins](#gestion-des-médecins)
6. [Salle d'attente](#salle-dattente)
7. [Inventaire médical](#inventaire-médical)
8. [Facturation](#facturation)
9. [RGPD](#rgpd)

---

## Connexion

1. Accédez à l'URL de l'application
2. Entrez vos identifiants admin
3. Si la 2FA est activée, entrez le code

**Compte de test :**
- Email: `admin@cabinet.com`
- Mot de passe: `Admin@123`

---

## Dashboard

Le dashboard affiche en temps réel :

### Statistiques clés
- **Consultations du jour** : Nombre de rendez-vous aujourd'hui
- **Patients actifs** : Nombre total de patients
- **Chiffre d'affaires** : CA mensuel et annuel
- **Salle d'attente** : Patients en attente

### Graphiques interactifs
- **Graphique linéaire** : Évolution des consultations
- **Graphique barres** : Répartition par type de consultation
- **Graphique circulaire** : Répartition des paiements

**Filtres disponibles :**
- Période : Jour / Semaine / Mois / Année
- Type de consultation
- Médecin

---

## Gestion des patients

### Créer un nouveau patient

1. Cliquez sur **"Patients"** dans le menu
2. Cliquez sur **"Nouveau patient"**
3. Remplissez le formulaire :
   - Informations personnelles (nom, prénom, email)
   - Date de naissance
   - Adresse complète
   - Téléphone
   - Numéro sécurité sociale
   - Contact d'urgence
   - Groupe sanguin
   - Allergies
   - Antécédents médicaux

4. Cliquez sur **"Enregistrer"**

### Consulter un dossier patient

1. Accédez à **"Patients"**
2. Cliquez sur le patient souhaité
3. Vous verrez :
   - Informations personnelles
   - Historique des consultations
   - Ordonnances
   - Certificats médicaux
   - Factures
   - Documents uploadés

### Modifier un patient

1. Ouvrez le dossier patient
2. Cliquez sur **"Modifier"**
3. Modifiez les informations
4. Cliquez sur **"Sauvegarder"**

### Supprimer un patient (RGPD)

⚠️ **ATTENTION** : Cette action est irréversible

1. Ouvrez le dossier patient
2. Cliquez sur **"RGPD"** > **"Supprimer le compte"**
3. Tapez **"DELETE"** pour confirmer
4. Indiquez la raison (optionnel)
5. Validez

Toutes les données seront supprimées de manière permanente.

---

## Gestion des rendez-vous

### Créer un rendez-vous

1. Cliquez sur **"Rendez-vous"** > **"Nouveau"**
2. Sélectionnez :
   - Patient (ou créez-en un nouveau)
   - Médecin
   - Date et heure
   - Type de consultation
   - Durée
3. Ajoutez des notes si nécessaire
4. Cliquez sur **"Enregistrer"**

### Modifier un rendez-vous

1. Accédez au rendez-vous
2. Cliquez sur **"Modifier"**
3. Changez les informations
4. **"Sauvegarder"**

### Annuler un rendez-vous

1. Ouvrez le rendez-vous
2. Cliquez sur **"Annuler"**
3. Confirmez l'annulation
4. Le patient recevra une notification automatique

---

## Salle d'attente

### Check-in manuel

1. Accédez à **"Salle d'attente"**
2. Cherchez le patient
3. Cliquez sur **"Enregistrer arrivée"**
4. Sélectionnez la priorité :
   - 🟢 Normal
   - 🟡 Haute
   - 🔴 Urgence
5. Ajoutez des notes si nécessaire

### Système de priorité

Les patients sont triés automatiquement :
1. **Urgence** (rouge) - priorité maximale
2. **Haute** (jaune)
3. **Normal** (vert)
4. **Basse** (gris)

### Appeler un patient

**Option 1 - Appel manuel :**
1. Cliquez sur le patient
2. **"Appeler pour consultation"**

**Option 2 - Appel automatique par priorité :**
1. Cliquez sur **"Appeler le prochain patient"**
2. Le système sélectionnera automatiquement selon la priorité

### Terminer une consultation

1. Patient en consultation
2. Cliquez sur **"Terminer"**
3. Ajoutez des notes (optionnel)
4. Validez

---

## Inventaire médical

### Ajouter un article

1. **"Inventaire"** > **"Nouvel article"**
2. Remplissez :
   - Nom de l'article
   - Catégorie
   - Quantité
   - Stock minimum (pour alertes)
   - Date d'expiration
   - Fournisseur
   - Prix unitaire
3. **"Enregistrer"**

### Alertes stock

Le système vous alerte automatiquement pour :
- ⚠️ Stock faible (quantité ≤ stock minimum)
- 📅 Expiration proche (< 3 mois)

### Ajuster le stock

1. Ouvrez l'article
2. **"Ajuster stock"**
3. Choisissez :
   - **Entrée** (réception)
   - **Sortie** (utilisation)
4. Indiquez la quantité
5. Ajoutez une raison
6. Validez

---

## Facturation

### Créer une facture

1. **"Factures"** > **"Nouvelle facture"**
2. Sélectionnez le patient
3. Ajoutez des lignes :
   - Description
   - Quantité
   - Prix unitaire
4. Appliquez une réduction (si nécessaire)
5. **"Générer la facture"**

### Factures récurrentes

Pour les abonnements ou traitements réguliers :

1. **"Factures récurrentes"** > **"Nouvelle"**
2. Configurez :
   - Patient
   - Montant
   - Fréquence (mensuelle, trimestrielle, annuelle)
   - Date de début
   - Date de fin (optionnel)
   - Nombre max d'occurrences (optionnel)
3. **"Enregistrer"**

Le système générera automatiquement les factures selon la fréquence choisie.

### Enregistrer un paiement

1. Ouvrez la facture
2. **"Enregistrer un paiement"**
3. Choisissez la méthode :
   - Espèces
   - Carte bancaire
   - Virement
   - Chèque
4. Indiquez le montant
5. Validez

---

## RGPD

### Exporter les données d'un patient

1. Ouvrez le dossier patient
2. **"RGPD"** > **"Exporter les données"**
3. Choisissez le format :
   - **JSON** : Données structurées
   - **PDF** : Document lisible
   - **ZIP** : JSON + tous les documents
4. Téléchargez l'export

### Registre des traitements

Accédez à **"RGPD"** > **"Registre des traitements"**

Vous y trouverez :
- Liste complète des traitements de données
- Base légale de chaque traitement
- Durée de conservation
- Mesures de sécurité

### Politique de confidentialité

**"RGPD"** > **"Politique de confidentialité"**

Document à présenter aux patients expliquant :
- Quelles données sont collectées
- Pourquoi elles sont collectées
- Combien de temps elles sont conservées
- Les droits des patients

---

## Astuces & Raccourcis

### Recherche rapide
Utilisez **Ctrl+K** (ou Cmd+K sur Mac) pour ouvrir la recherche rapide globale.

### Notifications
- Cliquez sur l'icône 🔔 pour voir toutes les notifications
- Les notifications critiques s'affichent automatiquement

### Aide contextuelle
Cliquez sur **"?"** dans chaque page pour obtenir de l'aide contextuelle.

---

## Support

En cas de problème :
1. Consultez la [FAQ](FAQ.md)
2. Contactez le support technique
3. Email: support@cabinet.com

**Version:** 1.0.0  
**Dernière mise à jour:** 15 octobre 2025
