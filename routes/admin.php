<?php

use App\Http\Controllers\Admin\AccessLogsController;
use App\Http\Controllers\Admin\AccountingExportController;
use App\Http\Controllers\Admin\AdvancedSettingsController;
use App\Http\Controllers\Admin\ApiKeyManagementController;
use App\Http\Controllers\Admin\AppearanceSettingsController;
use App\Http\Controllers\Admin\ApplicationSettingsController;
use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DataExportImportController;
use App\Http\Controllers\Admin\DataRetentionController;
use App\Http\Controllers\Admin\DeliveryRoomController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\EmergencyController;
use App\Http\Controllers\Admin\ExternalPartnerManagementController;
use App\Http\Controllers\Admin\GdprController;
use App\Http\Controllers\Admin\HospitalizationController;
use App\Http\Controllers\Admin\IntakeFormManagementController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\MedicalAIController;
use App\Http\Controllers\Admin\MedicalCertificateController;
use App\Http\Controllers\Admin\MedicalImageAnalysisController;
use App\Http\Controllers\Admin\MedicalInventoryController;
use App\Http\Controllers\Admin\MedicalRecordController;
use App\Http\Controllers\Admin\NotificationPreferenceController;
use App\Http\Controllers\Admin\OperatingRoomController;
use App\Http\Controllers\Admin\PatientConsentsController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Admin\PatientDocumentController;
use App\Http\Controllers\Admin\PatientHistoryController;
use App\Http\Controllers\Admin\PatientRegistrationQRController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\PrescriptionController;
use App\Http\Controllers\Admin\PrescriptionTemplateController;
use App\Http\Controllers\Admin\PricingController;
use App\Http\Controllers\Admin\RecurringInvoiceController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\StaffAttendanceController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\StaffLeaveController;
use App\Http\Controllers\Admin\StaffScheduleController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\TimeSlotController;
use App\Http\Controllers\Admin\WaitingRoomController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

// Shared access routes (Admin or Doctor)
Route::middleware(['auth', 'role:admin|doctor', 'log.access'])->prefix('admin')->name('admin.')->group(function () {
    // Prescriptions - read-only for doctors
    Route::get('prescriptions', [PrescriptionController::class, 'index'])->name('prescriptions.index');
    Route::get('prescriptions/{prescription}', [PrescriptionController::class, 'show'])->name('prescriptions.show');
});

Route::middleware(['auth', 'role:admin', 'log.access'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/statistics', [DashboardController::class, 'statistics'])->name('statistics');

    // Appointments Management
    Route::resource('appointments', AppointmentController::class);
    Route::patch('appointments/{id}/status', [AppointmentController::class, 'updateStatus'])->name('appointments.update-status');

    // Patients Management
    Route::resource('patients', PatientController::class);

    // Patient Documents Management (Admin uploads for patients)
    Route::prefix('patients/{patientId}/documents')->name('patients.documents.')->group(function () {
        Route::get('/', [PatientDocumentController::class, 'index'])->name('index');
        Route::post('/', [PatientDocumentController::class, 'store'])->name('store');
        Route::post('/bulk', [PatientDocumentController::class, 'bulkUpload'])->name('bulk');
    });

    // All Documents Management (listing all documents)
    Route::prefix('documents')->name('documents.')->group(function () {
        Route::get('/', [PatientDocumentController::class, 'indexAll'])->name('index'); // List all documents
        Route::get('/{id}/download', [PatientDocumentController::class, 'download'])->name('download');
        Route::get('/{id}/view', [PatientDocumentController::class, 'view'])->name('view');
        Route::patch('/{id}/visibility', [PatientDocumentController::class, 'updateVisibility'])->name('update-visibility');
        Route::delete('/{id}', [PatientDocumentController::class, 'destroy'])->name('destroy');
    });

    // Doctors Management
    Route::resource('doctors', DoctorController::class);

    // Staff Management
    Route::resource('staff', StaffController::class);

    // Staff Schedules
    Route::prefix('staff-schedules')->name('staff-schedules.')->group(function () {
        Route::get('/', [StaffScheduleController::class, 'index'])->name('index');
        Route::post('/', [StaffScheduleController::class, 'store'])->name('store');
        Route::put('/{schedule}', [StaffScheduleController::class, 'update'])->name('update');
        Route::delete('/{schedule}', [StaffScheduleController::class, 'destroy'])->name('destroy');
    });

    // Staff Leaves
    Route::prefix('staff-leaves')->name('staff-leaves.')->group(function () {
        Route::get('/', [StaffLeaveController::class, 'index'])->name('index');
        Route::get('/create', [StaffLeaveController::class, 'create'])->name('create');
        Route::get('/{leave}', [StaffLeaveController::class, 'show'])->name('show');
        Route::get('/{leave}/edit', [StaffLeaveController::class, 'edit'])->name('edit');
        Route::post('/', [StaffLeaveController::class, 'store'])->name('store');
        Route::put('/{leave}', [StaffLeaveController::class, 'update'])->name('update');
        Route::post('/{leave}/approve', [StaffLeaveController::class, 'approve'])->name('approve');
        Route::post('/{leave}/reject', [StaffLeaveController::class, 'reject'])->name('reject');
        Route::delete('/{leave}', [StaffLeaveController::class, 'destroy'])->name('destroy');
    });

    // Staff Attendance
    Route::prefix('staff-attendance')->name('staff-attendance.')->group(function () {
        Route::get('/', [StaffAttendanceController::class, 'index'])->name('index');
        Route::post('/clock-in', [StaffAttendanceController::class, 'clockIn'])->name('clock-in');
        Route::post('/clock-out', [StaffAttendanceController::class, 'clockOut'])->name('clock-out');
        Route::post('/mark-absence', [StaffAttendanceController::class, 'markAbsence'])->name('mark-absence');
        Route::put('/{attendance}', [StaffAttendanceController::class, 'update'])->name('update');
        Route::delete('/{attendance}', [StaffAttendanceController::class, 'destroy'])->name('destroy');
    });

    // Time Slots Management
    Route::resource('time-slots', TimeSlotController::class)->except(['show', 'edit']);
    Route::post('/time-slots/bulk', [TimeSlotController::class, 'bulkCreate'])->name('time-slots.bulk');

    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');

    // Appearance Settings (Application-wide: Language, Theme, Colors)
    Route::get('/settings/appearance', [AppearanceSettingsController::class, 'index'])->name('settings.appearance');
    Route::put('/settings/appearance', [AppearanceSettingsController::class, 'update'])->name('settings.appearance.update');
    Route::post('/settings/appearance/reset', [AppearanceSettingsController::class, 'reset'])->name('settings.appearance.reset');

    // Application Settings (Facility Type, Country, VAT, Features)
    Route::prefix('settings/application')->name('settings.application.')->group(function () {
        Route::get('/', [ApplicationSettingsController::class, 'index'])->name('index');
        Route::put('/', [ApplicationSettingsController::class, 'update'])->name('update');
        Route::post('/switch-facility-type', [ApplicationSettingsController::class, 'switchFacilityType'])->name('switch-facility-type');
        Route::put('/vat-rates', [ApplicationSettingsController::class, 'updateVatRates'])->name('vat-rates.update');
        Route::put('/business-hours', [ApplicationSettingsController::class, 'updateBusinessHours'])->name('business-hours.update');
    });

    // Advanced Settings (Notifications, Booking, Documents, Automation)
    Route::get('/settings/notifications', [AdvancedSettingsController::class, 'notifications'])->name('settings.notifications');
    Route::put('/settings/notifications', [AdvancedSettingsController::class, 'updateNotifications'])->name('settings.notifications.update');

    Route::get('/settings/booking', [AdvancedSettingsController::class, 'booking'])->name('settings.booking');
    Route::put('/settings/booking', [AdvancedSettingsController::class, 'updateBooking'])->name('settings.booking.update');

    Route::get('/settings/documents', [AdvancedSettingsController::class, 'documents'])->name('settings.documents');
    Route::put('/settings/documents', [AdvancedSettingsController::class, 'updateDocuments'])->name('settings.documents.update');

    Route::get('/settings/automation', [AdvancedSettingsController::class, 'automation'])->name('settings.automation');
    Route::put('/settings/automation', [AdvancedSettingsController::class, 'updateAutomation'])->name('settings.automation.update');

    // Pricing Management
    Route::prefix('pricing')->name('pricing.')->group(function () {
        Route::get('/', [PricingController::class, 'index'])->name('index');
        Route::get('/create', [PricingController::class, 'create'])->name('create');
        Route::post('/', [PricingController::class, 'store'])->name('store');
        Route::get('/{pricing}/edit', [PricingController::class, 'edit'])->name('edit');
        Route::put('/{pricing}', [PricingController::class, 'update'])->name('update');
        Route::delete('/{pricing}', [PricingController::class, 'destroy'])->name('destroy');

        // Doctor Overrides
        Route::get('/doctor-overrides', [PricingController::class, 'doctorOverrides'])->name('doctor-overrides');
        Route::post('/doctor-overrides', [PricingController::class, 'storeDoctorOverride'])->name('doctor-overrides.store');

        // Discounts
        Route::get('/discounts', [PricingController::class, 'discounts'])->name('discounts');
        Route::post('/discounts', [PricingController::class, 'storeDiscount'])->name('discounts.store');

        // Packages
        Route::get('/packages', [PricingController::class, 'packages'])->name('packages');
        Route::post('/packages', [PricingController::class, 'storePackage'])->name('packages.store');

        // History
        Route::get('/history', [PricingController::class, 'history'])->name('history');
    });

    // Data Export & Import
    Route::prefix('data-management')->name('data-management.')->group(function () {
        Route::get('/', [DataExportImportController::class, 'index'])->name('index');
        Route::post('/export', [DataExportImportController::class, 'export'])->name('export');
        Route::post('/import', [DataExportImportController::class, 'import'])->name('import');
        Route::get('/available-models', [DataExportImportController::class, 'getAvailableModels'])->name('available-models');
        Route::get('/download-template', [DataExportImportController::class, 'downloadTemplate'])->name('download-template');

        // Full System Backup/Restore
        Route::get('/export-all', [DataExportImportController::class, 'exportAll'])->name('export-all');
        Route::post('/import-all', [DataExportImportController::class, 'importAll'])->name('import-all');
    });

    // Medical Records Management
    Route::resource('medical-records', MedicalRecordController::class);
    Route::get('medical-records/{medicalRecord}/download', [MedicalRecordController::class, 'downloadPdf'])->name('medical-records.download');

    // Invoices & Billing Management
    Route::resource('invoices', InvoiceController::class);
    Route::post('invoices/{invoice}/payments', [InvoiceController::class, 'recordPayment'])->name('invoices.record-payment');
    Route::get('invoices/{invoice}/download', [InvoiceController::class, 'downloadPdf'])->name('invoices.download');
    Route::post('invoices/{invoice}/send-insurance', [InvoiceController::class, 'sendToInsurance'])->name('invoices.send-insurance');

    // Recurring Invoices Management
    Route::resource('recurring-invoices', RecurringInvoiceController::class);
    Route::post('recurring-invoices/{recurringInvoice}/pause', [RecurringInvoiceController::class, 'pause'])->name('recurring-invoices.pause');
    Route::post('recurring-invoices/{recurringInvoice}/resume', [RecurringInvoiceController::class, 'resume'])->name('recurring-invoices.resume');
    Route::post('recurring-invoices/{recurringInvoice}/cancel', [RecurringInvoiceController::class, 'cancel'])->name('recurring-invoices.cancel');
    Route::post('recurring-invoices/{recurringInvoice}/generate', [RecurringInvoiceController::class, 'generateNow'])->name('recurring-invoices.generate');

    // Prescriptions Management
    Route::resource('prescriptions', PrescriptionController::class)->except(['index', 'show']);
    Route::get('prescriptions/{prescription}/download', [PrescriptionController::class, 'downloadPdf'])->name('prescriptions.download');
    Route::post('prescriptions/{prescription}/dispensed', [PrescriptionController::class, 'markAsDispensed'])->name('prescriptions.dispensed');
    Route::post('prescriptions/{prescription}/renew', [PrescriptionController::class, 'renew'])->name('prescriptions.renew');

    // Medical Certificates Management
    Route::resource('medical-certificates', MedicalCertificateController::class);
    Route::get('medical-certificates/{medicalCertificate}/download', [MedicalCertificateController::class, 'downloadPdf'])->name('medical-certificates.download');
    Route::post('medical-certificates/{medicalCertificate}/send-employer', [MedicalCertificateController::class, 'sendToEmployer'])->name('medical-certificates.send-employer');
    Route::post('medical-certificates/{medicalCertificate}/send-insurance', [MedicalCertificateController::class, 'sendToInsurance'])->name('medical-certificates.send-insurance');

    // Patient History & Timeline
    Route::get('patients/{patient}/history', [PatientHistoryController::class, 'show'])->name('patients.history');
    Route::get('patients/{patient}/history/export-pdf', [PatientHistoryController::class, 'exportPdf'])->name('patients.history.export-pdf');
    Route::get('patients/{patient}/history/export-excel', [PatientHistoryController::class, 'exportExcel'])->name('patients.history.export-excel');

    // Prescription Templates
    Route::resource('prescription-templates', PrescriptionTemplateController::class);
    Route::get('doctors/{doctor}/templates', [PrescriptionTemplateController::class, 'getForDoctor'])->name('doctors.templates');
    Route::post('prescription-templates/{prescriptionTemplate}/use', [PrescriptionTemplateController::class, 'use'])->name('prescription-templates.use');

    // GDPR & Security - Access Logs
    Route::prefix('access-logs')->name('access-logs.')->group(function () {
        Route::get('/', [AccessLogsController::class, 'index'])->name('index');
        Route::get('/export', [AccessLogsController::class, 'export'])->name('export');
        Route::post('/bulk-delete', [AccessLogsController::class, 'bulkDelete'])->name('bulk-delete');
        Route::get('/{accessLog}', [AccessLogsController::class, 'show'])->name('show');
        Route::delete('/{accessLog}', [AccessLogsController::class, 'destroy'])->name('destroy');
    });

    // GDPR & Security - Patient Consents
    Route::resource('patient-consents', PatientConsentsController::class);
    Route::post('patient-consents/{patientConsent}/grant', [PatientConsentsController::class, 'grant'])->name('patient-consents.grant');
    Route::post('patient-consents/{patientConsent}/deny', [PatientConsentsController::class, 'deny'])->name('patient-consents.deny');
    Route::post('patient-consents/{patientConsent}/withdraw', [PatientConsentsController::class, 'withdraw'])->name('patient-consents.withdraw');
    Route::get('/patient-consents-export', [PatientConsentsController::class, 'export'])->name('patient-consents.export');

    // GDPR & Security - Data Retention Policies
    Route::resource('data-retention', DataRetentionController::class);
    Route::post('data-retention/{dataRetention}/toggle', [DataRetentionController::class, 'toggle'])->name('data-retention.toggle');
    Route::post('data-retention/{dataRetention}/execute', [DataRetentionController::class, 'execute'])->name('data-retention.execute');

    // Waiting Room Management
    Route::prefix('waiting-room')->name('waiting-room.')->group(function () {
        Route::get('/', [WaitingRoomController::class, 'index'])->name('index');
        Route::post('/appointments/{appointment}/check-in', [WaitingRoomController::class, 'checkIn'])->name('check-in');
        Route::post('/appointments/{appointment}/call', [WaitingRoomController::class, 'callPatient'])->name('call');
        Route::post('/appointments/{appointment}/complete', [WaitingRoomController::class, 'completeConsultation'])->name('complete');
        Route::post('/appointments/{appointment}/no-show', [WaitingRoomController::class, 'noShow'])->name('no-show');
        Route::post('/update-queue', [WaitingRoomController::class, 'updateQueue'])->name('update-queue');
        Route::patch('/{waitingRoom}/priority', [WaitingRoomController::class, 'updatePriority'])->name('update-priority');
        Route::post('/call-next', [WaitingRoomController::class, 'callNextPatient'])->name('call-next');
        Route::get('/stats', [WaitingRoomController::class, 'stats'])->name('stats');
    });

    // Medical Inventory Management
    Route::resource('inventory', MedicalInventoryController::class);
    Route::post('inventory/{inventory}/adjust', [MedicalInventoryController::class, 'adjust'])->name('inventory.adjust');
    Route::get('inventory-alerts', [MedicalInventoryController::class, 'alerts'])->name('inventory.alerts');
    Route::get('inventory-reports', [MedicalInventoryController::class, 'reports'])->name('inventory.reports');

    // Suppliers Management
    Route::resource('suppliers', SupplierController::class);
    Route::post('suppliers/{supplier}/toggle', [SupplierController::class, 'toggle'])->name('suppliers.toggle');

    // External Partners Management (Laboratories, Imaging Centers)
    Route::prefix('partners')->name('partners.')->group(function () {
        Route::get('/', [ExternalPartnerManagementController::class, 'index'])->name('index');
        Route::get('/create', [ExternalPartnerManagementController::class, 'create'])->name('create');
        Route::post('/', [ExternalPartnerManagementController::class, 'store'])->name('store');
        Route::get('/{partner}', [ExternalPartnerManagementController::class, 'show'])->name('show');
        Route::get('/{partner}/edit', [ExternalPartnerManagementController::class, 'edit'])->name('edit');
        Route::put('/{partner}', [ExternalPartnerManagementController::class, 'update'])->name('update');
        Route::delete('/{partner}', [ExternalPartnerManagementController::class, 'destroy'])->name('destroy');
        Route::post('/{partner}/reset-password', [ExternalPartnerManagementController::class, 'resetPassword'])->name('reset-password');
        Route::post('/{partner}/toggle-status', [ExternalPartnerManagementController::class, 'toggleStatus'])->name('toggle-status');
    });

    // Payments Management
    Route::resource('payments', PaymentController::class)->except(['edit', 'update']);
    Route::post('payments/process-online', [PaymentController::class, 'processOnlinePayment'])->name('payments.process-online');
    Route::post('payments/{payment}/generate-receipt', [PaymentController::class, 'generateReceipt'])->name('payments.generate-receipt');

    // Notification Preferences
    Route::get('notification-preferences', [NotificationPreferenceController::class, 'index'])->name('notification-preferences.index');
    Route::put('notification-preferences', [NotificationPreferenceController::class, 'update'])->name('notification-preferences.update');

    // GDPR Management
    Route::prefix('gdpr')->name('gdpr.')->group(function () {
        Route::get('/', [GdprController::class, 'index'])->name('index');
        Route::post('/patients/{patient}/export', [GdprController::class, 'exportData'])->name('export-data');
        Route::delete('/patients/{patient}/delete-account', [GdprController::class, 'deleteAccount'])->name('delete-account');
        Route::get('/processing-registry', [GdprController::class, 'processingRegistry'])->name('processing-registry');
        Route::get('/privacy-policy', [GdprController::class, 'privacyPolicy'])->name('privacy-policy');
    });

    // Accounting Exports
    Route::prefix('accounting')->name('accounting.')->group(function () {
        Route::post('export-invoices', [AccountingExportController::class, 'exportInvoices'])->name('export-invoices');
        Route::post('export-payments', [AccountingExportController::class, 'exportPayments'])->name('export-payments');
        Route::post('journal-entries', [AccountingExportController::class, 'journalEntries'])->name('journal-entries');
        Route::get('reconciliation', [AccountingExportController::class, 'reconciliation'])->name('reconciliation');
    });

    // Medical Intake Forms Management (Admin/Secretary)
    Route::prefix('intake-forms')->name('intake-forms.')->group(function () {
        Route::get('/', [IntakeFormManagementController::class, 'index'])->name('index');
        Route::get('/create', [IntakeFormManagementController::class, 'create'])->name('create');
        Route::post('/', [IntakeFormManagementController::class, 'store'])->name('store');
        Route::get('/{form}', [IntakeFormManagementController::class, 'show'])->name('show');
        Route::get('/{form}/qr-code', [IntakeFormManagementController::class, 'showQrCode'])->name('qr-code');
        Route::post('/{form}/approve', [IntakeFormManagementController::class, 'approve'])->name('approve');
        Route::post('/{form}/reject', [IntakeFormManagementController::class, 'reject'])->name('reject');
        Route::post('/{form}/reviewed', [IntakeFormManagementController::class, 'markAsReviewed'])->name('reviewed');
        Route::delete('/{form}', [IntakeFormManagementController::class, 'destroy'])->name('destroy');
    });

    // Hospitalizations Management (Clinic Only)
    Route::prefix('hospitalizations')->name('hospitalizations.')->group(function () {
        Route::get('/', [HospitalizationController::class, 'index'])->name('index');
        Route::get('/create', [HospitalizationController::class, 'create'])->name('create');
        Route::post('/', [HospitalizationController::class, 'store'])->name('store');
        Route::get('/{hospitalization}', [HospitalizationController::class, 'show'])->name('show');
        Route::get('/{hospitalization}/edit', [HospitalizationController::class, 'edit'])->name('edit');
        Route::put('/{hospitalization}', [HospitalizationController::class, 'update'])->name('update');
        Route::delete('/{hospitalization}', [HospitalizationController::class, 'destroy'])->name('destroy');
        Route::post('/{hospitalization}/discharge', [HospitalizationController::class, 'discharge'])->name('discharge');

        // Rooms Dashboard
        Route::get('/rooms/dashboard', [HospitalizationController::class, 'roomsDashboard'])->name('rooms.dashboard');
        Route::patch('/rooms/{room}/status', [HospitalizationController::class, 'updateRoomStatus'])->name('rooms.update-status');
    });

    // Operating Rooms Management (Clinic Only)
    Route::prefix('operating-rooms')->name('operating-rooms.')->group(function () {
        Route::get('/', [OperatingRoomController::class, 'index'])->name('index');
        Route::post('/', [OperatingRoomController::class, 'store'])->name('store');
        Route::put('/{operatingRoom}', [OperatingRoomController::class, 'update'])->name('update');

        // Surgery Schedule
        Route::get('/schedule', [OperatingRoomController::class, 'schedule'])->name('schedule');
        Route::post('/schedule', [OperatingRoomController::class, 'storeSchedule'])->name('schedule.store');
        Route::put('/schedule/{schedule}', [OperatingRoomController::class, 'updateSchedule'])->name('schedule.update');
        Route::post('/schedule/{schedule}/start', [OperatingRoomController::class, 'startSurgery'])->name('schedule.start');
        Route::post('/schedule/{schedule}/complete', [OperatingRoomController::class, 'completeSurgery'])->name('schedule.complete');
        Route::post('/schedule/{schedule}/cancel', [OperatingRoomController::class, 'cancelSchedule'])->name('schedule.cancel');
    });

    // Delivery Rooms Management (Clinic Only)
    Route::prefix('delivery-rooms')->name('delivery-rooms.')->group(function () {
        Route::get('/', [DeliveryRoomController::class, 'index'])->name('index');
        Route::post('/', [DeliveryRoomController::class, 'store'])->name('store');
        Route::put('/{deliveryRoom}', [DeliveryRoomController::class, 'update'])->name('update');

        // Deliveries
        Route::get('/deliveries', [DeliveryRoomController::class, 'deliveries'])->name('deliveries');
        Route::post('/deliveries', [DeliveryRoomController::class, 'storeDelivery'])->name('deliveries.store');
        Route::get('/deliveries/{delivery}', [DeliveryRoomController::class, 'showDelivery'])->name('deliveries.show');
        Route::put('/deliveries/{delivery}', [DeliveryRoomController::class, 'updateDelivery'])->name('deliveries.update');
        Route::post('/deliveries/{delivery}/complete', [DeliveryRoomController::class, 'completeDelivery'])->name('deliveries.complete');
    });

    // Emergency Rooms Management (Clinic Only)
    Route::prefix('emergency')->name('emergency.')->group(function () {
        Route::get('/', [EmergencyController::class, 'index'])->name('index');
        Route::post('/', [EmergencyController::class, 'store'])->name('store');
        Route::put('/{emergencyRoom}', [EmergencyController::class, 'update'])->name('update');

        // Triage Board
        Route::get('/triage', [EmergencyController::class, 'triageBoard'])->name('triage');
        Route::post('/admissions', [EmergencyController::class, 'storeAdmission'])->name('admissions.store');
        Route::get('/admissions/{admission}', [EmergencyController::class, 'showAdmission'])->name('admissions.show');
        Route::patch('/admissions/{admission}/triage', [EmergencyController::class, 'updateTriage'])->name('admissions.update-triage');
        Route::post('/admissions/{admission}/assign', [EmergencyController::class, 'assignTreatment'])->name('admissions.assign');
        Route::post('/admissions/{admission}/complete', [EmergencyController::class, 'completeAdmission'])->name('admissions.complete');
    });

    // Patient Registration QR Code (Permanent, for clinic reception)
    Route::get('/patient-registration-qr', [PatientRegistrationQRController::class, 'show'])->name('patient-registration-qr');

    // Medical AI Assistant (AI-powered medical insights)
    Route::prefix('medical-ai')->name('medical-ai.')->group(function () {
        Route::get('/', [MedicalAIController::class, 'index'])->name('index');
        Route::post('/analyze-patient', [MedicalAIController::class, 'analyzePatient'])->name('analyze-patient');
        Route::post('/generate-report', [MedicalAIController::class, 'generateReport'])->name('generate-report');
        Route::post('/detect-interactions', [MedicalAIController::class, 'detectInteractions'])->name('detect-interactions');
        Route::post('/suggest-diagnostic', [MedicalAIController::class, 'suggestDiagnostic'])->name('suggest-diagnostic');
        Route::post('/generate-handover', [MedicalAIController::class, 'generateHandover'])->name('generate-handover');
        Route::post('/analyze-trends', [MedicalAIController::class, 'analyzeTrends'])->name('analyze-trends');
        Route::get('/statistics', [MedicalAIController::class, 'statistics'])->name('statistics');

        // Medical Image Analysis (X-ray, ultrasound, CT, MRI, etc.) - 100% Local
        Route::get('/image-analysis', [MedicalImageAnalysisController::class, 'index'])->name('image-analysis');
        Route::post('/analyze-image', [MedicalImageAnalysisController::class, 'analyze'])->name('analyze-image');
        Route::post('/reanalyze-image', [MedicalImageAnalysisController::class, 'reanalyze'])->name('reanalyze-image');
        Route::post('/compare-images', [MedicalImageAnalysisController::class, 'compare'])->name('compare-images');
        Route::get('/image-history/{patient}', [MedicalImageAnalysisController::class, 'history'])->name('image-history');

        // Analysis History CRUD
        Route::get('/analyses', [MedicalImageAnalysisController::class, 'list'])->name('analyses.list');
        Route::get('/analyses/{analysis}', [MedicalImageAnalysisController::class, 'show'])->name('analyses.show');
        Route::delete('/analyses/{analysis}', [MedicalImageAnalysisController::class, 'destroy'])->name('analyses.destroy');
    });

    // API Keys Management (Secure API access control)
    Route::prefix('api-keys')->name('api-keys.')->group(function () {
        Route::get('/', [ApiKeyManagementController::class, 'index'])->name('index');
        Route::post('/', [ApiKeyManagementController::class, 'store'])->name('store');
        Route::delete('/{id}', [ApiKeyManagementController::class, 'destroy'])->name('destroy');
        Route::post('/revoke-all', [ApiKeyManagementController::class, 'revokeAll'])->name('revoke-all');
        Route::get('/statistics', [ApiKeyManagementController::class, 'statistics'])->name('statistics');
        Route::post('/cleanup-expired', [ApiKeyManagementController::class, 'cleanupExpired'])->name('cleanup-expired');
    });
});

// Public Waiting Room Display (no auth required)
Route::get('/waiting-room/display', [WaitingRoomController::class, 'display'])->name('waiting-room.display');
