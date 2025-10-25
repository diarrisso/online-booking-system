<?php

use App\Http\Controllers\Admin\AccessLogsController;
use App\Http\Controllers\Admin\AccountingExportController;
use App\Http\Controllers\Admin\AppearanceSettingsController;
use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DataRetentionController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\GdprController;
use App\Http\Controllers\Admin\IntakeFormManagementController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\MedicalCertificateController;
use App\Http\Controllers\Admin\MedicalInventoryController;
use App\Http\Controllers\Admin\MedicalRecordController;
use App\Http\Controllers\Admin\NotificationPreferenceController;
use App\Http\Controllers\Admin\PatientConsentsController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Admin\PatientDocumentController;
use App\Http\Controllers\Admin\PatientHistoryController;
use App\Http\Controllers\Admin\PatientRegistrationQRController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\PrescriptionController;
use App\Http\Controllers\Admin\PrescriptionTemplateController;
use App\Http\Controllers\Admin\RecurringInvoiceController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\TimeSlotController;
use App\Http\Controllers\Admin\WaitingRoomController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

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

    // Time Slots Management
    Route::resource('time-slots', TimeSlotController::class)->except(['create', 'show', 'edit']);
    Route::post('/time-slots/bulk', [TimeSlotController::class, 'bulkCreate'])->name('time-slots.bulk');

    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');

    // Appearance Settings (Application-wide: Language, Theme, Colors)
    Route::get('/settings/appearance', [AppearanceSettingsController::class, 'index'])->name('settings.appearance');
    Route::put('/settings/appearance', [AppearanceSettingsController::class, 'update'])->name('settings.appearance.update');
    Route::post('/settings/appearance/reset', [AppearanceSettingsController::class, 'reset'])->name('settings.appearance.reset');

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
    Route::resource('prescriptions', PrescriptionController::class);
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

    // Patient Registration QR Code (Permanent, for clinic reception)
    Route::get('/patient-registration-qr', [PatientRegistrationQRController::class, 'show'])->name('patient-registration-qr');
});

// Public Waiting Room Display (no auth required)
Route::get('/waiting-room/display', [WaitingRoomController::class, 'display'])->name('waiting-room.display');
