<?php

use App\Models\Appointment;
use App\Models\Patient;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

beforeEach(function () {
    Notification::fake();
    $this->service = app(NotificationService::class);
    $this->patient = Patient::factory()->create();
});

describe('Appointment Notifications', function () {
    it('sends appointment confirmation notification', function () {
        $appointment = Appointment::factory()->create(['patient_id' => $this->patient->id]);

        $this->service->sendAppointmentConfirmation($appointment);

        Notification::assertSentTo($this->patient->user, \App\Notifications\AppointmentConfirmed::class);
    });

    it('sends appointment reminder notification', function () {
        $appointment = Appointment::factory()->create([
            'patient_id' => $this->patient->id,
            'appointment_date' => now()->addDay(),
        ]);

        $this->service->sendAppointmentReminder($appointment);

        Notification::assertSentTo($this->patient->user, \App\Notifications\AppointmentReminder::class);
    });

    it('sends appointment cancellation notification', function () {
        $appointment = Appointment::factory()->create(['patient_id' => $this->patient->id]);

        $this->service->sendAppointmentCancellation($appointment);

        Notification::assertSentTo($this->patient->user, \App\Notifications\AppointmentCancelled::class);
    });
});

describe('Batch Notifications', function () {
    it('sends reminders to multiple patients', function () {
        $appointments = Appointment::factory(3)->create([
            'appointment_date' => now()->addDay(),
        ]);

        $count = $this->service->sendBatchReminders($appointments);

        expect($count)->toBe(3);
    });
});
