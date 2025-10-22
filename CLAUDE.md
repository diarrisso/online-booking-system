# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

A complete medical practice management system built with Laravel 12 and Vue.js 3 + Inertia.js. The system handles appointments, medical records, prescriptions, invoices, patient documents, and GDPR compliance. **Project is ~98% complete** (see TODO.md for remaining items).

## Core Technologies & Versions

- **Backend:** Laravel 12, PHP 8.4, MySQL 8.0
- **Frontend:** Vue 3 (Composition API), Inertia.js v2, TypeScript
- **UI:** Tailwind CSS 3, shadcn/vue (Radix Vue components)
- **Auth:** Laravel Fortify (2FA), Sanctum (API tokens)
- **Routing:** Laravel Wayfinder (type-safe routes)
- **i18n:** vue-i18n (FR/DE/EN support)
- **Real-time:** Laravel Reverb + Echo (WebSockets)
- **Testing:** Pest PHP 3 (28 tests written)
- **Dev Tools:** Laravel Telescope, Debugbar, Pint (formatter)

## Essential Commands

### Development
```bash
# Start all dev services (server + queue + logs + vite)
composer run dev

# Individual services
php artisan serve
npm run dev
php artisan queue:work

# Run tests with filter
php artisan test --filter=FeatureName

# Format code (REQUIRED before commits)
vendor/bin/pint --dirty
```

### Database
```bash
# Fresh setup with test data
php artisan migrate:fresh --seed

# Seed specific data
php artisan db:seed --class=RolesAndPermissionsSeeder
php artisan db:seed --class=AdminUserSeeder
```

### MCP Servers (AI Integration)
```bash
# Start Laravel Boost MCP
php artisan boost:mcp

# Start custom Appointment MCP
php artisan mcp:serve AppointmentServer
```

## Architecture Patterns

### Multi-Role System
The application has 4 distinct user roles with different route files:
- **Admin** → `routes/admin.php` (full system access)
- **Doctor** → `routes/doctor.php` (consultations, prescriptions, medical records)
- **Secretary** → Limited admin access
- **Patient** → `routes/patient.php` (appointments, documents, profile)

### Route Organization (Laravel 12 Structure)
Routes are split by concern and registered in `bootstrap/app.php`:
- `web.php` - Public routes (welcome, homepage)
- `auth.php` - Authentication flows (login, register, password reset)
- `admin.php` - Admin panel (requires `role:admin` middleware)
- `doctor.php` - Doctor interface (requires `role:doctor` middleware)
- `patient.php` - Patient portal (requires auth)
- `settings.php` - User settings (profile, password, 2FA)
- `api.php` - Public API endpoints
- `routes/mobile.php` - Mobile API (`/api/mobile/*`, Sanctum auth)
- `channels.php` - Broadcast channel authorization

### Middleware Architecture
Custom middleware registered in `bootstrap/app.php`:
- `CheckRole` - Role-based access (admin, doctor, secretary, patient)
- `CheckPermission` - Granular permission checking
- `AppointementConfirmMiddleware` - Prevents booking conflicts
- `SetLocale` - Language switching (FR/DE/EN)
- `HandleAppearance` - Dark mode persistence
- `HandleInertiaRequests` - Shares auth user, permissions, translations

### Frontend Structure

**Type-Safe Routing with Wayfinder:**
```typescript
// Auto-generated type-safe routes from Laravel routes
import { profile, appointments } from '@/routes'

// Usage in components
router.visit(profile.edit())
router.visit(appointments.index({ query: { status: 'pending' } }))
```

**Composables Pattern (Organized by Category):**
```
composables/
├── core/          # Low-level utilities (useStorage, useCookie, useEnvironment)
├── features/      # Business logic (useAuth, usePermissions, useUser, useTheme, useI18n)
├── forms/         # Form helpers (usePatientForm, useValidation, useFormMessages)
├── ui/            # UI utilities (useChartTheme, useLazyLoad)
└── utils/         # Generic helpers (useInitials, useFormSteps)
```

**Component Libraries:**
- **shadcn/vue** - Primary UI components (Button, Dialog, Select, etc.)
- **Radix Vue** - Unstyled accessible primitives
- **Chart.js + vue-chartjs** - Dashboard charts (Line, Bar, Doughnut)
- **PrimeVue** - Complex data tables (limited use)

### i18n Implementation
- **Backend:** Laravel lang files (`lang/fr/`, `lang/de/`, `lang/en/`)
- **Frontend:** vue-i18n with SSR-shared translations via Inertia props
- Translations loaded in `HandleInertiaRequests` middleware as shared props
- Language switch persists in `locale` cookie via `SetLocale` middleware

### PDF Generation
Uses `barryvdh/laravel-dompdf` with custom templates:
- Service: `app/Services/PdfGeneratorService.php`
- Views: `resources/views/pdfs/` (Blade templates)
- Features: QR codes (endroid/qr-code), watermarks, professional layouts

### Real-time Features (Broadcasting)
- **Waiting Room:** Real-time patient check-ins, queue updates
- **Events:** `WaitingRoomUpdated`, `PatientCalled`, `PatientCheckedIn`
- **Channel Auth:** `routes/channels.php` (private channels per user role)
- **Frontend:** Laravel Echo + Pusher protocol (via Reverb)

### Form Validation Pattern
**Always use Form Request classes** (not inline validation):
```php
// Example: app/Http/Requests/Settings/ProfileUpdateRequest.php
class ProfileUpdateRequest extends FormRequest
{
    public function rules(): array { /* ... */ }
    public function messages(): array { /* ... */ }
}
```

### Permission System
Granular permissions managed via Eloquent (no Spatie package):
- Models: `Role`, `Permission`, `RolePermission`, `UserPermission`
- Check in Blade: `@can('view-patients')`
- Check in Vue: `usePermissions().hasPermission('view-patients')`
- Check in Controller: `$this->authorize('view', $patient)`

## Database Architecture

### Key Relationships
- **Patient** → belongsTo User, hasMany Appointments, hasMany FamilyMembers
- **Doctor** → belongsTo User, hasMany Appointments, hasMany Consultations
- **Appointment** → belongsTo Patient, belongsTo Doctor, belongsTo TimeSlot, belongsTo AppointmentType
- **Consultation** → belongsTo Appointment, hasMany InternalMessages
- **Invoice** → belongsTo Patient, hasMany Payments (polymorphic)

### Performance Optimizations
- 58 database indexes created (see migration `2025_10_15_203924_add_database_indexes_for_performance.php`)
- Eager loading to prevent N+1 queries
- Soft deletes on critical tables (Patient, Doctor, Appointment, Invoice)

## Testing Conventions

**Using Pest PHP 3** - Examples:
```php
it('creates an appointment', function () {
    $user = User::factory()->create();
    $response = $this->actingAs($user)->post('/appointments', [...]);
    $response->assertRedirect();
});

// Use specific assertions (not assertStatus)
$response->assertSuccessful();
$response->assertForbidden();
$response->assertNotFound();

// Use datasets for validation tests
it('validates required fields', function ($field) {
    // ...
})->with(['email', 'password', 'name']);
```

**Test Accounts (Seeded):**
```
Admin:     admin@cabinet.com     / Admin@123
Doctor:    docteur@cabinet.com   / Docteur@123
Secretary: secretaire@cabinet.com / Secretaire@123
```

## Important Conventions

### PHP
- Constructor property promotion required: `public function __construct(public GitHub $github)`
- Explicit return types mandatory
- Use `Model::query()` not `DB::`
- Enum keys in TitleCase: `Gender::Male`, `AppointmentStatus::Confirmed`

### Vue/TypeScript
- Composition API only (no Options API)
- Single root element per component
- Use `<script setup lang="ts">`
- Forms use Inertia's `useForm()` helper
- Dark mode support via `dark:` classes

### Git Workflow
- Format before commit: `vendor/bin/pint --dirty`
- Never commit `.env` or secrets
- Test changes: `php artisan test --filter=RelatedTest`

## Production Checklist
```bash
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build
```

## Key Documentation Files
- **TODO.md** - Development roadmap (98% complete)
- **ROADMAP_TO_PRODUCTION.md** - Production deployment guide
- **TESTING_STRATEGY.md** - Test architecture and coverage
- **I18N_GUIDE.md** - Multi-language implementation details
- **MESSAGING_VIDEOCONF_README.md** - Real-time features guide
- **docs/** - Full API documentation (endpoints, examples)

## MCP Servers
Custom Model Context Protocol servers for AI integration:
- **AppointmentServer** - Appointment management tools
- **Laravel Boost** - Laravel-specific development tools

See `.mcp.json` for configuration.

---

**Last Updated:** 2025-10-22
**Project Status:** 98% Complete (Production Ready)
