# i18n Implementation Checklist
**Track Progress Module by Module**

---

## ✅ Phase 1: High Priority (Critical Daily-Use Pages)

### Module 1: Hospitalizations ✅ COMPLETE
- [x] `pages/Admin/Hospitalizations/Index.vue`
- [x] `pages/Admin/Hospitalizations/Show.vue`
- [x] `pages/Admin/Hospitalizations/Create.vue`
- [x] `pages/Admin/Hospitalizations/Edit.vue`
- [x] `pages/Admin/Hospitalizations/Rooms.vue`
- [x] Backend translations added (EN/FR/DE)
- [x] Tested language switching
- [x] No console errors

**Completed:** November 4, 2025
**Time Spent:** ~3 hours

---

### Module 2: Invoices 🎯 NEXT
- [ ] `pages/Admin/Invoices/Index.vue` (18 strings)
- [ ] `pages/Admin/Invoices/Show.vue` (14 strings)
- [ ] `pages/Admin/Invoices/Create.vue` (5 strings)
- [ ] `pages/Admin/Invoices/Edit.vue` (6 strings)
- [ ] Backend translations: ✅ Already exist
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 3-4 hours
**Backend Keys:** `ui.admin.invoices.*` (30+ keys available)

---

### Module 3: Prescriptions
- [ ] `pages/Admin/Prescriptions/Index.vue` (17 strings)
- [ ] `pages/Admin/Prescriptions/Edit.vue` (13 strings)
- [ ] `pages/Admin/Prescriptions/Show.vue` (10 strings)
- [ ] `pages/Admin/Prescriptions/Create.vue` (10 strings)
- [ ] Backend translations: ✅ Already exist
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 4-5 hours
**Backend Keys:** `ui.admin.prescriptions.*` (25+ keys available)

---

### Module 4: Medical Certificates
- [ ] `pages/Admin/MedicalCertificates/Show.vue` (15 strings)
- [ ] `pages/Admin/MedicalCertificates/Edit.vue` (13 strings)
- [ ] `pages/Admin/MedicalCertificates/Index.vue` (13 strings)
- [ ] `pages/Admin/MedicalCertificates/Create.vue` (10 strings)
- [ ] Backend translations: ✅ Already exist
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 4-5 hours
**Backend Keys:** `ui.admin.medical_certificates.*` (30+ keys available)

---

### Module 5: Appointments
- [ ] `pages/Admin/Appointments/Create.vue` (17 strings)
- [ ] `pages/Admin/Appointments/Index.vue` (18 strings - **partial**)
  - Note: Already has `useI18n`, need to complete remaining strings
- [ ] Backend translations: ✅ Already exist
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 3 hours
**Backend Keys:** `ui.admin.appointments.*` (45+ keys available)

---

### Module 6: Medical Records
- [ ] `pages/Admin/MedicalRecords/Create.vue` (12 strings)
- [ ] `pages/Admin/MedicalRecords/Index.vue` (10 strings)
- [ ] `pages/Admin/MedicalRecords/Show.vue` (8 strings)
- [ ] `pages/Admin/MedicalRecords/Edit.vue` (7 strings)
- [ ] Backend translations: ✅ Already exist
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 3 hours
**Backend Keys:** `ui.admin.medical_records.*` (25+ keys available)

---

### Module 7: Doctor Portal
- [ ] `pages/Doctor/Profile.vue` (12 strings)
- [ ] `pages/Doctor/Appointments/Index.vue` (12 strings)
- [ ] `pages/Doctor/Appointments/Show.vue` (11 strings)
- [ ] `pages/Doctor/Patients/Show.vue` (10 strings)
- [ ] `pages/Doctor/Dashboard.vue` (6 strings)
- [ ] `pages/Doctor/Patients/Index.vue` (5 strings)
- [ ] `pages/Doctor/Consultation/InProgress.vue` (19 strings - **partial**)
- [ ] `pages/Doctor/Agenda/Index.vue` (2 strings)
- [ ] `pages/Doctor/WaitingRoom/Index.vue` (2 strings)
- [ ] Backend translations: ✅ Already exist
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 5-6 hours
**Backend Keys:** `ui.dashboard.*`, `ui.consultation.*`, various admin keys

---

### Module 8: Partial i18n Completion (High Priority)
- [ ] `pages/Admin/Doctors/Index.vue` (37 remaining strings - **partial**)
- [ ] `pages/Admin/Patients/Index.vue` (32 remaining strings - **partial**)
- [ ] Backend translations: ✅ Already exist
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 4-5 hours
**Note:** These files already have `useI18n()` imported, just need to replace remaining hardcoded strings

---

### Module 9: Patients
- [ ] `pages/Admin/Patients/History.vue` (7 strings)
- [ ] Backend translations: ✅ Already exist
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 1 hour

---

### Module 10: Video Conferences (Settings)
- [ ] `pages/Settings/VideoConferences/Show.vue` (12 strings)
- [ ] `pages/Settings/VideoConferences/Index.vue` (4 strings)
- [ ] `pages/Settings/VideoConferences/Room.vue` (2 strings)
- [ ] Backend translations: ✅ Already exist
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 2 hours
**Backend Keys:** `ui.video_conferences.*`

---

## 🟡 Phase 2: Medium Priority (Admin Configuration)

### Module 11: Time Slots Management
- [ ] `pages/Admin/TimeSlots/Index.vue` (51 strings)
- [ ] **Add backend translations:** `ui.time_slots.*`
  - [ ] Add to `lang/en/ui.php`
  - [ ] Add to `lang/fr/ui.php`
  - [ ] Add to `lang/de/ui.php`
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 4 hours
**Backend Status:** ⚠️ Need to add translation keys

---

### Module 12: Medical AI
- [ ] `pages/Admin/MedicalAI/Index.vue` (49 strings)
- [ ] **Add backend translations:** `ui.medical_ai.*`
  - [ ] Add to `lang/en/ui.php`
  - [ ] Add to `lang/fr/ui.php`
  - [ ] Add to `lang/de/ui.php`
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 4 hours
**Backend Status:** ⚠️ Need to add translation keys

---

### Module 13: Application Settings
- [ ] `pages/Admin/Settings/Application.vue` (38 strings)
- [ ] `pages/Admin/Settings/Unified.vue` (36 strings)
- [ ] `pages/Admin/Settings/Appearance.vue` (15 strings - **partial**)
- [ ] Backend translations: ✅ Mostly exist (`ui.settings.*`, `ui.application_settings.*`)
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 4-5 hours

---

### Module 14: Data Management
- [ ] `pages/Admin/DataManagement/Index.vue` (33 strings)
- [ ] **Add backend translations:** `ui.admin.data_management.*`
  - [ ] Add to `lang/en/ui.php`
  - [ ] Add to `lang/fr/ui.php`
  - [ ] Add to `lang/de/ui.php`
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 3 hours
**Backend Status:** ⚠️ Need to add translation keys

---

### Module 15: Data Retention & GDPR
- [ ] `pages/Admin/DataRetention/Create.vue` (30 strings)
- [ ] `pages/Admin/DataRetention/Edit.vue` (22 strings)
- [ ] `pages/Admin/DataRetention/Show.vue` (18 strings)
- [ ] `pages/Admin/DataRetention/Index.vue` (18 strings)
- [ ] `pages/Admin/Gdpr/PrivacyPolicy.vue` (27 strings)
- [ ] `pages/Admin/Gdpr/Index.vue` (24 strings)
- [ ] `pages/Admin/Gdpr/ProcessingRegistry.vue` (12 strings)
- [ ] Backend translations: ✅ Already exist (`ui.gdpr.*`)
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 5-6 hours

---

### Module 16: Intake Forms
- [ ] `pages/Admin/IntakeForms/Show.vue` (28 strings)
- [ ] `pages/Admin/IntakeForms/Index.vue` (20 strings)
- [ ] `pages/Admin/IntakeForms/Create.vue` (15 strings)
- [ ] `pages/Admin/IntakeForms/QrCode.vue` (10 strings)
- [ ] Backend translations: Check if exists
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 3-4 hours

---

### Module 17: Staff Management
- [ ] `pages/Admin/Staff/Leaves.vue` (27 strings)
- [ ] `pages/Admin/Staff/Show.vue` (23 strings)
- [ ] `pages/Admin/Staff/Create.vue` (21 strings)
- [ ] `pages/Admin/Staff/Edit.vue` (18 strings)
- [ ] `pages/Admin/Staff/Index.vue` (15 strings)
- [ ] **Extend backend translations:** `ui.admin.staff.leaves.*`
  - [ ] Add to `lang/en/ui.php`
  - [ ] Add to `lang/fr/ui.php`
  - [ ] Add to `lang/de/ui.php`
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 4-5 hours
**Backend Status:** ⚠️ Need to extend existing keys

---

### Module 18: Recurring Invoices
- [ ] `pages/Admin/RecurringInvoices/Show.vue` (25 strings)
- [ ] `pages/Admin/RecurringInvoices/Index.vue` (14 strings - **partial**)
- [ ] `pages/Admin/RecurringInvoices/Create.vue` (20 strings)
- [ ] `pages/Admin/RecurringInvoices/Edit.vue` (18 strings)
- [ ] Backend translations: ✅ Already exist (`ui.recurring_invoices.*`)
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 3-4 hours

---

### Module 19: Operating Rooms
- [ ] `pages/Admin/OperatingRooms/Schedule.vue` (22 strings)
- [ ] `pages/Admin/OperatingRooms/Index.vue` (18 strings)
- [ ] Backend translations: ✅ Already exist (`ui.operating_rooms.*`)
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 2-3 hours

---

### Module 20: Prescription Templates
- [ ] `pages/Admin/PrescriptionTemplates/Index.vue` (21 strings)
- [ ] `pages/Admin/PrescriptionTemplates/Create.vue` (15 strings)
- [ ] `pages/Admin/PrescriptionTemplates/Edit.vue` (13 strings)
- [ ] Backend translations: Check if exists
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 2-3 hours

---

### Module 21: Patient Consents
- [ ] `pages/Admin/PatientConsents/Create.vue` (20 strings)
- [ ] `pages/Admin/PatientConsents/Edit.vue` (19 strings)
- [ ] `pages/Admin/PatientConsents/Index.vue` (18 strings)
- [ ] `pages/Admin/PatientConsents/Show.vue` (17 strings)
- [ ] Backend translations: ✅ Already exist (`ui.gdpr.*`)
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 3-4 hours

---

### Module 22: Access Logs
- [ ] `pages/Admin/AccessLogs/Index.vue` (20 strings)
- [ ] `pages/Admin/Security/AccessLogDetails.vue` (18 strings)
- [ ] Backend translations: ✅ Already exist (`ui.gdpr.access_logs`)
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 2 hours

---

### Module 23: External Partner Portal
- [ ] `pages/External/UploadResults.vue` (18 strings)
- [ ] `pages/External/Dashboard.vue` (17 strings)
- [ ] `pages/External/Login.vue` (10 strings)
- [ ] Backend translations: Check if exists
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 2-3 hours

---

### Module 24: Delivery Rooms
- [ ] `pages/Admin/DeliveryRooms/Show.vue` (18 strings)
- [ ] `pages/Admin/DeliveryRooms/Deliveries.vue` (16 strings)
- [ ] `pages/Admin/DeliveryRooms/Index.vue` (15 strings)
- [ ] Backend translations: ✅ Already exist (`ui.delivery_rooms.*`)
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 2-3 hours

---

### Module 25: Emergency/Triage
- [ ] `pages/Admin/Emergency/TriageBoard.vue` (16 strings)
- [ ] Backend translations: ✅ Already exist (`ui.emergency.*`)
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 2 hours

---

### Module 26: Pricing
- [ ] `pages/Admin/Pricing/Index.vue` (15 strings)
- [ ] `pages/Admin/Pricing/Edit.vue` (14 strings)
- [ ] `pages/Admin/Pricing/Create.vue` (12 strings)
- [ ] Backend translations: ✅ Already exist (`ui.pricing.*`)
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 2-3 hours

---

### Module 27: Payments
- [ ] `pages/Admin/Payments/Show.vue` (15 strings)
- [ ] `pages/Admin/Payments/Index.vue` (14 strings)
- [ ] `pages/Admin/Payments/Create.vue` (13 strings)
- [ ] Backend translations: Check if exists
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 2 hours

---

### Module 28: Inventory
- [ ] `pages/Admin/Inventory/Show.vue` (14 strings)
- [ ] `pages/Admin/Inventory/Reports.vue` (13 strings)
- [ ] `pages/Admin/Inventory/Alerts.vue` (12 strings)
- [ ] `pages/Admin/Inventory/Create.vue` (11 strings)
- [ ] `pages/Admin/Inventory/Edit.vue` (10 strings)
- [ ] `pages/Admin/Inventory/Index.vue` (10 strings)
- [ ] Backend translations: Check if exists
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 3-4 hours

---

### Module 29: Notification Preferences
- [ ] `pages/Admin/NotificationPreferences/Index.vue` (13 strings)
- [ ] Backend translations: Check if exists
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 1 hour

---

### Module 30: Suppliers
- [ ] `pages/Admin/Suppliers/Show.vue` (12 strings)
- [ ] `pages/Admin/Suppliers/Index.vue` (11 strings)
- [ ] `pages/Admin/Suppliers/Edit.vue` (10 strings)
- [ ] `pages/Admin/Suppliers/Create.vue` (9 strings)
- [ ] Backend translations: Check if exists
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 2 hours

---

### Module 31: Waiting Room (Admin)
- [ ] `pages/Admin/WaitingRoom/Index.vue` (8 strings)
- [ ] Backend translations: ✅ Already exist (`ui.dashboard.waiting_room`)
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 1 hour

---

### Module 32: Patient Registration
- [ ] `pages/Admin/PatientRegistrationQR.vue` (6 strings)
- [ ] Backend translations: Check if exists
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 30 minutes

---

### Module 33: Dashboard (Admin)
- [ ] `pages/Admin/Dashboard.vue` (1 string - **partial**)
- [ ] Backend translations: ✅ Already exist
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 15 minutes

---

### Module 34: Shared Components
- [ ] `components/AppSidebar.vue` (2 strings - **partial**)
- [ ] `components/QuickPatientSearch.vue` (2 strings)
- [ ] `components/patient/ConsultationTimeline.vue` (4 strings)
- [ ] `components/patient/MedicationAlerts.vue` (9 strings)
- [ ] `components/patient/HealthChart.vue` (2 strings)
- [ ] `components/appointment/QuickDatePicker.vue` (5 strings)
- [ ] `components/appointment/AvailabilityCalendar.vue` (2 strings)
- [ ] `components/homepage/MobileMenu.vue` (3 strings)
- [ ] `components/AppSidebarHeader.vue` (1 string)
- [ ] `components/AppHeader.vue` (1 string)
- [ ] Backend translations: ✅ Already exist
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 2-3 hours

---

### Module 35: Auth Pages
- [ ] `pages/auth/patients/Profile.vue` (6 strings)
- [ ] `pages/auth/patients/Index.vue` (5 strings)
- [ ] `pages/auth/appointments/NeedsConfirmation.vue` (4 strings)
- [ ] `pages/auth/appointments/AppointmentIndex.vue` (3 strings)
- [ ] `pages/auth/appointments/Confirmed.vue` (2 strings)
- [ ] `pages/auth/appointments/AppointmentBookingCreate.vue` (15 strings)
- [ ] `pages/auth/appointments/steps/AppointmentMembers.vue` (12 strings)
- [ ] Backend translations: ✅ Already exist
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 2-3 hours

---

## 🟢 Phase 3: Low Priority

### Module 36: Staff Leaves
- [ ] `pages/Staff/Leaves/Index.vue` (24 strings)
- [ ] Backend translations: Check if exists
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 2 hours

---

### Module 37: Patient Portal
- [ ] `pages/patient/Dashboard.vue` (21 strings)
- [ ] `pages/patient/Profile.vue` (6 strings - **partial**)
- [ ] `layouts/patient/PatientLayout.vue` (4 strings - **partial**)
- [ ] Backend translations: ✅ Already exist (`ui.patient_profile.*`)
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 2 hours

---

### Module 38: Intake Form
- [ ] `pages/IntakeForm/Completed.vue` (6 strings)
- [ ] Backend translations: Check if exists
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 30 minutes

---

### Module 39: Settings Profile
- [ ] `pages/settings/Profile.vue` (1 string - **partial**)
- [ ] Backend translations: ✅ Already exist
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 15 minutes

---

### Module 40: Marketing Layout
- [ ] `layouts/marketing/MarketingLayout.vue` (2 strings)
- [ ] Backend translations: ✅ Already exist (`ui.homepage.*`, `ui.marketing.*`)
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 15 minutes

---

### Module 41: Welcome Page
- [ ] `pages/Welcome.vue` (8 strings)
- [ ] Backend translations: ✅ Already exist (`ui.homepage.*`)
- [ ] Test language switching
- [ ] Verify no console errors

**Estimated Time:** 1 hour

---

## 📊 Progress Summary

### Overall Progress
- [ ] Phase 1: High Priority (10 modules, ~380 strings)
- [ ] Phase 2: Medium Priority (31 modules, ~1,130 strings)
- [ ] Phase 3: Low Priority (6 modules, ~70 strings)

### Completed Modules: 1/41 (2.4%)
### Total Estimated Time: 46-62 hours
### Time Spent: ~3 hours (5%)
### Remaining: ~43-59 hours (95%)

---

## 🎯 Current Sprint

**Week 1 Goals:**
- [x] ~~Hospitalizations~~ ✅ Complete
- [ ] Invoices (3-4 hours)
- [ ] Prescriptions (4-5 hours)
- [ ] Medical Certificates (4-5 hours)

**Target:** Complete 4 modules (Hospitalizations + 3 more) by end of week

---

**Last Updated:** November 4, 2025 23:00 UTC
**Next Update:** After completing Invoices module
