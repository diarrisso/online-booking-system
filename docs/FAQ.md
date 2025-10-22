# ❓ FAQ - Questions Fréquentes

## Général

### Comment réinitialiser mon mot de passe ?
1. Cliquez sur "Mot de passe oublié" sur la page de connexion
2. Entrez votre email
3. Suivez le lien reçu par email
4. Définissez votre nouveau mot de passe

### Comment activer la 2FA ?
1. Allez dans **Paramètres** > **Sécurité**
2. Cliquez sur **"Activer 2FA"**
3. Scannez le QR code avec Google Authenticator
4. Entrez le code pour confirmer

### L'application est-elle conforme RGPD ?
Oui, 100% conforme avec :
- Export de données (JSON/PDF/ZIP)
- Droit à l'oubli
- Registre des traitements
- Logs d'accès
- Politique de confidentialité

---

## Patients

### Comment ajouter un patient ?
**Admin/Secrétaire :**
1. **Patients** > **Nouveau patient**
2. Remplissez le formulaire
3. **Enregistrer**

### Puis-je fusionner deux dossiers patients ?
Non, pour éviter les erreurs médicales. Contactez l'administrateur.

### Comment supprimer un patient (RGPD) ?
Seul un **admin** peut supprimer un compte patient :
1. Ouvrir le dossier
2. **RGPD** > **Supprimer le compte**
3. Taper "DELETE" pour confirmer

⚠️ **Irréversible** - Toutes les données seront supprimées.

---

## Rendez-vous

### Puis-je modifier un RDV passé ?
Non, mais vous pouvez ajouter des notes.

### Comment annuler en masse ?
Utilisez les filtres pour sélectionner plusieurs RDV, puis **"Actions groupées"** > **"Annuler"**.

### Les patients reçoivent-ils des rappels ?
Oui, automatiquement :
- 📧 Email 24h avant
- 📱 SMS 2h avant (si configuré)

---

## Salle d'attente

### Comment fonctionne le système de priorité ?
Tri automatique :
1. 🔴 **Urgence** (priorité maximale)
2. 🟡 **Haute**
3. 🟢 **Normale**
4. ⚪ **Basse**

### Puis-je changer la priorité après check-in ?
Oui :
1. Cliquez sur le patient
2. **"Modifier priorité"**
3. Sélectionnez la nouvelle priorité

### Le patient ne reçoit pas l'appel
Vérifiez :
- ✅ Système audio activé
- ✅ Haut-parleurs branchés
- ✅ Volume suffisant

---

## Dossiers médicaux

### Qui peut accéder aux dossiers ?
- **Médecins** : Leurs patients uniquement
- **Admin** : Tous (avec traçabilité)
- **Secrétaires** : Lecture seule

### Les modifications sont-elles tracées ?
Oui, tous les accès et modifications sont enregistrés (RGPD).

### Puis-je exporter l'historique patient ?
Oui :
- Format **PDF** : Lisible
- Format **JSON** : Données structurées

---

## Ordonnances & Certificats

### Comment créer un template ?
1. **Ordonnances** > **Templates** > **Nouveau**
2. Nom du template
3. Ajoutez les médicaments standards
4. **Enregistrer**

### Le QR code ne scanne pas
- Vérifiez la résolution du PDF
- Réimprimez si nécessaire
- Le code est valide 90 jours

### Puis-je envoyer par email ?
Oui, automatiquement après génération du PDF.

---

## Inventaire

### Comment configurer les alertes stock ?
1. Ouvrez l'article
2. Définissez le **"Stock minimum"**
3. Vous recevrez une alerte quand quantité ≤ stock minimum

### Gestion des péremptions
Le système alerte automatiquement si :
- ⚠️ Expiration < 3 mois
- 🔴 Expiré

### Commande fournisseur
1. **Inventaire** > **Commandes**
2. **Nouvelle commande**
3. Sélectionnez les articles
4. Générez le bon de commande (PDF)

---

## Facturation

### Comment créer une facture récurrente ?
1. **Factures récurrentes** > **Nouvelle**
2. Configurez la fréquence (mensuelle, etc.)
3. **Enregistrer**

Le système générera automatiquement les factures.

### Puis-je appliquer une réduction ?
Oui, deux types :
- **Montant fixe** : -50€
- **Pourcentage** : -20%

### Export comptable
**Admin** > **Comptabilité** > **Exporter**

Formats disponibles :
- CSV (Excel)
- Écritures comptables
- Rapprochement bancaire

---

## Technique

### L'application est lente
Causes possibles :
1. **Cache** : Videz le cache (`Ctrl+F5`)
2. **Connexion** : Vérifiez votre réseau
3. **Serveur** : Contactez l'admin

### Erreur 500
- Réessayez
- Videz le cache
- Si persistant : contactez le support

### Les emails ne partent pas
Vérifiez la configuration SMTP dans `.env`

### Redis ne fonctionne pas
```bash
# Vérifier le statut
sudo systemctl status redis-server

# Redémarrer si nécessaire
sudo systemctl restart redis-server
```

---

## Mobile (Médecins)

### Comment télécharger l'app ?
- **iOS** : App Store (bientôt)
- **Android** : Google Play (bientôt)

### Synchronisation
Les données se synchronisent automatiquement en temps réel.

### Mode hors ligne
Fonctionnalité prévue dans v2.0.

---

## Sécurité

### Mes données sont-elles sécurisées ?
Oui :
- ✅ Chiffrement SSL/TLS
- ✅ Authentification 2FA
- ✅ Mots de passe hashés (bcrypt)
- ✅ Logs d'accès (RGPD)
- ✅ Backups quotidiens

### Combien de temps sont conservées les données ?
Selon la réglementation :
- **Dossiers médicaux** : 20 ans
- **Factures** : 10 ans
- **Logs d'accès** : 1 an

### Puis-je travailler depuis chez moi ?
Oui, l'application est accessible de n'importe où avec une connexion Internet sécurisée (HTTPS).

---

## Support

### Comment contacter le support ?

**Par ordre de priorité :**

1. **Documentation** : Consultez ce guide
2. **Chat en ligne** : Disponible 9h-18h
3. **Email** : support@cabinet.com
4. **Téléphone** : [Numéro] (urgences uniquement)

**Temps de réponse :**
- Urgent : < 2h
- Normal : < 24h
- Amélioration : Variable

---

## Changelog

### Quelle est la version actuelle ?
**v1.0.0** (15 octobre 2025)

### Où voir les nouveautés ?
Consultez le [CHANGELOG.md](CHANGELOG.md)

---

Cette FAQ ne répond pas à votre question ? 
📧 Contactez-nous : support@cabinet.com
