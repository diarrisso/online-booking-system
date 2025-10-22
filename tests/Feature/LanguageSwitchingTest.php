<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Tests\TestCase;

class LanguageSwitchingTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that language switching route exists and is accessible
     */
    public function test_language_switch_route_exists(): void
    {
        $response = $this->post(route('language.switch'), [
            'locale' => 'en',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'locale' => 'en',
        ]);
    }

    /**
     * Test switching to French
     */
    public function test_can_switch_to_french(): void
    {
        $response = $this->post(route('language.switch'), [
            'locale' => 'fr',
        ]);

        $response->assertSuccessful();
        $response->assertJson([
            'success' => true,
            'locale' => 'fr',
        ]);

        // Verify session was updated
        $this->assertEquals('fr', Session::get('locale'));
    }

    /**
     * Test switching to German
     */
    public function test_can_switch_to_german(): void
    {
        $response = $this->post(route('language.switch'), [
            'locale' => 'de',
        ]);

        $response->assertSuccessful();
        $response->assertJson([
            'success' => true,
            'locale' => 'de',
        ]);

        $this->assertEquals('de', Session::get('locale'));
    }

    /**
     * Test switching to English
     */
    public function test_can_switch_to_english(): void
    {
        $response = $this->post(route('language.switch'), [
            'locale' => 'en',
        ]);

        $response->assertSuccessful();
        $response->assertJson([
            'success' => true,
            'locale' => 'en',
        ]);

        $this->assertEquals('en', Session::get('locale'));
    }

    /**
     * Test that invalid locale is rejected
     */
    public function test_invalid_locale_is_rejected(): void
    {
        $response = $this->post(route('language.switch'), [
            'locale' => 'invalid',
        ]);

        $response->assertStatus(302); // Validation error redirects
    }

    /**
     * Test that missing locale parameter is rejected
     */
    public function test_missing_locale_parameter_is_rejected(): void
    {
        $response = $this->post(route('language.switch'), []);

        $response->assertStatus(302); // Validation error redirects
    }

    /**
     * Test that authenticated user's locale is updated in database
     */
    public function test_authenticated_user_locale_is_saved_to_database(): void
    {
        $user = User::factory()->create([
            'locale' => 'fr',
        ]);

        $response = $this->actingAs($user)->post(route('language.switch'), [
            'locale' => 'en',
        ]);

        $response->assertSuccessful();

        // Verify user's locale was updated in database
        $this->assertEquals('en', $user->fresh()->locale);
    }

    /**
     * Test that guest user can switch language (stored in session only)
     */
    public function test_guest_user_can_switch_language(): void
    {
        $response = $this->post(route('language.switch'), [
            'locale' => 'de',
        ]);

        $response->assertSuccessful();
        $this->assertEquals('de', Session::get('locale'));
    }

    /**
     * Test SetLocale middleware applies locale from session
     */
    public function test_set_locale_middleware_applies_locale_from_session(): void
    {
        // Set locale in session
        Session::put('locale', 'de');

        // Make a request (middleware should apply locale)
        $this->get('/');

        // Verify locale was applied
        $this->assertEquals('de', App::getLocale());
    }

    /**
     * Test SetLocale middleware prioritizes user preference over session
     */
    public function test_set_locale_middleware_prioritizes_user_preference(): void
    {
        $user = User::factory()->create([
            'locale' => 'en',
        ]);

        Session::put('locale', 'fr');

        $this->actingAs($user)->get('/');

        // User preference should override session
        $this->assertEquals('en', App::getLocale());
    }

    /**
     * Test that supported locales are en, fr, de
     */
    public function test_supported_locales(): void
    {
        $supportedLocales = ['en', 'fr', 'de'];

        foreach ($supportedLocales as $locale) {
            $response = $this->post(route('language.switch'), [
                'locale' => $locale,
            ]);

            $response->assertSuccessful();
        }
    }

    /**
     * Test API route for getting current locale
     */
    public function test_can_get_current_locale(): void
    {
        App::setLocale('fr');

        $response = $this->get(route('api.language.current'));

        $response->assertSuccessful();
        $response->assertJson([
            'locale' => 'fr',
            'supported' => ['en', 'fr', 'de'],
        ]);
    }

    /**
     * Test API route for getting available locales
     */
    public function test_can_get_available_locales(): void
    {
        $response = $this->get(route('api.language.available'));

        $response->assertSuccessful();
        $response->assertJsonStructure([
            'locales' => [
                'en' => ['code', 'name', 'flag'],
                'fr' => ['code', 'name', 'flag'],
                'de' => ['code', 'name', 'flag'],
            ],
        ]);
    }

    /**
     * Test translation files exist for all supported locales
     */
    public function test_translation_files_exist_for_all_locales(): void
    {
        $locales = ['en', 'fr', 'de'];
        $requiredFiles = ['auth.php', 'validation.php', 'ui.php', 'messages.php'];

        foreach ($locales as $locale) {
            foreach ($requiredFiles as $file) {
                $path = lang_path("{$locale}/{$file}");
                $this->assertFileExists($path, "Translation file missing: {$locale}/{$file}");
            }
        }
    }

    /**
     * Test that Inertia shares locale with frontend
     */
    public function test_inertia_shares_locale_with_frontend(): void
    {
        Session::put('locale', 'de');

        $response = $this->get('/');

        // Inertia encodes data in the page, check it's there
        $content = $response->getContent();
        $this->assertStringContainsString('de', $content);
        $this->assertEquals('de', App::getLocale());
    }
}
