<?php

use App\Models\MedicalIntakeForm;
use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('can create intake form with valid token', function () {
    $form = MedicalIntakeForm::create([
        'first_name' => 'Test',
        'last_name' => 'Patient',
        'phone' => '+41 79 123 45 67',
        'date_of_birth' => '1990-01-01',
    ]);

    expect($form->access_token)->toHaveLength(64);
    expect($form->isTokenValid())->toBeTrue();
    expect($form->status->value)->toBe('pending');
});

test('can access intake form with valid token', function () {
    $form = MedicalIntakeForm::create([
        'first_name' => 'Test',
        'last_name' => 'Patient',
        'phone' => '+41 79 123 45 67',
        'date_of_birth' => '1990-01-01',
    ]);

    $response = $this->get("/intake-form/{$form->access_token}");

    $response->assertStatus(200);
});

test('can submit intake form with valid data', function () {
    $form = MedicalIntakeForm::create([
        'first_name' => 'Initial',
        'last_name' => 'Name',
        'phone' => '123',
        'date_of_birth' => '2000-01-01',
    ]);

    $data = [
        'first_name' => 'Jean',
        'last_name' => 'Dupont',
        'date_of_birth' => '1985-05-15',
        'gender' => 'male',
        'phone' => '+41 79 123 45 67',
        'email' => 'jean@example.com',
        'gdpr_consent' => true,
    ];

    $response = $this->post("/intake-form/{$form->access_token}", $data);

    $response->assertRedirect();

    $form->refresh();
    expect($form->is_completed)->toBeTrue();
    expect($form->first_name)->toBe('Jean');
});

test('cannot submit intake form without gdpr consent', function () {
    $form = MedicalIntakeForm::create([
        'first_name' => 'Test',
        'last_name' => 'Patient',
        'phone' => '123',
        'date_of_birth' => '2000-01-01',
    ]);

    $data = [
        'first_name' => 'Jean',
        'last_name' => 'Dupont',
        'date_of_birth' => '1985-05-15',
        'phone' => '+41 79 123 45 67',
        'gdpr_consent' => false, // Invalid
    ];

    $response = $this->post("/intake-form/{$form->access_token}", $data);

    $response->assertSessionHasErrors('gdpr_consent');
});

test('admin can approve form and create patient', function () {
    $admin = User::factory()->create();
    $adminRole = Role::where('name', 'admin')->first();
    $admin->roles()->attach($adminRole->id);

    $form = MedicalIntakeForm::create([
        'first_name' => 'Jean',
        'last_name' => 'Dupont',
        'email' => 'jean@example.com',
        'phone' => '+41 79 123 45 67',
        'date_of_birth' => '1985-05-15',
        'is_completed' => true,
    ]);

    $patient = $form->approve($admin, true);

    expect($patient)->toBeInstanceOf(Patient::class);
    expect($patient->first_name)->toBe('Jean');
    expect($patient->user_id)->not->toBeNull();
    expect($form->fresh()->status->value)->toBe('approved');
});

test('admin can reject form', function () {
    $admin = User::factory()->create();
    $adminRole = Role::where('name', 'admin')->first();
    $admin->roles()->attach($adminRole->id);

    $form = MedicalIntakeForm::create([
        'first_name' => 'Test',
        'last_name' => 'Patient',
        'phone' => '123',
        'date_of_birth' => '2000-01-01',
        'is_completed' => true,
    ]);

    $form->reject($admin, 'Informations incomplètes');

    expect($form->fresh()->status->value)->toBe('rejected');
    expect($form->fresh()->reviewer_notes)->toBe('Informations incomplètes');
});

test('token expires after configured time', function () {
    $form = MedicalIntakeForm::create([
        'first_name' => 'Test',
        'last_name' => 'Patient',
        'phone' => '123',
        'date_of_birth' => '2000-01-01',
        'token_expires_at' => now()->subDay(), // Expired
    ]);

    expect($form->isTokenValid())->toBeFalse();
});
