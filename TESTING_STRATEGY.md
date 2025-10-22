# 🧪 Stratégie de Tests Complète - Laravel 12 Ready

**Objectif:** Atteindre 90%+ de couverture pour garantir une migration Laravel 12 sans problème

---

## 📊 État Actuel

- **Tests existants:** 47 tests
- **Controllers:** 58 fichiers
- **Coverage:** ~40% estimé
- **Objectif:** 90%+ coverage

---

## 🎯 Phase 2: Tests Backend (Pest PHP)

### 2.1 Tests Controllers Admin (Priority 1)

#### ✅ Déjà créés:
- `AppointmentControllerTest.php` (20 tests)
- `PatientControllerTest.php` (18 tests)
- `MedicalRecordControllerTest.php` (16 tests)

#### 🔄 À créer (Critiques):

**InvoiceControllerTest.php**
```php
- it('creates invoice with line items')
- it('calculates total automatically')
- it('generates invoice PDF')
- it('sends invoice email')
- it('validates payment status')
- it('prevents negative amounts')
- it('applies discounts correctly')
```

**PrescriptionControllerTest.php**
```php
- it('creates prescription with medications')
- it('validates medication dosage')
- it('prevents duplicate active prescriptions')
- it('generates prescription PDF')
- it('logs prescription access (GDPR)')
- it('validates doctor signature')
```

**MedicalCertificateControllerTest.php**
```php
- it('creates medical certificate')
- it('generates unique certificate number')
- it('validates expiry date')
- it('generates certificate PDF')
- it('verifies certificate publicly')
- it('prevents certificate forgery')
```

**DoctorControllerTest.php**
```php
- it('lists doctors with specializations')
- it('creates doctor with user account')
- it('assigns permissions correctly')
- it('manages doctor schedule')
- it('filters by specialization')
```

**TimeSlotControllerTest.php**
```php
- it('creates time slots')
- it('prevents overlapping slots')
- it('marks slots as unavailable')
- it('bulk creates weekly slots')
- it('filters available slots by doctor')
```

**DashboardControllerTest.php**
```php
- it('shows appointment statistics')
- it('calculates revenue metrics')
- it('shows pending appointments count')
- it('filters stats by date range')
- it('shows top patients')
```

**WaitingRoomControllerTest.php**
```php
- it('adds patient to waiting room')
- it('updates queue position')
- it('calls next patient')
- it('removes patient from queue')
- it('shows waiting time estimate')
```

**NotificationPreferenceControllerTest.php**
```php
- it('updates email notification preferences')
- it('updates SMS preferences')
- it('validates phone number for SMS')
- it('disables all notifications')
```

**MedicalInventoryControllerTest.php**
```php
- it('lists inventory items')
- it('creates item with stock level')
- it('updates stock quantity')
- it('alerts on low stock')
- it('tracks stock movements')
```

**PaymentControllerTest.php**
```php
- it('records cash payment')
- it('records card payment')
- it('generates payment receipt')
- it('validates payment amount')
- it('prevents duplicate payments')
```

**GdprControllerTest.php**
```php
- it('exports patient data')
- it('anonymizes patient data')
- it('deletes patient account with consent')
- it('logs data export request')
```

---

### 2.2 Tests Models (Priority 1)

**tests/Unit/Models/PatientTest.php**
```php
- it('has relationships correctly defined')
- it('scopes work properly')
- it('full name accessor works')
- it('age calculation is accurate')
- it('soft deletes cascade')
```

**tests/Unit/Models/AppointmentTest.php**
```php
- it('validates appointment overlaps')
- it('status transitions are valid')
- it('cancellation rules work')
- it('reminder notifications sent')
```

**tests/Unit/Models/InvoiceTest.php**
```php
- it('calculates total with tax')
- it('applies discount correctly')
- it('generates unique invoice number')
- it('marks as paid correctly')
```

**tests/Unit/Models/PrescriptionTest.php**
```php
- it('validates medication interactions')
- it('checks expiry status')
- it('formats dosage instructions')
```

---

### 2.3 Tests Services (Priority 2)

**tests/Unit/Services/PdfGeneratorServiceTest.php**
```php
- it('generates invoice PDF with correct data')
- it('generates prescription PDF with logo')
- it('generates medical certificate PDF')
- it('handles missing data gracefully')
- it('stores PDF in correct location')
```

**tests/Unit/Services/NotificationServiceTest.php**
```php
- it('sends appointment reminder email')
- it('sends SMS notification')
- it('queues notifications properly')
- it('respects user preferences')
- it('throttles notification sending')
```

**tests/Unit/Services/AvatarServiceTest.php**
```php
- it('uploads avatar successfully')
- it('resizes image to correct dimensions')
- it('validates file type')
- it('deletes old avatar on update')
```

**tests/Unit/Services/CacheServiceTest.php**
```php
- it('caches dashboard stats')
- it('invalidates cache on update')
- it('sets correct TTL')
```

---

### 2.4 Tests Policies (Priority 2)

**tests/Feature/Policies/PatientPolicyTest.php**
```php
- it('admin can view all patients')
- it('doctor can view assigned patients')
- it('patient can view own data')
- it('secretary cannot delete patients')
```

**tests/Feature/Policies/MedicalRecordPolicyTest.php**
```php
- it('doctor can view own medical records')
- it('patient can view own medical records')
- it('admin can view all records')
- it('logs unauthorized access attempts')
```

---

### 2.5 Tests Middleware (Priority 3)

**tests/Feature/Middleware/CheckRoleTest.php**
```php
- it('allows admin to access admin routes')
- it('blocks patient from admin routes')
- it('redirects unauthorized users')
```

**tests/Feature/Middleware/SetLocaleTest.php**
```php
- it('sets locale from request')
- it('falls back to default locale')
- it('supports fr, en, ar')
```

**tests/Feature/Middleware/LogAccessTest.php**
```php
- it('logs medical data access')
- it('stores IP address')
- it('records action type')
```

---

## 🎭 Phase 3: Tests Frontend (Playwright E2E)

### 3.1 Configuration Playwright

**playwright.config.ts**
```typescript
export default defineConfig({
  testDir: './tests/e2e',
  fullyParallel: true,
  forbidOnly: !!process.env.CI,
  retries: process.env.CI ? 2 : 0,
  workers: process.env.CI ? 1 : undefined,
  reporter: 'html',
  use: {
    baseURL: 'http://localhost:8000',
    trace: 'on-first-retry',
  },
  projects: [
    { name: 'chromium', use: { ...devices['Desktop Chrome'] } },
    { name: 'firefox', use: { ...devices['Desktop Firefox'] } },
  ],
});
```

### 3.2 Tests E2E Critiques

**tests/e2e/auth/login.spec.ts**
```typescript
test('user can login successfully', async ({ page }) => {
  await page.goto('/login');
  await page.fill('[name="email"]', 'admin@cabinet.com');
  await page.fill('[name="password"]', 'Admin@123');
  await page.click('button[type="submit"]');
  await expect(page).toHaveURL('/dashboard');
});

test('shows error on invalid credentials', async ({ page }) => {
  await page.goto('/login');
  await page.fill('[name="email"]', 'wrong@test.com');
  await page.fill('[name="password"]', 'wrong');
  await page.click('button[type="submit"]');
  await expect(page.locator('.error')).toContain Text('Invalid credentials');
});
```

**tests/e2e/appointments/create.spec.ts**
```typescript
test('admin creates appointment', async ({ page }) => {
  await loginAsAdmin(page);
  await page.goto('/admin/appointments/create');
  await page.selectOption('[name="patient_id"]', '1');
  await page.selectOption('[name="doctor_id"]', '1');
  await page.fill('[name="appointment_date"]', '2025-12-01');
  await page.click('button[type="submit"]');
  await expect(page).toHaveURL(/\/admin\/appointments$/);
  await expect(page.locator('.success')).toContainText('Appointment created');
});
```

**tests/e2e/patients/profile.spec.ts**
```typescript
test('patient views own profile', async ({ page }) => {
  await loginAsPatient(page);
  await page.goto('/profile');
  await expect(page.locator('h1')).toContainText('My Profile');
  await expect(page.locator('[name="name"]')).toBeVisible();
});

test('patient updates profile', async ({ page }) => {
  await loginAsPatient(page);
  await page.goto('/settings/profile');
  await page.fill('[name="phone"]', '+212612345678');
  await page.click('button[type="submit"]');
  await expect(page.locator('.success')).toContainText('Profile updated');
});
```

**tests/e2e/dark-mode/theme.spec.ts**
```typescript
test('dark mode toggle works', async ({ page }) => {
  await page.goto('/');
  await page.click('[data-testid="theme-toggle"]');
  await expect(page.locator('html')).toHaveClass(/dark/);

  // Verify persistence
  await page.reload();
  await expect(page.locator('html')).toHaveClass(/dark/);
});
```

**tests/e2e/i18n/language-switch.spec.ts**
```typescript
test('switches language to French', async ({ page }) => {
  await page.goto('/');
  await page.click('[data-testid="language-switcher"]');
  await page.click('[data-value="fr"]');
  await expect(page.locator('h1')).toContainText('Bienvenue');
});

test('persists language preference', async ({ page }) => {
  await page.goto('/');
  await page.click('[data-testid="language-switcher"]');
  await page.click('[data-value="de"]');
  await page.reload();
  await expect(page.locator('html')).toHaveAttribute('lang', 'de');
});
```

**tests/e2e/wayfinder/navigation.spec.ts**
```typescript
test('navigation links work with Wayfinder', async ({ page }) => {
  await loginAsAdmin(page);
  await page.click('[href="/admin/patients"]');
  await expect(page).toHaveURL('/admin/patients');
  await expect(page.locator('h1')).toContainText('Patients');
});

test('active route highlighting works', async ({ page }) => {
  await loginAsAdmin(page);
  await page.goto('/admin/appointments');
  await expect(page.locator('[href="/admin/appointments"]'))
    .toHaveClass(/active/);
});
```

---

## 🚀 Commandes Essentielles

### Backend Tests
```bash
# Lancer tous les tests
vendor/bin/pest

# Lancer tests spécifiques
vendor/bin/pest tests/Feature/Admin/AppointmentControllerTest.php

# Avec coverage (si Xdebug activé)
vendor/bin/pest --coverage --min=90

# Tests parallèles
vendor/bin/pest --parallel

# Tests avec rapport détaillé
vendor/bin/pest --verbose
```

### Frontend Tests
```bash
# Installer Playwright
npm install -D @playwright/test

# Lancer tests E2E
npx playwright test

# Mode UI interactif
npx playwright test --ui

# Tests spécifiques
npx playwright test tests/e2e/auth/

# Générer rapport
npx playwright show-report
```

---

## 📈 Métriques de Succès

### Objectifs Phase 2
- ✅ 150+ tests Pest
- ✅ 90%+ code coverage
- ✅ 0 test failures
- ✅ < 30s execution time

### Objectifs Phase 3
- ✅ 40+ tests E2E Playwright
- ✅ Tests sur Chrome + Firefox
- ✅ Tests responsive mobile
- ✅ < 5min execution time

---

## 🔧 Laravel 12 Compatibility Checklist

### Tests à ajouter spécifiquement pour Laravel 12:

1. **Deprecation Warnings**
```php
it('does not use deprecated methods', function () {
    // Test for removed Laravel 11 methods
    expect(method_exists(Model::class, 'oldMethod'))->toBeFalse();
});
```

2. **Database Schema**
```php
it('uses correct column types for Laravel 12', function () {
    $schema = Schema::getColumnType('users', 'id');
    expect($schema)->toBe('bigint');
});
```

3. **Route Definitions**
```php
it('routes are compatible with Laravel 12', function () {
    $routes = Route::getRoutes();
    expect($routes)->not->toBeEmpty();
});
```

---

## 🎯 Priorités d'Implémentation

### Semaine 1 (NOW)
1. ✅ AppointmentController (FAIT)
2. ✅ PatientController (FAIT)
3. ✅ MedicalRecordController (FAIT)
4. InvoiceController
5. PrescriptionController

### Semaine 2
6. MedicalCertificateController
7. DoctorController
8. TimeSlotController
9. Models (Patient, Appointment, Invoice)
10. Services (PdfGenerator, Notification)

### Semaine 3
11. Policies (tous)
12. Middleware (tous)
13. Playwright setup
14. E2E Auth tests
15. E2E Appointment tests

### Semaine 4
16. E2E Patient tests
17. E2E Dark mode tests
18. E2E I18n tests
19. Coverage reports
20. Documentation

---

## 📝 Notes Importantes

### GDPR Compliance Testing
Tous les tests de **medical data access** doivent vérifier:
- ✅ Access logs créés
- ✅ User ID enregistré
- ✅ IP address logged
- ✅ Action type (view/create/update/delete)

### Database Transactions
Tous les tests Feature utilisent:
```php
uses(RefreshDatabase::class);
```

### Factories Required
Vérifier que tous les models ont des factories:
```bash
php artisan make:factory ModelNameFactory
```

---

**Généré le:** 2025-10-18
**Version Laravel:** 11 → 12 ready
**Coverage Objectif:** 90%+
