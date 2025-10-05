# Claude Code Configuration

## Project-Specific Instructions

This is a complete medical practice management system built with Laravel 11 and Vue.js 3 + Inertia.js.

## 🎯 Project Status (40% Complete)

### ✅ Completed Features
- Authentication system with 2FA (Fortify)
- Role-based access control (Admin, Doctor, Secretary, Patient)
- Permission system with granular controls
- CRUD for Patients, Doctors, Appointments
- Medical Records (Index, Create, Show, Edit)
- Medical Certificates (Index, Create)
- Prescriptions (Index, Create)
- Invoices (Index, Create)
- Complete frontend navigation with collapsible menus
- Settings page
- Waiting Room page (UI only)
- Patient History page
- Time Slots management
- Inventory management (UI only)
- Security/GDPR pages (UI only)

### 🔄 In Progress / Partial
- Dashboard (basic UI, needs real statistics)
- PDF generation (structure ready, needs implementation)
- Document management (models ready, UI needed)
- Payment system (models ready, integration needed)

### ⏳ TODO (See TODO.md for full list)
**Priority 1:**
- Complete missing controllers (AccessLogs, Consents, DataRetention, WaitingRoom)
- Finish Show/Edit pages for Certificates, Prescriptions, Invoices
- Implement Patient Documents upload/download system
- Dashboard with real statistics and charts

**Priority 2:**
- Functional Waiting Room (check-in, queue management)
- Professional PDF generation (certificates, prescriptions, invoices)
- Email/SMS notification system
- Medical Inventory module
- Payment gateway integration

**Priority 3:**
- REST API for mobile app
- Automated tests (70% coverage target)
- Complete GDPR compliance
- Performance optimization (Redis cache)
- Documentation

## Test Accounts
```
Admin: admin@cabinet.com / Admin@123
Doctor: docteur@cabinet.com / Docteur@123
Secretary: secretaire@cabinet.com / Secretaire@123
```

## Common Commands

### Development
```bash
# Start development server
php artisan serve

# Run frontend build
npm run dev

# Watch for changes
npm run watch

# Seed roles and users
php artisan db:seed --class=RolesAndPermissionsSeeder
php artisan db:seed --class=AdminUserSeeder
php artisan db:seed --class=SpecializationSeeder
```

### Testing
```bash
# Run PHP tests
php artisan test

# Run specific test
php artisan test --filter=RolePermissionTest
```

### Database
```bash
# Run migrations
php artisan migrate

# Fresh migration with seed
php artisan migrate:fresh --seed

# Rollback last migration
php artisan migrate:rollback
```

## Project Structure
- `/app` - Laravel application code
  - `/Actions` - Fortify actions (user management)
  - `/Http/Controllers/Admin` - Admin panel controllers
  - `/Http/Controllers/Api` - API endpoints
  - `/Http/Middleware` - Custom middleware (CheckRole, CheckPermission)
  - `/Models` - Eloquent models
  - `/Policies` - Authorization policies
  - `/Services` - Business logic services (PdfGenerator, etc)
- `/resources/js` - Vue.js 3 + TypeScript + Inertia
  - `/components` - Reusable UI components
  - `/pages/Admin` - Admin panel pages
  - `/composables` - Vue composables (usePermissions)
- `/database` - Migrations and seeders
- `/routes` - API and web routes
  - `web.php` - Public routes
  - `admin.php` - Admin routes (role:admin middleware)
  - `api.php` - API routes

## Key Technologies
- **Backend:** Laravel 11, PHP 8.2+
- **Frontend:** Vue 3, Inertia.js, TypeScript
- **UI:** Tailwind CSS, Shadcn/ui components
- **DB:** MySQL 8.0
- **Auth:** Laravel Fortify (2FA)
- **PDF:** DomPDF (to be implemented)

## Important Notes
- All admin routes require authentication + admin role
- Medical data access is logged for GDPR compliance
- Patient documents are stored in `storage/app/public/documents`
- PDFs are generated in `storage/app/public/pdfs`
- Always use permissions before showing/hiding UI elements