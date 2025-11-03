# 🇩🇪 Intégration Assurances Allemandes - Guide Complet

**Date:** Octobre 2025
**Version:** 1.0

---

## 📋 Vue d'ensemble du Système de Santé Allemand

### Organismes Principaux

#### 1. **KBV (Kassenärztliche Bundesvereinigung)**
- Association Fédérale des Médecins Conventionnés
- Gère la facturation entre médecins et assurances publiques
- **Certification requise** pour les logiciels de facturation
- Négocie les honoraires avec les assurances

#### 2. **GKV (Gesetzliche Krankenversicherung)**
- Assurance maladie publique/statutaire
- **88% de la population allemande**
- Cotisation: 14,6% + 1,6% de supplément (partagé employeur/employé)
- Seuil d'éligibilité assurance privée: 73 800 € / an (2025)

#### 3. **PKV (Private Krankenversicherung)**
- Assurance maladie privée
- **11% de la population**
- Pour revenus > 73 800 € / an
- Facturation directe au patient

---

## 🔄 Formats d'Échange de Données

### Famille xDT (Standard Allemand)

La famille **xDT** est le format officiel d'échange de données médicales en Allemagne:

#### Types de formats xDT:

1. **GDT (Gerätedatentransfer)**
   - Transfert de données entre appareils médicaux
   - Résultats d'examens, données laboratoire

2. **LDT (Labordatentransfer)**
   - Spécifique aux données de laboratoire
   - Résultats d'analyses

3. **BDT (Behandlungsdatentransfer)**
   - Données de traitement/facturation
   - **Format principal pour facturation**

4. **ADT (Abrechnungsdatentransfer)**
   - Données de facturation vers KV
   - Transmission des honoraires

### Structure d'un Fichier xDT

```
0138000  # Longueur de la ligne
01080004  # Numéro d'identifiant de l'enregistrement
013101   # Numéro de patient
0159206Patient Name # Nom du patient
...
```

**Caractéristiques:**
- Format texte structuré (pas XML/JSON)
- Chaque ligne: Longueur (3 chiffres) + Type (3 chiffres) + Données
- Encodage: Windows-1252 ou ISO-8859-1

---

## 💡 Solutions d'Intégration

### Option 1: Certification KBV (Recommandée pour Allemagne)

**Avantages:**
- Conformité légale totale
- Intégration directe avec KV
- Transmission automatique des factures

**Processus:**
1. Développer module de facturation xDT/BDT
2. Demander certification KBV
3. Tests avec Associations des Médecins (KV régionales)
4. Validation et certification
5. Connexion aux systèmes KV

**Coût:** 15 000 € - 50 000 € (certification + développement)
**Durée:** 6-12 mois

### Option 2: Partenariat avec Logiciel Certifié

**Solutions existantes:**
- **DORNER i/med** (KBV certifié)
  - API disponible
  - Support GOÄ, EBM, DKG-NT
  - Connexion TI (Telematikinfrastruktur)

- **CompuGroup Medical (CGM)**
  - Leader du marché allemand
  - API d'intégration disponible

**Avantages:**
- Pas besoin de certification
- Plus rapide (2-3 mois)
- Maintenance externalisée

**Coût:** 500 € - 2000 € / mois (licence)

### Option 3: Export Manuel + Import (Solution Temporaire)

Pour démarrer rapidement:
1. Export des données cabinet → CSV/Excel
2. Import dans logiciel certifié (DORNER, CGM)
3. Transmission par logiciel certifié

---

## 🏥 Catalogues de Tarification Allemands

### 1. **GOÄ (Gebührenordnung für Ärzte)**
- Tarifs pour médecins libéraux
- Assurances privées (PKV)
- ~2500 positions tarifaires

### 2. **EBM (Einheitlicher Bewertungsmaßstab)**
- Tarifs unifiés assurances publiques (GKV)
- Négocié entre KBV et GKV
- Mise à jour trimestrielle

### 3. **DKG-NT (Deutsches Krankenhaus Gesellschaft - Normaltarif)**
- Tarifs hospitaliers

---

## 🔐 Sécurité et Conformité

### GDPR/DSGVO (Allemagne)
- Consentement explicite patient
- Chiffrement des données médicales
- Conservation: 10 ans (dossiers médicaux)
- Droit à l'effacement (après délai légal)

### Telematikinfrastruktur (TI)
- Infrastructure télématique nationale allemande
- **Carte eGK** (elektronische Gesundheitskarte) - Carte vitale allemande
- Connexion obligatoire pour facturation GKV (depuis 2021)

**Composants requis:**
- Konnektor (routeur sécurisé)
- Carte professionnelle de santé (HBA - Heilberufsausweis)
- Lecteur de cartes

---

## 📊 Implémentation dans Notre Système

### Phase 1: Structure de Base (2-3 semaines)

#### 1. Table `insurance_companies`
```sql
CREATE TABLE insurance_companies (
    id BIGINT PRIMARY KEY,
    name VARCHAR(255),
    type ENUM('gkv', 'pkv'),  -- Public ou Privé
    ik_number VARCHAR(20),     -- Numéro IK (Institutionskennzeichen)
    contact_email VARCHAR(255),
    api_endpoint VARCHAR(255),
    is_active BOOLEAN,
    country VARCHAR(2) DEFAULT 'DE'
);
```

#### 2. Table `patient_insurance`
```sql
CREATE TABLE patient_insurance (
    id BIGINT PRIMARY KEY,
    patient_id BIGINT,
    insurance_company_id BIGINT,
    insurance_number VARCHAR(50),
    insurance_type ENUM('gkv', 'pkv'),
    valid_from DATE,
    valid_until DATE,
    egk_card_number VARCHAR(50)  -- Numéro carte eGK
);
```

#### 3. Table `insurance_invoices`
```sql
CREATE TABLE insurance_invoices (
    id BIGINT PRIMARY KEY,
    patient_id BIGINT,
    insurance_company_id BIGINT,
    invoice_id BIGINT,
    catalog_type ENUM('goe', 'ebm'),  -- GOÄ ou EBM
    total_amount DECIMAL(10,2),
    submission_date DATE,
    status ENUM('draft', 'submitted', 'accepted', 'rejected', 'paid'),
    xdt_file_path VARCHAR(255),  -- Chemin fichier xDT généré
    response_file_path VARCHAR(255)
);
```

### Phase 2: Générateur xDT/BDT (3-4 semaines)

#### Service Laravel
```php
namespace App\Services\Insurance;

class XdtFileGenerator
{
    public function generateBDT(Invoice $invoice): string
    {
        // Générer fichier BDT format xDT
        // Structure: 3 digits length + 3 digits type + data

        $lines = [];

        // En-tête
        $lines[] = $this->formatLine('8000', '0132');  // Type de fichier
        $lines[] = $this->formatLine('9202', 'Cabinet Medical System');

        // Données patient
        $lines[] = $this->formatLine('3101', $invoice->patient->insurance_number);
        $lines[] = $this->formatLine('3102', $invoice->patient->last_name);
        $lines[] = $this->formatLine('3103', $invoice->patient->first_name);

        // Prestations (GOÄ ou EBM)
        foreach ($invoice->items as $item) {
            $lines[] = $this->formatLine('5001', $item->catalog_code);
            $lines[] = $this->formatLine('5005', number_format($item->amount, 2));
        }

        return implode("\r\n", $lines);
    }

    private function formatLine(string $type, string $data): string
    {
        $content = $type . $data;
        $length = str_pad(strlen($content) + 3, 3, '0', STR_PAD_LEFT);
        return $length . $content;
    }
}
```

### Phase 3: Interface Admin (2 semaines)

Écran d'administration pour:
- Gestion des assurances (GKV/PKV)
- Catalogues de tarification (GOÄ/EBM)
- Export des factures xDT
- Suivi des transmissions
- Import des réponses KV

### Phase 4: Intégration API (4-6 semaines)

Connexion avec logiciel certifié via API:
- Export automatique vers DORNER ou CGM
- Récupération statuts de facturation
- Synchronisation paiements

---

## 🚀 Plan de Déploiement Recommandé

### Court Terme (1-3 mois)
1. **Ajouter support assurances allemandes dans base de données**
   - Tables insurance_companies, patient_insurance
   - Interface de saisie

2. **Catalogues GOÄ et EBM**
   - Importer tarifs de base
   - Interface de gestion

3. **Export manuel xDT**
   - Générateur de fichiers BDT
   - Export factures pour import externe

### Moyen Terme (3-6 mois)
1. **Partenariat DORNER ou CGM**
   - Négocier licence API
   - Développer connecteur
   - Tests d'intégration

2. **Automation facturation**
   - Transmission automatique
   - Récupération statuts
   - Rapprochement paiements

### Long Terme (6-12 mois)
1. **Certification KBV** (si volume important)
   - Audit conformité
   - Tests avec KV régionales
   - Connexion TI

2. **Infrastructure TI**
   - Installation Konnektor
   - Cartes HBA pour médecins
   - Lecteurs eGK

---

## 💰 Estimation des Coûts

### Setup Initial
- Développement tables/interfaces: **5 000 € - 10 000 €**
- Générateur xDT: **3 000 € - 5 000 €**
- Catalogues GOÄ/EBM: **2 000 € - 3 000 €**

**Total Setup:** 10 000 € - 18 000 €

### Coûts Récurrents

#### Option A: API Partenaire (Recommandé)
- Licence mensuelle: **500 € - 2 000 € / mois**
- Support/maintenance: **Inclus**

#### Option B: Certification KBV (Volume élevé)
- Coût unique certification: **15 000 € - 50 000 €**
- Infrastructure TI: **10 000 € - 20 000 €**
- Maintenance annuelle: **5 000 € - 10 000 € / an**

---

## 📚 Ressources et Liens

### Documentation Officielle
- **KBV:** https://www.kbv.de/
- **GKV-Spitzenverband:** https://www.gkv-spitzenverband.de/
- **xDT Specification:** https://de.wikipedia.org/wiki/XDT

### Logiciels Partenaires
- **DORNER:** https://dorner.de/en/
- **CompuGroup Medical:** https://www.cgm.com/deu_de/index.html

### Bibliothèques Open Source
- **xDT Parser (JavaScript):** https://github.com/albertzak/xdt
- À adapter pour PHP/Laravel

---

## ✅ Checklist de Démarrage

- [ ] Créer tables insurance_companies et patient_insurance
- [ ] Ajouter champ "type d'assurance" au formulaire patient
- [ ] Importer liste assurances allemandes principales
- [ ] Créer catalogues GOÄ et EBM (positions de base)
- [ ] Développer générateur xDT/BDT
- [ ] Tester export fichier xDT
- [ ] Contacter DORNER/CGM pour partenariat API
- [ ] Former l'équipe sur processus allemand
- [ ] Documentation utilisateur en allemand

---

**Prochaine étape recommandée:** Commencer par l'implémentation des tables et interfaces de base pour tester le workflow avec des cabinets pilotes en Allemagne.

**Contact support:** Pour assistance technique, contacter le service de développement.

---
**Généré avec Claude Code** 🤖
