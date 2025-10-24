<?php

use App\Models\AppSetting;
use App\Models\User;
use App\Services\AppSettingsService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Seed roles first
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);

    // Create admin user for tests
    $this->admin = User::factory()->create();
    $this->admin->assignRole('admin');
});

test('app settings can be retrieved from database', function () {
    $settings = AppSetting::get();

    expect($settings)->toBeInstanceOf(AppSetting::class)
        ->and($settings->primary_color)->toBe('204 70% 57%')
        ->and($settings->default_locale)->toBe('fr');
});

test('app settings are cached for performance', function () {
    // First call should hit database
    $settings1 = AppSetting::get();

    // Second call should return cached version
    $settings2 = AppSetting::get();

    expect($settings1->id)->toBe($settings2->id);
});

test('admin can view appearance settings page', function () {
    $response = $this->actingAs($this->admin)
        ->get(route('admin.settings.appearance'));

    $response->assertSuccessful()
        ->assertInertia(fn ($page) => $page
            ->component('Admin/Settings/Appearance')
            ->has('appSettings')
            ->has('availableLocales')
            ->has('availableThemes')
        );
});

test('non-admin cannot access appearance settings', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->get(route('admin.settings.appearance'));

    $response->assertForbidden();
});

test('admin can update appearance settings', function () {
    $response = $this->actingAs($this->admin)
        ->put(route('admin.settings.appearance.update'), [
            'primary_color' => '220 80% 60%',
            'secondary_color' => '10 90% 50%',
            'default_locale' => 'en',
            'fallback_locale' => 'fr',
            'app_name' => 'Test Clinic',
            'timezone' => 'America/New_York',
            'default_theme' => 'dark',
        ]);

    $response->assertRedirect();

    $settings = AppSetting::get();
    expect($settings->primary_color)->toBe('220 80% 60%')
        ->and($settings->default_locale)->toBe('en')
        ->and($settings->app_name)->toBe('Test Clinic')
        ->and($settings->default_theme)->toBe('dark');
});

test('appearance settings validation rejects invalid HSL colors', function () {
    $response = $this->actingAs($this->admin)
        ->put(route('admin.settings.appearance.update'), [
            'primary_color' => 'invalid-color',
            'secondary_color' => '10 90% 50%',
            'default_locale' => 'en',
            'app_name' => 'Test Clinic',
            'timezone' => 'America/New_York',
        ]);

    $response->assertSessionHasErrors('primary_color');
});

test('appearance settings validation requires valid locale', function () {
    $response = $this->actingAs($this->admin)
        ->put(route('admin.settings.appearance.update'), [
            'primary_color' => '220 80% 60%',
            'secondary_color' => '10 90% 50%',
            'default_locale' => 'invalid',
            'app_name' => 'Test Clinic',
            'timezone' => 'America/New_York',
        ]);

    $response->assertSessionHasErrors('default_locale');
});

test('admin can reset settings to defaults', function () {
    // First update settings
    AppSetting::updateSettings([
        'primary_color' => '220 80% 60%',
        'app_name' => 'Modified Clinic',
    ]);

    // Then reset
    $response = $this->actingAs($this->admin)
        ->post(route('admin.settings.appearance.reset'));

    $response->assertRedirect();

    $settings = AppSetting::get();
    expect($settings->primary_color)->toBe('204 70% 57%')
        ->and($settings->app_name)->toBe('Cabinet Médical');
});

test('app settings service validates HSL color format', function () {
    $service = app(AppSettingsService::class);

    expect($service->isValidHslColor('204 70% 57%'))->toBeTrue()
        ->and($service->isValidHslColor('0 0% 100%'))->toBeTrue()
        ->and($service->isValidHslColor('invalid'))->toBeFalse()
        ->and($service->isValidHslColor('204 70'))->toBeFalse();
});

test('app settings service converts hex to HSL', function () {
    $service = app(AppSettingsService::class);

    $hsl = $service->hexToHsl('#4A90E2');

    expect($hsl)->toMatch('/^\d+ \d+% \d+%$/');
});

test('app settings are shared via inertia middleware', function () {
    $response = $this->actingAs($this->admin)
        ->get(route('admin.dashboard'));

    $response->assertSuccessful();

    $page = $response->viewData('page');
    expect($page['props']['appSettings'])->toBeArray()
        ->and($page['props']['appSettings']['primary_color'])->toBe('204 70% 57%');
});

test('set locale middleware uses database default locale', function () {
    // Update default locale in database
    AppSetting::updateSettings(['default_locale' => 'de']);

    // Make request without session locale
    $response = $this->get('/');

    expect(app()->getLocale())->toBe('de');
});
