# Guide du système de chiffrement des documents médicaux

## 📋 Vue d'ensemble

Le système de gestion médicale implémente un **chiffrement automatique de tous les documents PDF sensibles** (ordonnances, certificats médicaux, factures) pour garantir la confidentialité et la conformité GDPR.

### Fonctionnalités principales

✅ **Chiffrement automatique** - Tous les PDFs générés sont chiffrés avant stockage
✅ **Contrôle d'accès basé sur les rôles** - Seuls les médecins et admins peuvent accéder aux documents
✅ **Journal d'audit complet** - Tous les accès aux documents sont enregistrés
✅ **Déchiffrement à la volée** - Les documents sont déchiffrés uniquement lors du téléchargement/affichage
✅ **Conformité GDPR** - Protection des données sensibles au repos

---

## 🔐 Architecture du système

### 1. Service de chiffrement

**Fichier:** `app/Services/DocumentEncryptionService.php`

Ce service gère toutes les opérations de chiffrement/déchiffrement:

```php
// Chiffrer un PDF déjà généré
$encryptedPath = $encryptionService->encryptPdf($pdfPath, 'public');

// Déchiffrer pour téléchargement
$response = $encryptionService->downloadDecryptedPdf($encryptedPath, 'prescription.pdf', 'public');

// Déchiffrer pour affichage inline
$response = $encryptionService->viewDecryptedPdf($encryptedPath, 'public');

// Vérifier les droits d'accès
$canAccess = $encryptionService->canAccessDocument($user, 'prescription');

// Logger l'accès
$encryptionService->logAccess($userId, $path, 'prescription', 'download');
```

### 2. Intégration dans PdfGeneratorService

**Fichier:** `app/Services/PdfGeneratorService.php`

Le service PDF chiffre automatiquement tous les documents générés:

```php
// Générer et chiffrer une ordonnance
$encryptedPath = $pdfService->generatePrescriptionPdf($prescription, 'de');

// Générer et chiffrer un certificat médical
$encryptedPath = $pdfService->generateCertificatePdf($certificate, 'fr');

// Générer et chiffrer une facture
$encryptedPath = $pdfService->generateInvoicePdf($invoice, 'en');
```

**Flux de chiffrement automatique:**
1. Génération du PDF avec DomPDF
2. Stockage temporaire du PDF non chiffré
3. Chiffrement avec Laravel Crypt (AES-256-CBC)
4. Stockage du fichier chiffré avec extension `.enc`
5. Suppression du PDF non chiffré
6. Sauvegarde du chemin chiffré en base de données

### 3. Protection dans les controllers

**Fichier:** `app/Http/Controllers/Admin/PrescriptionController.php`

Exemple de protection dans la méthode `downloadPdf()`:

```php
public function downloadPdf(Request $request, Prescription $prescription)
{
    // 1. Vérification des droits d'accès
    if (! $this->encryptionService->canAccessDocument(auth()->user(), 'prescription')) {
        abort(403, 'Vous n\'avez pas l\'autorisation d\'accéder à ce document.');
    }

    // 2. Génération si nécessaire
    if (! $prescription->pdf_path || ! Storage::disk('public')->exists($prescription->pdf_path)) {
        $this->pdfService->generatePrescriptionPdf($prescription, $locale);
    }

    // 3. Audit logging
    $this->encryptionService->logAccess(
        auth()->id(),
        $prescription->pdf_path,
        'prescription',
        'download'
    );

    // 4. Déchiffrement et téléchargement
    return $this->encryptionService->downloadDecryptedPdf(
        $prescription->pdf_path,
        $prescription->prescription_number.'.pdf',
        'public'
    );
}
```

---

## 🛡️ Contrôle d'accès

### Matrice de permissions

| Rôle | Accès aux documents chiffrés |
|------|------------------------------|
| **Admin** | ✅ Accès complet à tous les documents |
| **Doctor** | ✅ Accès complet à tous les documents médicaux |
| **Secretary** | ❌ Pas d'accès (peut être configuré) |
| **Patient** | ❌ Pas d'accès direct aux PDFs (uniquement via interface patient) |

### Méthode de vérification

```php
$encryptionService->canAccessDocument($user, $documentType);
```

**Retourne `true` si:**
- L'utilisateur a le rôle `admin` OU
- L'utilisateur a le rôle `doctor`

**Retourne `false` pour tous les autres cas**

---

## 📊 Journal d'audit

### Table: `document_access_logs`

Chaque accès à un document chiffré est enregistré:

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | bigint | ID unique |
| `user_id` | bigint | ID de l'utilisateur |
| `document_path` | string | Chemin du document |
| `document_type` | string | Type (prescription, certificate, invoice) |
| `action` | string | Action (view, download, print, delete) |
| `ip_address` | string | Adresse IP |
| `user_agent` | text | User agent du navigateur |
| `created_at` | timestamp | Date/heure de l'accès |

### Requêtes d'audit utiles

```sql
-- Voir tous les accès d'un utilisateur
SELECT * FROM document_access_logs
WHERE user_id = 1
ORDER BY created_at DESC;

-- Voir tous les téléchargements d'ordonnances
SELECT * FROM document_access_logs
WHERE document_type = 'prescription'
AND action = 'download'
ORDER BY created_at DESC;

-- Accès suspects (plusieurs téléchargements en peu de temps)
SELECT user_id, COUNT(*) as access_count
FROM document_access_logs
WHERE created_at >= NOW() - INTERVAL 1 HOUR
GROUP BY user_id
HAVING access_count > 10;
```

### Logs fichiers

En plus de la base de données, les accès sont également enregistrés dans:

**Fichier:** `storage/logs/laravel.log`

```
[2025-10-23 20:47:15] local.INFO: Document Access
{
    "user_id": 1,
    "document_path": "prescriptions/PRES-2025-001_encrypted.pdf.enc",
    "document_type": "prescription",
    "action": "download",
    "ip_address": "127.0.0.1",
    "user_agent": "Mozilla/5.0...",
    "timestamp": "2025-10-23 20:47:15"
}
```

---

## 🔧 Utilisation

### Chiffrer un document existant

```php
use App\Services\DocumentEncryptionService;

$encryptionService = app(DocumentEncryptionService::class);

// Chiffrer un PDF
$encryptedPath = $encryptionService->encryptPdf(
    'prescriptions/PRES-2025-001.pdf',
    'public'
);
// Retourne: "prescriptions/PRES-2025-001_encrypted.pdf.enc"
```

### Déchiffrer et télécharger

```php
// Dans un controller
return $encryptionService->downloadDecryptedPdf(
    $prescription->pdf_path,  // Chemin chiffré
    'ordonnance.pdf',         // Nom pour le téléchargement
    'public'                  // Disk de stockage
);
```

### Afficher inline dans le navigateur

```php
// Afficher le PDF dans le navigateur
return $encryptionService->viewDecryptedPdf(
    $certificate->pdf_path,
    'public'
);
```

### Migrer des documents non chiffrés

```php
// Pour chiffrer des anciens documents
$encryptedPath = $encryptionService->migrateToEncrypted(
    'old/prescriptions/PRES-2024-001.pdf',
    'patient_documents'
);
```

---

## 🔒 Sécurité

### Algorithme de chiffrement

- **Algorithme:** AES-256-CBC
- **Bibliothèque:** Laravel Crypt (Illuminate\Encryption\Encrypter)
- **Clé:** `APP_KEY` dans `.env` (généré par `php artisan key:generate`)

### Protection de la clé

⚠️ **IMPORTANT:** La clé de chiffrement `APP_KEY` doit être:

1. **Générée de manière sécurisée:**
   ```bash
   php artisan key:generate
   ```

2. **Sauvegardée de manière sécurisée:**
   - Utiliser un gestionnaire de secrets (AWS Secrets Manager, HashiCorp Vault)
   - Ne JAMAIS committer dans Git
   - Sauvegarder dans un endroit sûr (perte = perte de tous les documents)

3. **Différente pour chaque environnement:**
   - Production ≠ Staging ≠ Development

### Bonnes pratiques

✅ **À faire:**
- Générer une nouvelle clé pour chaque environnement
- Sauvegarder la clé de production de manière sécurisée
- Monitorer les logs d'accès régulièrement
- Implémenter une rotation des clés (avancé)
- Utiliser HTTPS en production

❌ **À éviter:**
- Réutiliser la même clé entre environnements
- Committer `.env` dans Git
- Partager la clé par email/slack
- Changer la clé sans migration des documents existants

---

## 📦 Structure des fichiers

### Organisation des fichiers chiffrés

```
storage/app/public/
├── prescriptions/
│   ├── PRES-2025-001_encrypted.pdf.enc  # ✅ Chiffré
│   ├── PRES-2025-002_encrypted.pdf.enc  # ✅ Chiffré
│   └── PRES-2025-003_encrypted.pdf.enc  # ✅ Chiffré
├── certificates/
│   ├── CERT-2025-001_encrypted.pdf.enc  # ✅ Chiffré
│   └── CERT-2025-002_encrypted.pdf.enc  # ✅ Chiffré
├── invoices/
│   ├── INV-2025-001_encrypted.pdf.enc   # ✅ Chiffré
│   └── INV-2025-002_encrypted.pdf.enc   # ✅ Chiffré
└── qrcodes/
    └── prescriptions/
        └── PRES-2025-001.png            # Non chiffré (QR codes publics)
```

### Convention de nommage

**Format:** `{original_name}_encrypted.{extension}.enc`

Exemples:
- `PRES-2025-001.pdf` → `PRES-2025-001_encrypted.pdf.enc`
- `CERT-2025-042.pdf` → `CERT-2025-042_encrypted.pdf.enc`
- `INV-2025-128.pdf` → `INV-2025-128_encrypted.pdf.enc`

---

## 🧪 Tests

### Test de chiffrement/déchiffrement

```php
use App\Services\DocumentEncryptionService;
use Illuminate\Support\Facades\Storage;

it('encrypts and decrypts PDF correctly', function () {
    $encryptionService = app(DocumentEncryptionService::class);

    // Créer un PDF de test
    $testContent = 'Test PDF Content';
    Storage::disk('public')->put('test.pdf', $testContent);

    // Chiffrer
    $encryptedPath = $encryptionService->encryptPdf('test.pdf', 'public');

    // Vérifier que le fichier chiffré existe
    expect(Storage::disk('public')->exists($encryptedPath))->toBeTrue();

    // Vérifier que l'original est supprimé
    expect(Storage::disk('public')->exists('test.pdf'))->toBeFalse();

    // Déchiffrer
    $decryptedContent = $encryptionService->decryptPdf($encryptedPath, 'public');

    // Vérifier le contenu
    expect($decryptedContent)->toBe($testContent);

    // Nettoyer
    Storage::disk('public')->delete($encryptedPath);
});
```

### Test de contrôle d'accès

```php
it('restricts access to doctors and admins only', function () {
    $encryptionService = app(DocumentEncryptionService::class);

    $admin = User::factory()->admin()->create();
    $doctor = User::factory()->doctor()->create();
    $patient = User::factory()->patient()->create();

    expect($encryptionService->canAccessDocument($admin, 'prescription'))->toBeTrue();
    expect($encryptionService->canAccessDocument($doctor, 'prescription'))->toBeTrue();
    expect($encryptionService->canAccessDocument($patient, 'prescription'))->toBeFalse();
});
```

### Test de journal d'audit

```php
it('logs document access', function () {
    $user = User::factory()->doctor()->create();
    $encryptionService = app(DocumentEncryptionService::class);

    $encryptionService->logAccess(
        $user->id,
        'prescriptions/test.pdf.enc',
        'prescription',
        'download'
    );

    $this->assertDatabaseHas('document_access_logs', [
        'user_id' => $user->id,
        'document_type' => 'prescription',
        'action' => 'download',
    ]);
});
```

---

## 🚀 Déploiement

### Checklist de déploiement

1. **Générer une nouvelle clé pour la production:**
   ```bash
   php artisan key:generate --show
   ```

2. **Configurer la clé dans `.env`:**
   ```env
   APP_KEY=base64:votre_cle_generee_ici
   ```

3. **Exécuter les migrations:**
   ```bash
   php artisan migrate --force
   ```

4. **Vérifier les permissions de stockage:**
   ```bash
   chmod -R 775 storage/app/public
   chown -R www-data:www-data storage/app/public
   ```

5. **Sauvegarder la clé de chiffrement** dans un endroit sûr

6. **Tester le chiffrement:**
   ```bash
   php artisan tinker
   >>> $service = app(\App\Services\DocumentEncryptionService::class);
   >>> $service->canAccessDocument(auth()->user(), 'test');
   ```

---

## 📖 Ressources

### Documentation Laravel
- [Encryption](https://laravel.com/docs/11.x/encryption)
- [File Storage](https://laravel.com/docs/11.x/filesystem)
- [Logging](https://laravel.com/docs/11.x/logging)

### Conformité GDPR
- Article 32 RGPD: Sécurité du traitement
- Article 33 RGPD: Notification de violation
- Article 34 RGPD: Communication de violation

### Support

Pour toute question ou problème:
1. Vérifier les logs: `storage/logs/laravel.log`
2. Vérifier les logs d'audit: table `document_access_logs`
3. Tester avec `php artisan tinker`

---

**Dernière mise à jour:** 2025-10-23
**Version:** 1.0.0
**Auteur:** Système de gestion médicale
