<?php

use App\Models\Role;
use App\Models\User;
use App\Models\UserNotificationPreference;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    // Seed roles / permissions
    $this->seed(RolesAndPermissionsSeeder::class);

    // Admin user
    $this->admin = User::factory()->create();
    $this->admin->assignRole(Role::ADMIN);

    // Non-admin user (patient)
    $this->patient = User::factory()->create();
    $this->patient->assignRole(Role::PATIENT);
});

describe('Notification Preferences Index', function () {
    it('redirects guests to login', function (): void {
        $response = $this->get(route('admin.notification-preferences.index'));

        $response->assertRedirect(route('login'));
    });

    it('forbids non-admin users', function (): void {
        $response = $this->actingAs($this->patient)
            ->get(route('admin.notification-preferences.index'));

        $response->assertForbidden();
    });

    it('shows preferences page for admin and creates defaults when missing', function (): void {
        // Ensure no preference exists yet
        expect(UserNotificationPreference::query()->count())->toBe(0);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.notification-preferences.index'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/NotificationPreferences/Index')
            ->has('preferences')
        );

        // A default record should have been created for the admin
        $this->assertDatabaseHas('user_notification_preferences', [
            'user_id' => $this->admin->id,
        ]);
    });
});

describe('Notification Preferences Update', function () {
    it('updates preferences for admin', function (): void {
        $payload = [
            'email_appointment_reminders' => true,
            'email_appointment_confirmations' => true,
            'email_appointment_cancellations' => false,
            'email_new_documents' => true,
            'email_prescriptions' => false,
            'email_invoices' => true,
            'email_marketing' => false,
            'sms_appointment_reminders' => true,
            'sms_appointment_confirmations' => true,
            'sms_urgent_alerts' => false,
            'app_notifications' => true,
            'reminder_hours_before' => 12,
            'enable_2hour_reminder' => true,
            'quiet_hours_start' => '21:00',
            'quiet_hours_end' => '07:00',
        ];

        $response = $this->actingAs($this->admin)
            ->put(route('admin.notification-preferences.update'), $payload);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('user_notification_preferences', [
            'user_id' => $this->admin->id,
            'email_appointment_reminders' => true,
            'email_appointment_confirmations' => true,
            'email_appointment_cancellations' => false,
            'email_new_documents' => true,
            'email_prescriptions' => false,
            'email_invoices' => true,
            'email_marketing' => false,
            'sms_appointment_reminders' => true,
            'sms_appointment_confirmations' => true,
            'sms_urgent_alerts' => false,
            'app_notifications' => true,
            'reminder_hours_before' => 12,
            'enable_2hour_reminder' => true,
            'quiet_hours_start' => '21:00',
            'quiet_hours_end' => '07:00',
        ]);
    });

    it('does not duplicate record when updating multiple times', function (): void {
        // Hit index to create default via firstOrCreate
        $this->actingAs($this->admin)->get(route('admin.notification-preferences.index'));
        $firstId = UserNotificationPreference::where('user_id', $this->admin->id)->value('id');
        expect($firstId)->not->toBeNull();

        // First update
        $this->actingAs($this->admin)->put(route('admin.notification-preferences.update'), [
            'email_marketing' => true,
            'reminder_hours_before' => 24,
        ])->assertRedirect();

        // Second update with different values
        $this->actingAs($this->admin)->put(route('admin.notification-preferences.update'), [
            'email_marketing' => false,
            'reminder_hours_before' => 6,
        ])->assertRedirect();

        $secondId = UserNotificationPreference::where('user_id', $this->admin->id)->value('id');
        expect($secondId)->toBe($firstId);

        $this->assertDatabaseHas('user_notification_preferences', [
            'user_id' => $this->admin->id,
            'email_marketing' => false,
            'reminder_hours_before' => 6,
        ]);
    });

    it('validates input and returns errors for invalid values', function (): void {
        $invalid = [
            'reminder_hours_before' => 0, // below min:1
            'quiet_hours_start' => '25:61', // invalid time
            'quiet_hours_end' => 'not-a-time',
        ];

        $response = $this->actingAs($this->admin)
            ->put(route('admin.notification-preferences.update'), $invalid);

        $response->assertSessionHasErrors([
            'reminder_hours_before', 'quiet_hours_start', 'quiet_hours_end',
        ]);
    });

    it('forbids non-admin users from updating', function (): void {
        $response = $this->actingAs($this->patient)
            ->put(route('admin.notification-preferences.update'), [
                'email_marketing' => true,
                'reminder_hours_before' => 24,
            ]);

        $response->assertForbidden();
    });

    it('redirects guests when attempting to update', function (): void {
        $response = $this->put(route('admin.notification-preferences.update'), [
            'email_marketing' => true,
        ]);

        $response->assertRedirect(route('login'));
    });
});
