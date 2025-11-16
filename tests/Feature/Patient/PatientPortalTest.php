<?php

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\FamilyMember;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\PatientDocument;
use App\Models\User;
use App\Models\VideoConference;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Create a patient user with patient record
    $this->user = User::factory()->create([
        'email' => 'patient@test.com',
    ]);

    $this->user->roles()->syncWithoutDetaching([
        \App\Models\Role::firstOrCreate([
            'name' => 'patient',
        ], [
            'display_name' => 'Patient',
            'description' => 'Patient role',
        ])->id,
    ]);

    $this->patient = Patient::factory()->create([
        'user_id' => $this->user->id,
        'first_name' => 'John',
        'last_name' => 'Doe',
        'email' => 'patient@test.com',
        'phone' => '0612345678',
    ]);
});

describe('Patient Dashboard', function () {
    it('allows authenticated patients to access their profile', function () {
        $response = actingAs($this->user)->get(route('patient.profile'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page->component('Patient/Profile'));
    });

    it('redirects unauthenticated users to login', function () {
        $response = $this->get(route('patient.profile'));

        $response->assertRedirect(route('login'));
    });

    it('displays patient health information', function () {
        $this->patient->update([
            'blood_type' => 'A+',
            'allergies' => 'Penicillin',
            'chronic_diseases' => 'Diabetes',
        ]);

        $response = actingAs($this->user)->get(route('patient.profile'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->has('patient')
            ->where('patient.blood_type', 'A+')
            ->where('patient.allergies', 'Penicillin')
            ->where('patient.chronic_diseases', 'Diabetes')
        );
    });
});

describe('Patient Documents', function () {
    beforeEach(function () {
        Storage::fake('public');
    });

    it('allows patients to upload documents', function () {
        $file = UploadedFile::fake()->create('test-document.pdf', 1024);

        $response = actingAs($this->user)->post(route('patient.documents.upload'), [
            'file' => $file,
            'document_type' => 'prescription',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Document uploadé avec succès');

        $this->assertDatabaseHas('patient_documents', [
            'patient_id' => $this->patient->id,
            'file_type' => 'prescription',
            'is_shared_with_patient' => true,
        ]);

        Storage::disk('public')->assertExists('patient-documents/'.$this->patient->id.'/'.$file->hashName());
    });

    it('validates file type when uploading documents', function () {
        $file = UploadedFile::fake()->create('test.exe', 1024);

        $response = actingAs($this->user)->post(route('patient.documents.upload'), [
            'file' => $file,
            'document_type' => 'prescription',
        ]);

        $response->assertSessionHasErrors('file');
    });

    it('validates file size (max 10MB)', function () {
        $file = UploadedFile::fake()->create('large-file.pdf', 15000); // 15MB

        $response = actingAs($this->user)->post(route('patient.documents.upload'), [
            'file' => $file,
            'document_type' => 'prescription',
        ]);

        $response->assertSessionHasErrors('file');
    });

    it('allows patients to download their documents', function () {
        $document = PatientDocument::factory()->create([
            'patient_id' => $this->patient->id,
            'file_path' => 'test-documents/test.pdf',
            'file_name' => 'test.pdf',
        ]);

        Storage::disk('public')->put('test-documents/test.pdf', 'test content');

        $response = actingAs($this->user)->get(route('patient.documents.download', $document->id));

        $response->assertSuccessful();
        $response->assertDownload('test.pdf');
    });

    it('prevents patients from downloading other patients documents', function () {
        $otherPatient = Patient::factory()->create();
        $document = PatientDocument::factory()->create([
            'patient_id' => $otherPatient->id,
        ]);

        $response = actingAs($this->user)->get(route('patient.documents.download', $document->id));

        $response->assertNotFound();
    });

    it('allows patients to delete their documents', function () {
        $document = PatientDocument::factory()->create([
            'patient_id' => $this->patient->id,
            'file_path' => 'test-documents/test.pdf',
        ]);

        Storage::disk('public')->put('test-documents/test.pdf', 'test content');

        $response = actingAs($this->user)->delete(route('patient.documents.delete', $document->id));

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Document supprimé avec succès');

        $this->assertDatabaseMissing('patient_documents', [
            'id' => $document->id,
        ]);

        Storage::disk('public')->assertMissing('test-documents/test.pdf');
    });
});

describe('Patient Appointments', function () {
    it('displays patient appointments history', function () {
        $doctor = Doctor::factory()->create();
        $appointment = Appointment::factory()->create([
            'patient_id' => $this->patient->id,
            'doctor_id' => $doctor->id,
            'status' => 'confirmed',
        ]);

        $response = actingAs($this->user)->get(route('patient.profile'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->has('appointments')
            ->where('appointments.0.status', 'confirmed')
        );
    });

    it('allows patients to cancel their appointments', function () {
        $doctor = Doctor::factory()->create();
        $appointment = Appointment::factory()->create([
            'patient_id' => $this->patient->id,
            'doctor_id' => $doctor->id,
            'status' => 'confirmed',
        ]);

        $response = actingAs($this->user)->post(route('patient.appointments.cancel', $appointment->id));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'cancelled',
        ]);
    });

    it('prevents cancelling already cancelled appointments', function () {
        $doctor = Doctor::factory()->create();
        $appointment = Appointment::factory()->create([
            'patient_id' => $this->patient->id,
            'doctor_id' => $doctor->id,
            'status' => 'cancelled',
        ]);

        $response = actingAs($this->user)->post(route('patient.appointments.cancel', $appointment->id));

        $response->assertNotFound();
    });
});

describe('Patient Video Conferences', function () {
    it('allows patients to view their video conferences', function () {
        $response = actingAs($this->user)->get(route('patient.video-conferences.index'));

        $response->assertSuccessful();
    });

    it('allows patients to view upcoming video conferences', function () {
        $response = actingAs($this->user)->get(route('patient.video-conferences.upcoming'));

        $response->assertSuccessful();
    });

    it('allows patients to join their scheduled video conferences', function () {
        $doctor = Doctor::factory()->create();
        $videoConference = VideoConference::factory()->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $this->patient->id,
            'status' => 'scheduled',
        ]);

        $response = actingAs($this->user)->get(route('patient.video-conferences.join', $videoConference->id));

        $response->assertSuccessful();
    });
});

describe('Patient Invoices', function () {
    it('allows patients to view their invoices', function () {
        $invoice = Invoice::factory()->create([
            'patient_id' => $this->patient->id,
            'total_amount' => 100.00,
            'status' => 'paid',
        ]);

        $response = actingAs($this->user)->get(route('patient.invoices'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->component('patient/Invoices')
            ->has('invoices')
        );
    });

    it('prevents patients from viewing other patients invoices', function () {
        $otherPatient = Patient::factory()->create();
        Invoice::factory()->create([
            'patient_id' => $otherPatient->id,
        ]);

        $response = actingAs($this->user)->get(route('patient.invoices'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->has('invoices', 0) // Should see 0 invoices
        );
    });
});

describe('Patient Family Members', function () {
    it('allows patients to add family members', function () {
        $response = actingAs($this->user)->post(route('patient.family.add'), [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'relationship' => 'spouse',
            'date_of_birth' => '1990-01-01',
            'phone' => '0612345679',
            'gender' => 'female',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Membre de la famille ajouté avec succès');

        $this->assertDatabaseHas('family_members', [
            'patient_id' => $this->patient->id,
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'relationship' => 'spouse',
        ]);
    });

    it('validates required fields when adding family members', function () {
        $response = actingAs($this->user)->post(route('patient.family.add'), [
            'first_name' => '',
            'last_name' => '',
        ]);

        $response->assertSessionHasErrors(['first_name', 'last_name', 'relationship', 'date_of_birth']);
    });

    it('allows patients to remove family members', function () {
        $familyMember = FamilyMember::factory()->create([
            'patient_id' => $this->patient->id,
        ]);

        $response = actingAs($this->user)->delete(route('patient.family.remove', $familyMember->id));

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Membre de la famille supprimé avec succès');

        $this->assertDatabaseMissing('family_members', [
            'id' => $familyMember->id,
        ]);
    });

    it('prevents patients from removing other patients family members', function () {
        $otherPatient = Patient::factory()->create();
        $familyMember = FamilyMember::factory()->create([
            'patient_id' => $otherPatient->id,
        ]);

        $response = actingAs($this->user)->delete(route('patient.family.remove', $familyMember->id));

        $response->assertNotFound();
    });
});

describe('Patient Profile Updates', function () {
    it('allows patients to update their profile', function () {
        $response = actingAs($this->user)->patch(route('patient.profile.update'), [
            'first_name' => 'John Updated',
            'last_name' => 'Doe Updated',
            'email' => 'patient.updated@test.com',
            'phone' => '0698765432',
            'date_of_birth' => '1985-05-15',
            'gender' => 'male',
            'address' => '123 Test Street',
            'blood_type' => 'B+',
            'allergies' => 'None',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Profil mis à jour avec succès');

        $this->assertDatabaseHas('patients', [
            'id' => $this->patient->id,
            'first_name' => 'John Updated',
            'last_name' => 'Doe Updated',
            'phone' => '0698765432',
        ]);
    });

    it('allows patients to update their password', function () {
        $response = actingAs($this->user)->put(route('patient.password.update'), [
            'current_password' => 'password',
            'new_password' => 'newpassword123',
            'new_password_confirmation' => 'newpassword123',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Mot de passe mis à jour avec succès');
    });

    it('validates current password when updating password', function () {
        $response = actingAs($this->user)->put(route('patient.password.update'), [
            'current_password' => 'wrongpassword',
            'new_password' => 'newpassword123',
            'new_password_confirmation' => 'newpassword123',
        ]);

        $response->assertSessionHasErrors('current_password');
    });
});
