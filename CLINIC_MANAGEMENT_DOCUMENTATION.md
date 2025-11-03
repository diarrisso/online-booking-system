# Documentation - Gestion de Clinique & Cabinet Médical

> Documentation complète du système de gestion pour cliniques et cabinets médicaux
> Version: 1.0 | Date: 26 Octobre 2025

## Table des Matières

1. [Vue d'Ensemble](#vue-densemble)
2. [Configuration Initiale](#configuration-initiale)
3. [Gestion des Tarifs](#gestion-des-tarifs)
4. [Gestion des Hospitalisations](#gestion-des-hospitalisations)
5. [Bloc Opératoire](#bloc-opératoire)
6. [Maternité](#maternité)
7. [Service des Urgences](#service-des-urgences)
8. [Gestion du Personnel](#gestion-du-personnel)
9. [Assurance Maladie Allemande](#assurance-maladie-allemande)
10. [Partenaires Externes](#partenaires-externes)
11. [Facturation Automatique](#facturation-automatique)
12. [API Endpoints](#api-endpoints)

---

## Vue d'Ensemble

Le système propose deux modes de fonctionnement configurables :

### 🏥 Mode Clinique
- Gestion des hospitalisations
- Bloc opératoire
- Salles d'accouchement
- Service des urgences
- Gestion des chambres et lits
- Personnel médical et infirmier

### 🏢 Mode Cabinet Privé
- Consultations externes
- Prise de rendez-vous
- Dossiers médicaux
- Prescriptions et certificats
- Gestion simple des patients

### Marchés Cibles

| Pays | Type | Devise | TVA | Caractéristiques |
|------|------|---------|-----|------------------|
| 🇩🇪 Allemagne | Cabinet privé | EUR | 19% | GOÄ/EBM, Assurance maladie (GKV/PKV) |
| 🇬🇳 Guinée | Clinique | GNF | 18% | Paiement avant consultation, Services exempts de TVA |
| 🇫🇷 France | Cabinet/Clinique | EUR | 20% | CPAM, Mutuelles |

---

## Configuration Initiale

### 1. Exécuter les Migrations

```bash
# Migrer toutes les tables
php artisan migrate

# Vérifier l'état des migrations
php artisan migrate:status
```

### 2. Initialiser les Données par Défaut

```bash
# Paramètres de l'application (pays, devise, TVA)
php artisan db:seed --class=ApplicationSettingsSeeder

# Tarifs des services médicaux
php artisan db:seed --class=ServicePricingSeeder
```

### 3. Accéder aux Paramètres

**Navigation:** Admin → Paramètres → Configuration Générale

**URL:** `/admin/settings/application`

**Configuration disponible:**
- Type d'établissement (Clinique / Cabinet privé)
- Nom de l'établissement
- Pays et devise
- Taux de TVA par défaut
- Langues activées
- Fonctionnalités clinique (ON/OFF)

---

## Gestion des Tarifs

### Vue d'Ensemble

Le module de tarification permet de :
- Définir les prix des services médicaux
- Gérer les tarifs par médecin
- Créer des packages de services
- Appliquer des remises
- Suivre l'historique des prix

### Navigation

**Menu:** Admin → Clinique → Tarification
**URL:** `/admin/pricing`

### Types de Services

| Catégorie | Exemples | Nécessite |
|-----------|----------|-----------|
| `consultation` | Consultation générale, spécialisée | - |
| `procedure` | Petite chirurgie, biopsie | - |
| `surgery` | Appendicectomie, césarienne | Chambre + Anesthésie |
| `imaging` | Échographie, Radiographie | - |
| `laboratory` | Bilan sanguin, Analyse urine | - |
| `emergency` | Admission urgence | - |
| `hospitalization` | Séjour hospitalier | Chambre |

### Créer un Service

**URL:** `/admin/pricing/create`

```php
// Exemple: Consultation spécialisée (Allemagne)
Service Code: CONS-002
Service Name: Consultation spécialisée
Category: consultation
Base Price: 75.00 EUR
VAT Rate: 19%
GOÄ Code: 1 (pour Allemagne)
```

### Tarifs Personnalisés par Médecin

**URL:** `/admin/pricing/doctor-overrides`

Permet de définir des tarifs spécifiques pour certains médecins :

```php
// Dr. Dupont pratique des tarifs supérieurs
Service: Consultation spécialisée
Doctor: Dr. Jean Dupont
Custom Price: 95.00 EUR (au lieu de 75.00 EUR)
Valid From: 2025-10-26
Valid Until: 2026-12-31
```

### Packages de Services

**URL:** `/admin/pricing/packages`

Créer des forfaits combinant plusieurs services :

```php
Package: "Bilan de santé complet"
Services:
  - Consultation générale (45.00 EUR)
  - Bilan sanguin complet (125.00 EUR)
  - Électrocardiogramme (60.00 EUR)
Total: 230.00 EUR
Package Price: 199.00 EUR (économie: 31.00 EUR)
```

### Remises

**URL:** `/admin/pricing/discounts`

```php
Discount Code: SENIOR20
Type: percentage
Value: 20%
Applicable to: consultations, procedures
Valid From: 2025-01-01
Valid Until: 2025-12-31
Max Uses: 1000
```

### Historique des Prix

Le système enregistre automatiquement tous les changements de prix :

```php
// Consultation changée de 40€ à 45€
Changed By: admin@cabinet.com
Change Date: 2025-10-26 10:30:00
Old Price: 40.00 EUR
New Price: 45.00 EUR
Reason: "Ajustement inflation 2025"
```

---

## Gestion des Hospitalisations

### Vue d'Ensemble

Module complet pour gérer les admissions, séjours et sorties des patients hospitalisés.

### Navigation

**Menu:** Admin → Clinique → Hospitalisations
**URL:** `/admin/hospitalizations`

### Architecture

```
Bâtiment (Building)
  └─ Département/Service (Department)
      └─ Chambre (Room)
          └─ Lit (Bed)
              └─ Patient hospitalisé
```

### Tableau de Bord

Statistiques en temps réel :
- 🛏️ Hospitalisations actives
- 👥 Admissions aujourd'hui
- 🏠 Sorties aujourd'hui
- 📊 Durée moyenne de séjour

### Créer une Admission

**URL:** `/admin/hospitalizations/create`

```php
Patient: Jean Martin
Médecin traitant: Dr. Dupont
Département: Médecine Générale
Chambre: 102 (Chambre double)
Lit: Lit A

Admission:
  Date/Heure: 2025-10-26 08:30
  Type: scheduled (programmée)
  Motif: surgical (chirurgical)
  Diagnostic: "Appendicite aiguë"

Constantes à l'admission:
  Tension: 120/80
  Fréquence cardiaque: 75 bpm
  Température: 37.2°C
```

### Types d'Admission

| Type | Description | Cas d'usage |
|------|-------------|-------------|
| `emergency` | Urgence | Patient admis via urgences |
| `scheduled` | Programmée | Chirurgie planifiée |
| `transfer` | Transfert | Transfert d'un autre établissement |
| `observation` | Observation | Surveillance post-urgence |

### Transférer un Patient

**URL:** `/admin/hospitalizations/{id}/transfer`

```php
De: Département Urgences, Chambre 201, Lit A
Vers: Département Chirurgie, Chambre 304, Lit B
Raison: "Transfert pour intervention chirurgicale"
Autorisé par: Dr. Dupont
```

### Notes Infirmières

Les infirmières peuvent ajouter des observations pendant le séjour :

```php
Type de note:
  - admission: Note d'admission
  - vital_signs: Relevé constantes
  - medication: Administration médicaments
  - observation: Observation générale
  - care: Soins effectués
  - incident: Incident/événement
  - discharge: Note de sortie

Exemple:
Date/Heure: 2025-10-26 14:00
Type: vital_signs
Contenu: "Patient stable, bon état général"
Constantes:
  - Tension: 118/78
  - FC: 72 bpm
  - Température: 36.9°C
  - SpO2: 98%
```

### Sortir un Patient

**URL:** `/admin/hospitalizations/{id}/discharge`

```php
Date/Heure de sortie: 2025-10-28 10:00
Type de sortie: home (retour domicile)
Diagnostic de sortie: "Appendicectomie réussie, récupération normale"
Instructions: "Repos 2 semaines, RDV contrôle dans 10 jours"
Durée totale: 2 jours
Coût total: 1,250.00 EUR

Options:
  ☑ Générer facture automatiquement
  ☑ Envoyer instructions par email
```

### Types de Sortie

| Type | Description |
|------|-------------|
| `home` | Retour domicile |
| `transfer` | Transfert autre établissement |
| `deceased` | Décédé |
| `against_advice` | Sortie contre avis médical |

### Tableau des Chambres

**URL:** `/admin/hospitalizations/rooms/dashboard`

Vue d'ensemble de l'occupation des chambres :

```
┌─────────────────────────────────────────┐
│ Médecine Générale (Bâtiment A, 2ème)   │
├──────┬──────────────┬──────────┬────────┤
│ 101  │ Single       │ 1/1      │ Occupé │
│ 102  │ Double       │ 2/2      │ Occupé │
│ 103  │ Double       │ 0/2      │ Libre  │
│ 104  │ Shared (4)   │ 3/4      │ Occupé │
│ 105  │ VIP          │ 0/1      │ Libre  │
└──────┴──────────────┴──────────┴────────┘
```

### Inventaire des Chambres

**URL:** `/admin/hospitalizations/rooms/{id}/inventory`

Suivi de l'équipement par chambre :

```php
Catégories:
  - bedding: Literie (draps, couvertures)
  - furniture: Mobilier (chaises, tables)
  - medical_equipment: Équipement médical (moniteurs, perfusions)
  - hygiene: Hygiène (désinfectants, protections)
  - electronics: Électronique (TV, téléphone)

Exemple:
Chambre 102:
  - Draps: 4 unités (Bon état)
  - Moniteur cardiaque: 1 unité (Bon état)
  - Fauteuil roulant: 1 unité (Entretien nécessaire)
  Dernière vérification: 2025-10-25
  Prochaine vérification: 2025-11-01
```

### Nettoyage des Chambres

**URL:** `/admin/hospitalizations/rooms/{id}/cleaning`

```php
Type de nettoyage:
  - routine: Nettoyage quotidien
  - deep_clean: Nettoyage complet hebdomadaire
  - discharge: Après sortie patient
  - isolation: Protocole isolement (infections)
  - maintenance: Maintenance préventive

Exemple:
Chambre: 102
Type: discharge
Agent: Marie Dubois
Début: 2025-10-26 09:00
Fin: 2025-10-26 10:30
Durée: 90 minutes
Checklist: ☑ Complète (15/15 items)
Contrôle qualité: ✅ Validé par Responsable
```

---

## Bloc Opératoire

### Vue d'Ensemble

Gestion complète du planning chirurgical et des salles d'opération.

### Navigation

**Menu:** Admin → Clinique → Bloc Opératoire
**URL:** `/admin/operating-rooms/schedule`

### Types de Salles

| Type | Description | Équipement spécialisé |
|------|-------------|----------------------|
| `general_surgery` | Chirurgie générale | Standard |
| `cardiac_surgery` | Chirurgie cardiaque | Circulation extracorporelle |
| `orthopedic` | Orthopédie | Table orthopédique, radiologie |
| `neurosurgery` | Neurochirurgie | Microscope, neuronavigation |
| `gynecology` | Gynécologie | Table gynécologique |
| `ophthalmology` | Ophtalmologie | Microscope opératoire |
| `emergency_surgery` | Chirurgie d'urgence | Disponibilité 24/7 |

### Planifier une Chirurgie

**URL:** `/admin/operating-rooms/schedule/create`

```php
Patient: Marie Leclerc
Chirurgien principal: Dr. Martin (Chirurgien général)
Assistant(s): Dr. Blanc, Inf. Sophie Durant
Anesthésiste: Dr. Robert

Opération:
  Type: Appendicectomie laparoscopique
  Salle: Salle 2 (Chirurgie générale)
  Date: 2025-10-27
  Heure début: 08:00
  Durée estimée: 90 minutes

Niveau d'urgence: scheduled (programmée)
Anesthésie: general (générale)
```

### Niveaux d'Urgence

| Niveau | Délai maximum | Priorité |
|--------|---------------|----------|
| `emergency` | Immédiat | 🔴 Critique |
| `urgent` | < 24h | 🟠 Urgent |
| `scheduled` | Programmé | 🟢 Normal |

### Pendant l'Opération

**URL:** `/admin/operating-rooms/schedule/{id}/start`

```php
Heure début réelle: 08:05
Statut: in_progress

Complications: Aucune
Notes: "Intervention se déroule normalement"
```

### Fin d'Opération

**URL:** `/admin/operating-rooms/schedule/{id}/complete`

```php
Heure fin: 09:25
Durée réelle: 80 minutes (estimée: 90 min)
Statut: completed

Rapport opératoire:
  Diagnostic: "Appendicite aiguë non compliquée"
  Intervention: "Appendicectomie laparoscopique réussie"
  Complications: Aucune
  Échantillons: Appendice envoyé en anatomopathologie

Destination post-op: recovery_room
Instructions: "Surveillance 2h en salle de réveil"

☑ Générer facture d'intervention (€ 1,800)
```

### Destinations Post-Opératoires

| Destination | Description |
|-------------|-------------|
| `recovery_room` | Salle de réveil (standard) |
| `icu` | Soins intensifs (complications) |
| `ward` | Retour service (stable) |
| `discharge` | Sortie ambulatoire (chirurgie jour) |

### Tableau des Salles

**URL:** `/admin/operating-rooms/dashboard`

```
╔═══════════════════════════════════════════════════════════╗
║ PLANNING BLOC OPÉRATOIRE - 27 Octobre 2025               ║
╠═══════╦══════════════╦═══════════════╦═══════════════════╣
║ Salle ║ 08:00-09:00  ║ 09:00-11:00   ║ 11:00-13:00       ║
╠═══════╬══════════════╬═══════════════╬═══════════════════╣
║ S1    ║ Appendicite  ║ Nettoyage     ║ Hernie            ║
║       ║ Dr. Martin   ║               ║ Dr. Dupont        ║
╠═══════╬══════════════╬═══════════════╬═══════════════════╣
║ S2    ║ Libre        ║ Césarienne    ║ Nettoyage         ║
║       ║              ║ Dr. Bernard   ║                   ║
╠═══════╬══════════════╬═══════════════╬═══════════════════╣
║ S3    ║ Maintenance  ║ Maintenance   ║ Maintenance       ║
╚═══════╩══════════════╩═══════════════╩═══════════════════╝
```

### Statuts des Salles

| Statut | Signification | Couleur |
|--------|---------------|---------|
| `available` | Disponible | 🟢 Vert |
| `occupied` | En cours d'opération | 🔵 Bleu |
| `cleaning` | Nettoyage en cours | 🟡 Jaune |
| `maintenance` | Maintenance | 🟠 Orange |
| `out_of_service` | Hors service | 🔴 Rouge |

---

## Maternité

### Vue d'Ensemble

Gestion des accouchements et des naissances.

### Navigation

**Menu:** Admin → Clinique → Maternité
**URL:** `/admin/delivery-rooms/deliveries`

### Enregistrer un Accouchement

**URL:** `/admin/delivery-rooms/deliveries/create`

```php
Mère: Sophie Martin (28 ans)
Salle: Salle 1 (Salle d'accouchement standard)
Médecin: Dr. Bernard (Obstétricien)
Sage-femme: Marie Leclerc

Grossesse:
  Terme: 39 semaines + 2 jours
  Type: singleton (grossesse simple)

Accouchement:
  Date/Heure début travail: 2025-10-26 22:00
  Date/Heure naissance: 2025-10-27 04:15
  Durée totale: 6h 15min
  Type: vaginal (voie basse)
  Anesthésie: epidural (péridurale)
```

### Types de Grossesse

| Type | Description |
|------|-------------|
| `singleton` | Grossesse simple (1 bébé) |
| `twins` | Jumeaux (2 bébés) |
| `triplets` | Triplés (3 bébés) |
| `multiple` | Grossesse multiple (4+) |

### Types d'Accouchement

| Type | Description | Taux (France) |
|------|-------------|---------------|
| `vaginal` | Voie basse naturelle | ~70% |
| `cesarean` | Césarienne (programmée/urgence) | ~20% |
| `assisted_vaginal` | Voie basse instrumentale (forceps/ventouse) | ~10% |

### Informations du Nouveau-né

```php
Sexe: male (garçon)
Poids: 3,450 kg
Taille: 51 cm
Périmètre crânien: 35 cm

Score APGAR:
  1 minute: 8/10
  5 minutes: 9/10

Complications: Aucune
Interventions: Aucune

État: healthy (en bonne santé)
```

### Score APGAR

Évaluation de la vitalité du nouveau-né sur 10 points :

| Score | État | Action |
|-------|------|--------|
| 7-10 | Excellent | Aucune intervention |
| 4-6 | Modéré | Surveillance renforcée |
| 0-3 | Critique | Réanimation immédiate |

**Critères évalués:**
- A: Apparence (coloration)
- P: Pouls (fréquence cardiaque)
- G: Grimace (réactivité)
- A: Activité (tonus musculaire)
- R: Respiration

### Complications Maternelles

```php
Complications possibles:
  - none: Aucune
  - bleeding: Hémorragie
  - infection: Infection
  - hypertension: Hypertension
  - preeclampsia: Pré-éclampsie
  - other: Autre (à préciser)
```

### Résumé Post-Partum

```php
Mère: Sophie Martin
État: Stable
Perte sanguine: 350 ml (normale < 500 ml)
Instructions: "Repos, allaitement à la demande, contrôle dans 6 semaines"

Bébé: Julien Martin
État: En bonne santé
Alimentation: Allaitement maternel
Première vaccination: Planifiée

Durée hospitalisation prévue: 3 jours

☑ Générer certificat de naissance
☑ Générer facture (€ 2,500)
```

### Statistiques Maternité

**URL:** `/admin/delivery-rooms/statistics`

```
Mois d'Octobre 2025:
- Accouchements: 42
- Naissances: 45 (3 jumeaux)
- Type voie basse: 30 (71%)
- Césariennes: 12 (29%)
- Complications: 3 (7%)
- Moyenne score APGAR (5 min): 8.9/10
```

---

## Service des Urgences

### Vue d'Ensemble

Système de triage Manchester avec 5 niveaux de priorité.

### Navigation

**Menu:** Admin → Clinique → Urgences
**URL:** `/admin/emergency/triage`

### Système de Triage Manchester

| Niveau | Couleur | Délai | Exemples |
|--------|---------|-------|----------|
| **Immédiat** | 🔴 Rouge | 0 min | Arrêt cardiaque, hémorragie massive |
| **Très Urgent** | 🟠 Orange | 10 min | AVC, infarctus, traumatisme sévère |
| **Urgent** | 🟡 Jaune | 60 min | Fractures, douleur intense |
| **Semi-Urgent** | 🟢 Vert | 120 min | Plaies mineures, fièvre modérée |
| **Non-Urgent** | 🔵 Bleu | 240 min | Consultation simple |

### Tableau de Triage

**URL:** `/admin/emergency/triage-board`

Affichage en temps réel avec codes couleurs :

```
╔═══════════════════════════════════════════════════════════════╗
║ TABLEAU DE TRIAGE - Service des Urgences                      ║
╠══════════╦═══════════╦════════════╦══════════╦════════════════╣
║ Priorité ║ Patient   ║ Motif      ║ Attente  ║ Médecin        ║
╠══════════╬═══════════╬════════════╬══════════╬════════════════╣
║ 🔴 Imméd ║ J. Martin ║ Trauma     ║ 5 min    ║ Dr. Urgence    ║
║ 🟠 T.Urg ║ M. Durand ║ Doul. thor ║ 12 min   ║ En attente     ║
║ 🟡 Urgent║ P. Blanc  ║ Fracture   ║ 45 min   ║ En attente     ║
║ 🟢 Semi  ║ L. Petit  ║ Plaie      ║ 90 min   ║ Dr. Dupont     ║
╚══════════╩═══════════╩════════════╩══════════╩════════════════╝

Statistiques:
🔴 Immédiat: 1  |  🟠 Très Urgent: 2  |  🟡 Urgent: 3
🟢 Semi-Urgent: 5  |  🔵 Non-Urgent: 8
```

### Enregistrer une Admission

**URL:** `/admin/emergency/triage/create`

```php
Patient: Jean Dupont
Arrivée: 2025-10-26 15:30
Mode d'arrivée: ambulance

Triage:
  Niveau: very_urgent (Très urgent - Orange)
  Motif principal: "Douleur thoracique"

Constantes vitales:
  Tension artérielle: 160/95 mmHg
  Fréquence cardiaque: 110 bpm
  Fréquence respiratoire: 22/min
  Saturation O2: 94%
  Température: 37.8°C
  Échelle douleur: 8/10

Infirmière de triage: Marie Bernard
Notes: "Patient conscient, pâle, diaphorétique"
```

### Modes d'Arrivée

| Mode | Description |
|------|-------------|
| `ambulance` | SAMU / Ambulance |
| `walk_in` | Venu par ses propres moyens |
| `police` | Amené par police |
| `helicopter` | Hélicoptère (SMUR) |
| `other` | Autre mode de transport |

### Assigner au Traitement

**URL:** `/admin/emergency/admissions/{id}/assign`

```php
Salle d'urgence: Box 3 (Trauma)
Médecin: Dr. Martin (Urgentiste)
Heure début traitement: 2025-10-26 15:42
Statut: in_treatment
```

### Terminer la Prise en Charge

**URL:** `/admin/emergency/admissions/{id}/complete`

```php
Heure fin: 2025-10-26 17:15
Durée totale: 1h 45min

Diagnostic: "Infarctus du myocarde"
Traitement fourni: "Aspirine, nitroglycérine, oxygène. Thrombolyse initiée."

Devenir:
  Type: admitted (admis en hospitalisation)
  Destination: Cardiologie, Soins intensifs

Instructions sortie: N/A (patient transféré)
Suivi requis: Oui (cardiologie)

Coût total: 850.00 EUR

☑ Générer facture urgences
☑ Transférer dossier vers cardiologie
```

### Issues Possibles

| Issue | Description | Facturation |
|-------|-------------|-------------|
| `discharged` | Retour domicile | Facture urgences |
| `admitted` | Admission hospitalisation | Facture urgences + hospitalisation |
| `transferred` | Transfert autre établissement | Facture urgences |
| `deceased` | Décédé | Pas de facture |
| `left_ama` | Parti contre avis médical | Facture partielle |

### Salles d'Urgence

**URL:** `/admin/emergency/rooms`

```php
Types de salles:
  - trauma: Traumatologie (accidents graves)
  - general: Urgences générales
  - pediatric: Pédiatrie
  - cardiac: Cardiologie
  - resuscitation: Réanimation
  - triage: Zone de triage

Équipement:
  - has_ventilator: Ventilateur
  - has_defibrillator: Défibrillateur
  - has_monitoring_system: Monitoring continu
```

---

## Gestion du Personnel

### Vue d'Ensemble

Module pour gérer les employés du cabinet ou de la clinique.

### Types de Personnel

| Type | Rôle | Exemples |
|------|------|----------|
| `doctor` | Médecin | Médecins internes, externes |
| `nurse` | Infirmier(ère) | IDE, IADE, IBODE |
| `receptionist` | Secrétaire | Accueil, standard |
| `technician` | Technicien | Radiologue, laborantin |
| `administration` | Administration | Gestionnaire, comptable |
| `maintenance` | Entretien | Agents d'entretien |
| `security` | Sécurité | Agents de sécurité |
| `other` | Autre | Autres métiers |

### Créer un Employé

**URL:** `/admin/staff/create`

```php
Informations personnelles:
  Nom: Marie Dubois
  Email: marie.dubois@clinique.fr
  Téléphone: +33 6 12 34 56 78

Emploi:
  Type: nurse
  Spécialité: "Infirmière DE"
  Département: Urgences
  Date embauche: 2025-01-15
  Salaire: 2,500.00 EUR/mois

Statut: active
Horaires: full_time (temps plein)
```

### Planning des Horaires

**URL:** `/admin/staff/{id}/schedule`

```php
Semaine du 28 Oct - 03 Nov 2025:

Lundi 28/10:    07:00 - 15:00 (Matin)
Mardi 29/10:    15:00 - 23:00 (Après-midi)
Mercredi 30/10: Repos
Jeudi 31/10:    07:00 - 15:00 (Matin)
Vendredi 01/11: 15:00 - 23:00 (Après-midi)
Samedi 02/11:   Repos
Dimanche 03/11: Repos

Total: 32 heures / semaine
```

### Gestion des Congés

**URL:** `/admin/staff/{id}/leave`

```php
Type de congé:
  - vacation: Congés payés
  - sick_leave: Arrêt maladie
  - maternity: Congé maternité
  - paternity: Congé paternité
  - unpaid: Congé sans solde
  - training: Formation
  - other: Autre

Demande:
  Employé: Marie Dubois
  Type: vacation
  Début: 2025-12-20
  Fin: 2025-12-31
  Durée: 10 jours ouvrés
  Motif: "Congés de fin d'année"

Statut: pending (en attente)
Approuvé par: -
```

### Statistiques Personnel

**URL:** `/admin/staff/statistics`

```
Personnel actif: 45
- Médecins: 8
- Infirmiers: 20
- Secrétaires: 5
- Techniciens: 7
- Autres: 5

Taux de présence: 94%
Congés en cours: 3 personnes
Formations prévues: 2 (mois prochain)
```

---

## Assurance Maladie Allemande

### Vue d'Ensemble

Intégration spécifique pour le système d'assurance maladie allemand (GKV/PKV).

### Types d'Assurance

| Type | Nom | Description |
|------|-----|-------------|
| **GKV** | Gesetzliche Krankenversicherung | Assurance maladie obligatoire (90% des Allemands) |
| **PKV** | Private Krankenversicherung | Assurance maladie privée (10% des Allemands) |

### Principales Caisses GKV

- AOK (Allgemeine Ortskrankenkasse)
- Barmer GEK
- Techniker Krankenkasse (TK)
- DAK-Gesundheit
- IKK (Innungskrankenkasse)

### Enregistrer une Assurance Patient

**URL:** `/admin/patients/{id}/german-insurance`

```php
Patient: Hans Müller
Type d'assurance: gkv (Obligatoire)
Caisse: Techniker Krankenkasse (TK)
Numéro adhérent: K123456789

Taux de remboursement: 100% (services de base)
Co-paiement patient: 10.00 EUR (Praxisgebühr)

Carte électronique (eGK):
  Numéro carte: 80276123456789012345
  Date validité: 2026-12-31
  Photo: Oui
```

### Tarification GOÄ/EBM

```php
// Codes de facturation allemands

GOÄ (Gebührenordnung für Ärzte) - Tarifs privés (PKV):
  Code 1: Consultation € 10.72 - € 25.28
  Code 5: Examen complet € 23.32 - € 54.94
  Code 250: ECG € 14.11 - € 33.26

EBM (Einheitlicher Bewertungsmaßstab) - Tarifs GKV:
  03000: Consultation générale € 18.40
  03100: Prévention € 26.80
  31100: Consultation pédiatrique € 19.75
```

### Workflow de Facturation

```php
1. Patient consulte avec carte eGK
2. Système vérifie couverture assurance
3. Services fournis (consultation, examens)
4. Génération facture:
   - GKV: Envoi direct à caisse (Abrechnungsstelle)
   - PKV: Facture au patient (il se fait rembourser)
5. Patient paie éventuel co-paiement
6. Remboursement caisse (14-30 jours)
```

### Vérifier la Couverture

**URL:** `/api/german-insurance/verify`

```php
Request:
{
  "card_number": "80276123456789012345",
  "patient_dob": "1985-05-15"
}

Response:
{
  "valid": true,
  "insurance_type": "gkv",
  "insurance_provider": "Techniker Krankenkasse",
  "coverage_level": "standard",
  "special_coverage": ["dental", "glasses"],
  "expires_at": "2026-12-31"
}
```

---

## Partenaires Externes

### Vue d'Ensemble

Module pour gérer les relations avec les partenaires externes (laboratoires, radiologues, pharmacies, etc.).

### Types de Partenaires

| Type | Description | Services |
|------|-------------|----------|
| `laboratory` | Laboratoire d'analyses | Analyses sanguines, microbiologie |
| `imaging_center` | Centre d'imagerie | IRM, Scanner, Radiologie |
| `pharmacy` | Pharmacie | Médicaments, préparations |
| `specialist` | Médecin spécialiste | Consultations spécialisées |
| `hospital` | Hôpital | Transferts, urgences |
| `insurance` | Compagnie d'assurance | Remboursements |
| `supplier` | Fournisseur | Matériel médical, consommables |

### Enregistrer un Partenaire

**URL:** `/admin/partners/create`

```php
Nom: Laboratoire BioMed
Type: laboratory
Email: contact@biomed-lab.de
Téléphone: +49 30 1234567
Site web: https://biomed-lab.de

Adresse:
  Rue: Hauptstraße 45
  Code postal: 10115
  Ville: Berlin
  Pays: Allemagne

Contact principal:
  Nom: Dr. Werner Schmidt
  Email: w.schmidt@biomed-lab.de
  Téléphone: +49 30 1234567

Services:
  - Analyses sanguines complètes
  - Microbiologie
  - Sérologie
  - Anatomopathologie

Délais moyens:
  - Analyses urgentes: 2-4 heures
  - Analyses standard: 24-48 heures
  - Histologie: 5-7 jours

Tarifs préférentiels: Oui (-15% sur volume > 100/mois)
Contrat: Contrat_BioMed_2025.pdf
Statut: active
```

### Envoyer un Patient

**URL:** `/admin/partners/{id}/referrals/create`

```php
Patient: Marie Leclerc
Partenaire: Centre d'Imagerie Berlin-Mitte
Type examen: IRM lombaire

Motif: "Suspicion hernie discale L4-L5"
Urgence: semi_urgent
Date souhaitée: 2025-11-02

Informations cliniques:
  Symptômes: Lombalgie + sciatalgie droite
  Traitements essayés: AINS, kiné (6 semaines)
  Allergies: Aucune

Documents joints:
  - Ordonnance IRM
  - Résultats biologiques
  - Radiographies lombaires

☑ Envoyer par email sécurisé
☑ Notifier patient par SMS
```

### Réception des Résultats

**URL:** `/admin/partners/referrals/{id}/results`

```php
Examen: IRM lombaire
Date réalisation: 2025-11-02 14:30
Radiologue: Dr. Anna Weber

Résultats:
  Compte-rendu: [PDF joint]
  Images: [12 séries DICOM]

Conclusion: "Hernie discale L4-L5 paramédiane droite
avec conflit radiculaire L5"

Recommandation: "Avis neurochirurgical"

☑ Résultats intégrés au dossier patient
☑ Patient notifié
```

### Facturation Partenaire

```php
Mois: Octobre 2025
Partenaire: Laboratoire BioMed

Prestations:
  - 145 analyses sanguines @ 25.00 EUR = 3,625.00 EUR
  - 28 analyses microbiologie @ 45.00 EUR = 1,260.00 EUR
  - 12 analyses urgentes @ 60.00 EUR = 720.00 EUR

Sous-total: 5,605.00 EUR
Remise volume (-15%): -840.75 EUR
Total HT: 4,764.25 EUR
TVA (19%): 905.21 EUR
Total TTC: 5,669.46 EUR

Paiement: 30 jours net
```

---

## Facturation Automatique

### Vue d'Ensemble

Le système génère automatiquement des factures basées sur les services fournis.

### Service: AutoInvoiceService

**Fichier:** `app/Services/AutoInvoiceService.php`

### Déclencheurs de Facturation

| Événement | Méthode | Quand |
|-----------|---------|-------|
| Rendez-vous | `generateFromAppointment()` | À la fin de la consultation |
| Chirurgie | `generateFromSurgery()` | Après l'opération |
| Accouchement | `generateFromDelivery()` | Après la naissance |
| Urgence | `generateFromEmergency()` | À la sortie des urgences |
| Hospitalisation | `generateFromHospitalization()` | À la sortie du patient |

### Exemple: Facture de Rendez-vous

```php
// Automatique après consultation
$invoice = $autoInvoiceService->generateFromAppointment($appointment);

Facture générée:
  Numéro: INV-2025-001234
  Patient: Jean Martin
  Médecin: Dr. Dupont

Lignes:
  1. Consultation spécialisée
     Prix unitaire: 75.00 EUR
     TVA (19%): 14.25 EUR
     Total: 89.25 EUR

Total HT: 75.00 EUR
TVA: 14.25 EUR
Total TTC: 89.25 EUR

Statut: pending
Date émission: 2025-10-26
Date échéance: 2025-11-25 (30 jours)
```

### Exemple: Facture Chirurgicale

```php
// Facture d'appendicectomie
$invoice = $autoInvoiceService->generateFromSurgery($surgery);

Lignes:
  1. Appendicectomie laparoscopique
     Chirurgien: Dr. Martin
     Prix: 1,500.00 EUR
     TVA: 0% (exonéré)

  2. Anesthésie générale
     Anesthésiste: Dr. Robert
     Prix: 300.00 EUR
     TVA: 0%

  3. Salle d'opération (90 min)
     Prix: 450.00 EUR
     TVA: 0%

  4. Hospitalisation (2 nuits)
     Chambre individuelle
     Prix: 400.00 EUR
     TVA: 0%

Total HT: 2,650.00 EUR
TVA: 0.00 EUR (services médicaux exonérés)
Total TTC: 2,650.00 EUR

Assurance: TK Gesetzliche
Couverture: 80%
Part assurance: 2,120.00 EUR
Part patient: 530.00 EUR
```

### TVA par Catégorie

| Catégorie | Allemagne | Guinée | France |
|-----------|-----------|---------|---------|
| Consultations | 0% (exonéré) | 0% | 0% |
| Chirurgie | 0% | 0% | 0% |
| Hospitalisation | 0% | 0% | 0% |
| Médicaments | 19% | 18% | 5.5% |
| Matériel | 19% | 18% | 20% |

### Appliquer une Remise

```php
$invoice = $autoInvoiceService->generateFromAppointment($appointment, 'SENIOR20');

Remise appliquée:
  Code: SENIOR20
  Type: percentage
  Valeur: 20%

Total avant remise: 89.25 EUR
Remise: -17.85 EUR
Total après remise: 71.40 EUR
```

### Workflow de Paiement

```php
Statut facture:
  - pending: En attente
  - partially_paid: Partiellement payée
  - paid: Payée
  - overdue: En retard
  - cancelled: Annulée

Événements:
  1. Facture créée → Email envoyé au patient
  2. Paiement reçu → Facture marquée "paid"
  3. J+7 non payée → Relance email
  4. J+14 non payée → Relance SMS
  5. J+30 non payée → Statut "overdue"
```

---

## API Endpoints

### Authentification

Toutes les routes API nécessitent une authentification via Sanctum.

```bash
# Obtenir un token API
POST /api/login
Content-Type: application/json

{
  "email": "doctor@cabinet.com",
  "password": "password"
}

Response:
{
  "token": "1|abcdef123456...",
  "user": { ... }
}

# Utiliser le token
GET /api/appointments
Authorization: Bearer 1|abcdef123456...
```

### Endpoints Principaux

#### Hospitalisations

```bash
# Liste des hospitalisations
GET /admin/hospitalizations

# Créer une admission
POST /admin/hospitalizations
{
  "patient_id": 1,
  "admitting_doctor_id": 2,
  "department_id": 3,
  "room_id": 5,
  "admission_datetime": "2025-10-26 08:00:00",
  "admission_type": "scheduled",
  "admission_reason": "surgical",
  "admission_diagnosis": "Appendicite aiguë"
}

# Sortir un patient
POST /admin/hospitalizations/{id}/discharge
{
  "discharge_datetime": "2025-10-28 10:00:00",
  "discharge_type": "home",
  "discharge_diagnosis": "Appendicectomie réussie",
  "discharge_instructions": "Repos 2 semaines",
  "generate_invoice": true
}
```

#### Bloc Opératoire

```bash
# Planning chirurgical
GET /admin/operating-rooms/schedule

# Planifier chirurgie
POST /admin/operating-rooms/schedule
{
  "patient_id": 1,
  "operating_room_id": 2,
  "primary_surgeon_id": 3,
  "anesthesiologist_id": 4,
  "surgery_type": "Appendicectomie",
  "scheduled_date": "2025-10-27",
  "scheduled_start_time": "08:00:00",
  "estimated_duration": 90,
  "urgency_level": "scheduled",
  "anesthesia_type": "general"
}

# Terminer opération
POST /admin/operating-rooms/schedule/{id}/complete
{
  "actual_end_time": "2025-10-27 09:25:00",
  "surgical_report": "Intervention réussie",
  "complications": "none",
  "post_op_destination": "recovery_room",
  "generate_invoice": true
}
```

#### Maternité

```bash
# Liste des accouchements
GET /admin/delivery-rooms/deliveries

# Enregistrer accouchement
POST /admin/delivery-rooms/deliveries
{
  "patient_id": 1,
  "delivery_room_id": 2,
  "attending_doctor_id": 3,
  "midwife_id": 4,
  "labor_start_datetime": "2025-10-26 22:00:00",
  "delivery_datetime": "2025-10-27 04:15:00",
  "pregnancy_type": "singleton",
  "delivery_type": "vaginal",
  "anesthesia_type": "epidural",
  "babies": [
    {
      "gender": "male",
      "weight_grams": 3450,
      "length_cm": 51,
      "head_circumference_cm": 35,
      "apgar_score_1min": 8,
      "apgar_score_5min": 9
    }
  ]
}
```

#### Urgences

```bash
# Tableau de triage
GET /admin/emergency/triage-board

# Admission urgence
POST /admin/emergency/admissions
{
  "patient_id": 1,
  "admission_datetime": "2025-10-26 15:30:00",
  "triage_level": "very_urgent",
  "arrival_mode": "ambulance",
  "chief_complaint": "Douleur thoracique",
  "vital_signs": {
    "blood_pressure": "160/95",
    "heart_rate": 110,
    "temperature": 37.8,
    "respiratory_rate": 22,
    "oxygen_saturation": 94,
    "pain_level": 8
  }
}

# Assigner médecin
POST /admin/emergency/admissions/{id}/assign
{
  "emergency_room_id": 3,
  "attending_doctor_id": 2,
  "treatment_start_time": "2025-10-26 15:42:00"
}

# Terminer prise en charge
POST /admin/emergency/admissions/{id}/complete
{
  "treatment_end_time": "2025-10-26 17:15:00",
  "diagnosis": "Infarctus du myocarde",
  "treatment_provided": "Aspirine, nitroglycérine, thrombolyse",
  "outcome": "admitted",
  "generate_invoice": true
}
```

#### Tarification

```bash
# Liste des services
GET /admin/pricing

# Créer service
POST /admin/pricing
{
  "service_code": "CONS-003",
  "service_name": "Consultation urgente",
  "service_category": "consultation",
  "base_price": 85.00,
  "vat_rate": 19.00,
  "currency": "EUR"
}

# Tarif médecin personnalisé
POST /admin/pricing/doctor-overrides
{
  "service_pricing_id": 1,
  "doctor_id": 2,
  "custom_price": 95.00,
  "valid_from": "2025-10-26",
  "valid_until": "2026-12-31"
}

# Créer package
POST /admin/pricing/packages
{
  "package_name": "Bilan complet",
  "package_price": 199.00,
  "services": [1, 5, 8],
  "is_active": true
}

# Créer remise
POST /admin/pricing/discounts
{
  "discount_code": "WELCOME10",
  "discount_type": "percentage",
  "discount_value": 10.00,
  "valid_from": "2025-10-26",
  "valid_until": "2025-12-31",
  "max_uses": 100
}
```

#### Personnel

```bash
# Liste du personnel
GET /admin/staff

# Créer employé
POST /admin/staff
{
  "first_name": "Marie",
  "last_name": "Dubois",
  "email": "marie.dubois@clinique.fr",
  "phone": "+33 6 12 34 56 78",
  "staff_type": "nurse",
  "specialty": "Infirmière DE",
  "department_id": 2,
  "hire_date": "2025-01-15",
  "salary": 2500.00,
  "employment_status": "active",
  "work_schedule": "full_time"
}

# Demande de congé
POST /admin/staff/{id}/leave
{
  "leave_type": "vacation",
  "start_date": "2025-12-20",
  "end_date": "2025-12-31",
  "reason": "Congés de fin d'année"
}
```

### Codes de Statut HTTP

| Code | Signification | Utilisation |
|------|---------------|-------------|
| 200 | OK | Requête réussie |
| 201 | Created | Ressource créée |
| 204 | No Content | Suppression réussie |
| 400 | Bad Request | Données invalides |
| 401 | Unauthorized | Non authentifié |
| 403 | Forbidden | Accès interdit |
| 404 | Not Found | Ressource introuvable |
| 422 | Unprocessable Entity | Erreurs de validation |
| 500 | Server Error | Erreur serveur |

---

## Support et Contact

### Documentation Technique

- **CLAUDE.md**: Instructions pour Claude Code
- **TODO.md**: Roadmap de développement
- **ROADMAP_TO_PRODUCTION.md**: Guide de déploiement
- **TESTING_STRATEGY.md**: Stratégie de tests

### Commandes Utiles

```bash
# Démarrer l'application
composer run dev

# Tests
php artisan test

# Formater le code
vendor/bin/pint --dirty

# Vider le cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Régénérer les routes
php artisan route:clear
php artisan route:cache
```

### Environnement de Développement

```
- PHP 8.4
- Laravel 12
- MySQL 8.0
- Node.js 18+
- Vue.js 3
- Inertia.js v2
```

---

**Document créé le:** 26 Octobre 2025
**Version:** 1.0
**Dernière mise à jour:** 26 Octobre 2025
**Auteur:** Équipe de Développement

---

© 2025 Système de Gestion Médicale. Tous droits réservés.
