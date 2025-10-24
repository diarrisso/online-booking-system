# Guide d'utilisation des templates PDF d'ordonnances

## Vue d'ensemble

Le système supporte maintenant plusieurs formats de templates PDF d'ordonnances selon la langue/région:
- **Français (FR)**: Format standard français
- **Allemand (DE)**: Format conforme aux standards allemands (Rezept)
- **Anglais (EN)**: Utilise le format français par défaut

## Template Allemand (prescription_de.blade.php)

### Caractéristiques principales

Le template allemand respecte les normes pharmaceutiques allemandes:

1. **En-tête professionnel**
   - Nom de la clinique (Arztpraxis)
   - Coordonnées complètes (adresse, téléphone, email)

2. **Informations du médecin (Verordnender Arzt)**
   - Titre: Dr. med.
   - Nom et prénom
   - Spécialité (Fachgebiet)
   - Numéro de médecin (Arztnummer)
   - Téléphone

3. **Données patient (Patientendaten)**
   - Nom complet
   - Date de naissance (format: dd.mm.YYYY)
   - Numéro d'assuré (Versichertennr.)
   - Adresse complète

4. **Section ordonnance (Rp.)**
   - Liste numérotée des médicaments
   - Dosage (Dosierung)
   - Fréquence de prise (Einnahme)
   - Durée du traitement (Behandlungsdauer)
   - Instructions spécifiques (Hinweise)
   - Quantité (Menge)

5. **Aut idem**
   - Case à cocher pour autoriser/interdire la substitution générique
   - Par défaut cochée si l'ordonnance n'est pas renouvelable

6. **Badges spéciaux**
   - **BTM** (rouge): Pour les médicaments soumis à la loi sur les stupéfiants
   - **Verlängerbar** (vert): Pour les ordonnances renouvelables
   - Avertissement spécial pour les BTM (validité 7 jours)

7. **QR Code et vérification**
   - Code QR pour authentification
   - Code de vérification
   - Texte en allemand

8. **Mentions légales**
   - Référence au § 2 AMVV (ordonnance sur la prescription de médicaments)
   - Référence au § 13 BtMG (loi sur les stupéfiants)
   - Date et heure de création
   - Note de confidentialité

## Utilisation dans le code

### 1. Création d'une ordonnance avec template allemand

```php
// Dans le formulaire de création, ajoutez le champ locale
$request->merge(['locale' => 'de']);

// Ou spécifiez la locale lors de la création
$pdfService->generatePrescriptionPdf($prescription, 'de');
```

### 2. Téléchargement avec format spécifique

L'URL de téléchargement accepte le paramètre `locale`:

```
GET /admin/prescriptions/{id}/download?locale=de
```

Exemples:
- Format allemand: `/admin/prescriptions/1/download?locale=de`
- Format français: `/admin/prescriptions/1/download?locale=fr`
- Format par défaut (selon la langue de l'utilisateur): `/admin/prescriptions/1/download`

### 3. Frontend Vue.js

```vue
<template>
  <div>
    <Button @click="downloadPdf('de')">
      Télécharger en allemand
    </Button>
    <Button @click="downloadPdf('fr')">
      Télécharger en français
    </Button>
  </div>
</template>

<script setup lang="ts">
import { router } from '@inertiajs/vue3'

const downloadPdf = (locale: string) => {
  window.open(`/admin/prescriptions/${prescription.id}/download?locale=${locale}`, '_blank')
}
</script>
```

## Structure des données

### Médicaments (medications)

Chaque médicament dans l'array doit contenir:

```php
[
    'name' => 'Nom du médicament',          // Obligatoire
    'dosage' => '500mg',                     // Optionnel
    'frequency' => '1x täglich',             // Optionnel (en allemand: täglich=quotidien)
    'duration' => '14 Tage',                 // Optionnel (Tage=jours)
    'instructions' => 'Nach dem Essen',      // Optionnel
    'quantity' => 'N2 (30 Tabletten)',       // Optionnel
]
```

### Exemples de fréquences en allemand

- `1x täglich` - Une fois par jour
- `2x täglich` - Deux fois par jour
- `3x täglich` - Trois fois par jour
- `morgens` - Le matin
- `abends` - Le soir
- `nach Bedarf` - Selon les besoins
- `vor dem Essen` - Avant le repas
- `nach dem Essen` - Après le repas
- `mit reichlich Wasser` - Avec beaucoup d'eau

### Exemples de durées en allemand

- `7 Tage` - 7 jours
- `14 Tage` - 14 jours
- `1 Monat` - 1 mois
- `3 Monate` - 3 mois
- `bis zur Besserung` - Jusqu'à amélioration

## Configuration du système

### Variables d'environnement

Assurez-vous que votre `.env` contient:

```env
APP_NAME="Medizinisches Zentrum"  # Sera affiché dans l'en-tête
APP_LOCALE=de                      # Locale par défaut
```

### Middleware SetLocale

Le middleware `SetLocale` détecte automatiquement la langue de l'utilisateur et l'applique aux PDFs générés.

## Tests

### Test de création avec template allemand

```php
it('generates prescription PDF in German format', function () {
    $prescription = Prescription::factory()->create();

    $pdfService = app(PdfGeneratorService::class);
    $pdfPath = $pdfService->generatePrescriptionPdf($prescription, 'de');

    expect(Storage::disk('public')->exists($pdfPath))->toBeTrue();
});
```

### Test de téléchargement avec locale

```php
it('downloads prescription with specified locale', function () {
    $admin = User::factory()->admin()->create();
    $prescription = Prescription::factory()->create();

    $response = $this->actingAs($admin)
        ->get(route('admin.prescriptions.download', [
            'prescription' => $prescription,
            'locale' => 'de'
        ]));

    $response->assertSuccessful();
    $response->assertHeader('content-type', 'application/pdf');
});
```

## Personnalisation

### Modifier le template

Le template se trouve dans: `resources/views/pdfs/prescription_de.blade.php`

Sections personnalisables:
1. **Couleurs**: Modifiez les codes couleur hexadécimaux dans le `<style>`
2. **Logo**: Ajoutez une image de logo dans `.clinic-info h1`
3. **En-tête**: Personnalisez les informations de la clinique
4. **Footer**: Ajustez les mentions légales selon vos besoins

### Ajouter une nouvelle langue

1. Créez un nouveau template: `prescription_XX.blade.php`
2. Modifiez `PdfGeneratorService.php`:

```php
$template = match ($locale) {
    'de' => 'pdfs.prescription_de',
    'fr' => 'pdfs.prescription',
    'en' => 'pdfs.prescription',
    'es' => 'pdfs.prescription_es',  // Nouveau
    default => 'pdfs.prescription',
};
```

## Conformité légale

Le template allemand respecte:
- **AMVV** (Arzneimittelverschreibungsverordnung) - Ordonnance sur la prescription de médicaments
- **BtMG** (Betäubungsmittelgesetz) - Loi sur les stupéfiants
- **Standards de l'ordre des médecins allemand**

### Mentions obligatoires incluses
- Nom et qualification du médecin prescripteur
- Numéro de médecin (Arztnummer)
- Données complètes du patient
- Date et validité de l'ordonnance
- Signature et cachet du médecin
- Mentions de confidentialité

## Support

Pour toute question ou problème:
1. Vérifiez que les permissions d'ordonnances sont créées (voir seeder)
2. Vérifiez que le template existe dans `resources/views/pdfs/`
3. Consultez les logs Laravel: `php artisan log:tail`
4. Testez la génération avec Tinker: `php artisan tinker`

---

**Dernière mise à jour**: 2025-10-23
**Version**: 1.0.0
