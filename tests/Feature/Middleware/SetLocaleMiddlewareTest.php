<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Create test route
    Route::get('/test-locale', function () {
        return response()->json([
            'locale' => App::getLocale(),
            'session_locale' => Session::get('locale'),
        ]);
    })->middleware('web');
});

describe('SetLocale Middleware', function () {
    it('uses user locale when authenticated', function () {
        $user = User::factory()->create(['locale' => 'de']);

        $response = $this->actingAs($user)->get('/test-locale');

        $response->assertSuccessful();
        $response->assertJson(['locale' => 'de']);
        expect(App::getLocale())->toBe('de');
    });

    it('uses session locale when no user locale', function () {
        Session::put('locale', 'fr');

        $response = $this->get('/test-locale');

        $response->assertSuccessful();
        $response->assertJson(['locale' => 'fr']);
    });

    it('falls back to default locale when no preferences', function () {
        $response = $this->get('/test-locale');

        $response->assertSuccessful();
        // Should use config default (fr)
        $response->assertJson(['locale' => 'fr']);
    });

    it('only accepts supported locales', function () {
        $user = User::factory()->create(['locale' => 'es']); // Unsupported

        $response = $this->actingAs($user)->get('/test-locale');

        $response->assertSuccessful();
        // Should fall back to default
        $response->assertJson(['locale' => 'fr']);
    });

    it('accepts all supported locales', function ($locale) {
        $user = User::factory()->create(['locale' => $locale]);

        $response = $this->actingAs($user)->get('/test-locale');

        $response->assertSuccessful();
        $response->assertJson(['locale' => $locale]);
        expect(App::getLocale())->toBe($locale);
    })->with(['en', 'fr', 'de']);

    it('stores locale in session', function () {
        $user = User::factory()->create(['locale' => 'en']);

        $response = $this->actingAs($user)->get('/test-locale');

        expect(Session::get('locale'))->toBe('en');
    });
});

describe('SetLocale Middleware - Priority', function () {
    it('prioritizes user locale over session', function () {
        Session::put('locale', 'fr');
        $user = User::factory()->create(['locale' => 'de']);

        $response = $this->actingAs($user)->get('/test-locale');

        $response->assertJson(['locale' => 'de']);
    });

    it('uses session when user has no locale preference', function () {
        Session::put('locale', 'de');
        $user = User::factory()->create(['locale' => null]);

        $response = $this->actingAs($user)->get('/test-locale');

        $response->assertJson(['locale' => 'de']);
    });
});

describe('SetLocale Middleware - Browser Detection', function () {
    it('detects browser language from Accept-Language header', function () {
        $response = $this->withHeaders([
            'Accept-Language' => 'de-DE,de;q=0.9,en;q=0.8',
        ])->get('/test-locale');

        $response->assertSuccessful();
        $response->assertJson(['locale' => 'de']);
    });

    it('falls back when browser language not supported', function () {
        $response = $this->withHeaders([
            'Accept-Language' => 'es-ES,es;q=0.9',
        ])->get('/test-locale');

        $response->assertSuccessful();
        $response->assertJson(['locale' => 'fr']); // Default
    });
});
