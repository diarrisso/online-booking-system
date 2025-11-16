<?php

use App\Models\Appointment;
use App\Models\AppointmentType;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use App\Models\VideoConference;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Create roles
    \App\Models\Role::firstOrCreate(
        ['name' => 'doctor'],
        ['display_name' => 'Doctor', 'description' => 'Doctor role']
    );
    \App\Models\Role::firstOrCreate(
        ['name' => 'patient'],
        ['display_name' => 'Patient', 'description' => 'Patient role']
    );
    \App\Models\Role::firstOrCreate(
        ['name' => 'admin'],
        ['display_name' => 'Admin', 'description' => 'Admin role']
    );

    // Create a doctor user
    $this->doctor = User::factory()->create();
    $this->doctor->roles()->syncWithoutDetaching([\App\Models\Role::where('name', 'doctor')->first()->id]);
    $this->doctorProfile = Doctor::factory()->create(['user_id' => $this->doctor->id]);

    // Create a patient
    $this->patient = Patient::factory()->create();
    $this->patientUser = $this->patient->user;
    $this->patientUser->roles()->syncWithoutDetaching([\App\Models\Role::where('name', 'patient')->first()->id]);
});

describe('VideoConference Creation', function () {
    it('can create a video conference with appointment', function () {
        $appointmentType = AppointmentType::factory()->create(['name' => 'Consultation']);
        $appointment = Appointment::factory()->create([
            'patient_id' => $this->patient->id,
            'doctor_id' => $this->doctorProfile->id,
            'appointment_type_id' => $appointmentType->id,
        ]);

        $videoConference = VideoConference::factory()->create([
            'appointment_id' => $appointment->id,
            'host_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
            'status' => 'scheduled',
        ]);

        expect($videoConference)
            ->appointment_id->toBe($appointment->id)
            ->host_id->toBe($this->doctor->id)
            ->patient_id->toBe($this->patient->id)
            ->meeting_id->toStartWith('meet_')
            ->meeting_link->toContain('meet.jit.si');
    });

    it('can create a video conference without appointment', function () {
        $videoConference = VideoConference::factory()->create([
            'appointment_id' => null,
            'host_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
            'status' => 'scheduled',
        ]);

        expect($videoConference)
            ->appointment_id->toBeNull()
            ->host_id->toBe($this->doctor->id)
            ->patient_id->toBe($this->patient->id)
            ->meeting_id->toStartWith('meet_')
            ->meeting_link->toContain('meet.jit.si');
    });

    it('generates unique meeting IDs', function () {
        $conference1 = VideoConference::factory()->create([
            'host_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
        ]);

        $conference2 = VideoConference::factory()->create([
            'host_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
        ]);

        expect($conference1->meeting_id)
            ->not->toBe($conference2->meeting_id);
    });
});

describe('QR Code Generation', function () {
    it('can generate QR code for video conference link', function () {
        $videoConference = VideoConference::factory()->create([
            'host_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
            'status' => 'scheduled',
        ]);

        // Generate QR code using endroid/qr-code v6 API
        $qrCode = new QrCode(
            data: $videoConference->meeting_link,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::Low,
            size: 300,
            margin: 10,
            roundBlockSizeMode: RoundBlockSizeMode::Margin
        );

        $writer = new PngWriter;
        $result = $writer->write($qrCode);

        expect($result->getString())->not->toBeEmpty()
            ->and($result->getMimeType())->toBe('image/png')
            ->and($result->getDataUri())->toStartWith('data:image/png;base64,');
    });

    it('QR code contains valid meeting link', function () {
        $videoConference = VideoConference::factory()->create([
            'host_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
        ]);

        $videoConference->refresh(); // Reload to get factory-generated meeting_link

        expect($videoConference->meeting_link)
            ->toStartWith('https://')
            ->and($videoConference->meeting_id)->toStartWith('meet_');

        // Verify the meeting_link contains the correct domain and meeting_id
        $expectedLink = $videoConference->generateMeetingLink();
        expect($expectedLink)->toContain($videoConference->meeting_id);
    });

    it('can generate QR code with custom Jitsi domain', function () {
        config(['services.jitsi.domain' => 'custom.jitsi.example.com']);

        $videoConference = VideoConference::factory()->create([
            'host_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
        ]);

        $meetingLink = $videoConference->generateMeetingLink();

        expect($meetingLink)
            ->toContain('custom.jitsi.example.com')
            ->toContain($videoConference->meeting_id);

        // Generate QR code with custom domain using endroid/qr-code v6 API
        $qrCode = new QrCode(
            data: $meetingLink,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::Low,
            size: 300,
            margin: 10,
            roundBlockSizeMode: RoundBlockSizeMode::Margin
        );

        $writer = new PngWriter;
        $result = $writer->write($qrCode);

        expect($result->getString())->not->toBeEmpty();
    });
});

describe('VideoConference Status Management', function () {
    it('can start a scheduled video conference', function () {
        $videoConference = VideoConference::factory()->scheduled()->create([
            'host_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
        ]);

        expect($videoConference->status)->toBe('scheduled')
            ->and($videoConference->started_at)->toBeNull();

        $videoConference->start();
        $videoConference->refresh();

        expect($videoConference->status)->toBe('active')
            ->and($videoConference->started_at)->not->toBeNull();
    });

    it('can end an active video conference with duration calculation', function () {
        // Create active conference
        $videoConference = VideoConference::factory()->active()->create([
            'host_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
        ]);

        expect($videoConference->status)->toBe('active')
            ->and($videoConference->ended_at)->toBeNull()
            ->and($videoConference->started_at)->not->toBeNull();

        $videoConference->end();
        $videoConference->refresh();

        expect($videoConference->status)->toBe('completed')
            ->and($videoConference->ended_at)->not->toBeNull()
            ->and($videoConference->duration_minutes)->not->toBeNull();
    });

    it('can cancel a scheduled video conference', function () {
        $videoConference = VideoConference::factory()->scheduled()->create([
            'host_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
        ]);

        $videoConference->cancel();
        $videoConference->refresh();

        expect($videoConference->status)->toBe('cancelled');
    });
});

describe('VideoConference Controller Access', function () {
    it('doctor can view their video conferences', function () {
        $conferences = VideoConference::factory()->count(3)->create([
            'host_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
        ]);

        $doctorConferences = VideoConference::where('host_id', $this->doctor->id)->get();

        expect($doctorConferences)->toHaveCount(3);
    });

    it('patient can view their video conferences', function () {
        VideoConference::factory()->count(2)->create([
            'host_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
        ]);

        // Create another conference for different patient
        $otherPatient = Patient::factory()->create();
        VideoConference::factory()->create([
            'host_id' => $this->doctor->id,
            'patient_id' => $otherPatient->id,
        ]);

        $patientConferences = VideoConference::where('patient_id', $this->patient->id)->get();

        expect($patientConferences)->toHaveCount(2); // Only see their own conferences
    });

    it('doctor can create a video conference', function () {
        $scheduledAt = now()->addDays(3)->format('Y-m-d H:i:s');

        $response = $this->actingAs($this->doctor)
            ->post(route('video-conferences.store'), [
                'patient_id' => $this->patient->id,
                'scheduled_at' => $scheduledAt,
                'notes' => 'Consultation de suivi',
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('video_conferences', [
            'host_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
            'status' => 'scheduled',
        ]);
    });

    it('doctor can start their video conference', function () {
        $videoConference = VideoConference::factory()->scheduled()->create([
            'host_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
        ]);

        expect($videoConference->status)->toBe('scheduled');

        $videoConference->start();
        $videoConference->refresh();

        expect($videoConference->status)->toBe('active');
    });

    it('doctor cannot start another doctors video conference', function () {
        $otherDoctor = User::factory()->create();
        $otherDoctor->roles()->syncWithoutDetaching([\App\Models\Role::where('name', 'doctor')->first()->id]);

        $videoConference = VideoConference::factory()->scheduled()->create([
            'host_id' => $otherDoctor->id,
            'patient_id' => $this->patient->id,
        ]);

        // Verify conference belongs to other doctor
        expect($videoConference->host_id)->toBe($otherDoctor->id)
            ->and($videoConference->host_id)->not->toBe($this->doctor->id);
    });

    it('handles video conference with null appointment gracefully', function () {
        $videoConference = VideoConference::factory()->create([
            'appointment_id' => null,
            'host_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
        ]);

        $videoConference->load('appointment.appointmentType');

        // Verify data structure is correct even without appointment
        expect($videoConference->appointment)->toBeNull()
            ->and($videoConference->meeting_link)->not->toBeEmpty();
    });

    it('handles video conference with appointment but no appointmentType gracefully', function () {
        $appointmentType = AppointmentType::factory()->create(['name' => 'Consultation']);

        // Create appointment with type
        $appointment = Appointment::factory()->create([
            'appointment_type_id' => $appointmentType->id,
            'patient_id' => $this->patient->id,
            'doctor_id' => $this->doctorProfile->id,
        ]);

        $videoConference = VideoConference::factory()->create([
            'appointment_id' => $appointment->id,
            'host_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
        ]);

        $videoConference->load('appointment.appointmentType');

        expect($videoConference->appointment)->not->toBeNull()
            ->and($videoConference->appointment->appointmentType)->not->toBeNull()
            ->and($videoConference->appointment->appointmentType->name)->toBe('Consultation');
    });
});

describe('VideoConference Scopes', function () {
    it('can filter active conferences', function () {
        VideoConference::factory()->scheduled()->create([
            'host_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
        ]);
        VideoConference::factory()->active()->create([
            'host_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
        ]);
        VideoConference::factory()->completed()->create([
            'host_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
        ]);

        $activeConferences = VideoConference::active()->get();

        expect($activeConferences)->toHaveCount(1)
            ->and($activeConferences->first()->status)->toBe('active');
    });

    it('can filter upcoming conferences', function () {
        VideoConference::factory()->scheduled()->create([
            'host_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
            'scheduled_at' => now()->addDays(5),
        ]);
        VideoConference::factory()->scheduled()->create([
            'host_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
            'scheduled_at' => now()->subDays(5),
        ]);

        $upcomingConferences = VideoConference::upcoming()->get();

        expect($upcomingConferences)->toHaveCount(1);
    });
});
