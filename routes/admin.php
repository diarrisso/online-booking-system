<?php

use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Admin\PatientDocumentController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\TimeSlotController;
use App\Http\Controllers\Admin\MedicalRecordController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\PrescriptionController;
use App\Http\Controllers\Admin\MedicalCertificateController;
use App\Http\Controllers\Admin\PatientHistoryController;
use App\Http\Controllers\Admin\PrescriptionTemplateController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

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

    Route::prefix('documents')->name('documents.')->group(function () {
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

    // Medical Records Management
    Route::resource('medical-records', MedicalRecordController::class);

    // Invoices & Billing Management
    Route::resource('invoices', InvoiceController::class);
    Route::post('invoices/{invoice}/payments', [InvoiceController::class, 'recordPayment'])->name('invoices.record-payment');
    Route::get('invoices/{invoice}/download', [InvoiceController::class, 'downloadPdf'])->name('invoices.download');
    Route::post('invoices/{invoice}/send-insurance', [InvoiceController::class, 'sendToInsurance'])->name('invoices.send-insurance');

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
});

// Public certificate verification route (no auth needed)
Route::post('/api/certificates/verify', [MedicalCertificateController::class, 'verify'])->name('certificates.verify');
