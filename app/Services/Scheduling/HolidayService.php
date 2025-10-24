<?php

namespace App\Services\Scheduling;

use App\Models\ClinicSetting;
use App\Models\Holiday;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class HolidayService
{
    /**
     * Nager.Date API base URL
     */
    private const API_BASE_URL = 'https://date.nager.at/api/v3';

    /**
     * Sync holidays from Nager.Date API for current and next year
     */
    public function syncHolidays(?string $countryCode = null): array
    {
        $settings = ClinicSetting::get();
        $countryCode = $countryCode ?? $settings->country_code;

        if (! $this->isValidCountryCode($countryCode)) {
            throw new \InvalidArgumentException("Invalid country code: {$countryCode}");
        }

        $currentYear = Carbon::now()->year;
        $nextYear = $currentYear + 1;

        $stats = [
            'imported' => 0,
            'updated' => 0,
            'skipped' => 0,
            'errors' => [],
        ];

        // Sync current year
        $currentYearStats = $this->syncHolidaysForYear($currentYear, $countryCode);
        $stats['imported'] += $currentYearStats['imported'];
        $stats['updated'] += $currentYearStats['updated'];
        $stats['skipped'] += $currentYearStats['skipped'];

        // Sync next year
        $nextYearStats = $this->syncHolidaysForYear($nextYear, $countryCode);
        $stats['imported'] += $nextYearStats['imported'];
        $stats['updated'] += $nextYearStats['updated'];
        $stats['skipped'] += $nextYearStats['skipped'];

        // Update last sync timestamp
        ClinicSetting::updateSettings([
            'last_holiday_sync' => Carbon::now(),
        ]);

        return $stats;
    }

    /**
     * Sync holidays for a specific year
     */
    private function syncHolidaysForYear(int $year, string $countryCode): array
    {
        $stats = [
            'imported' => 0,
            'updated' => 0,
            'skipped' => 0,
        ];

        try {
            $response = Http::timeout(30)->get(self::API_BASE_URL."/PublicHolidays/{$year}/{$countryCode}");

            if (! $response->successful()) {
                Log::error('Holiday API request failed', [
                    'year' => $year,
                    'country' => $countryCode,
                    'status' => $response->status(),
                ]);

                return $stats;
            }

            $holidays = $response->json();

            foreach ($holidays as $holidayData) {
                $date = Carbon::parse($holidayData['date']);
                $name = $holidayData['localName'] ?? $holidayData['name'];
                $type = $this->determineHolidayType($holidayData);

                // Check if holiday already exists
                $existing = Holiday::query()
                    ->where('date', $date->format('Y-m-d'))
                    ->where('country_code', $countryCode)
                    ->first();

                if ($existing) {
                    // Update if from API or if manual entry needs updating
                    if ($existing->source === 'api') {
                        $existing->update([
                            'name' => $name,
                            'type' => $type,
                            'is_active' => true,
                        ]);
                        $stats['updated']++;
                    } else {
                        $stats['skipped']++;
                    }
                } else {
                    // Create new holiday
                    Holiday::create([
                        'name' => $name,
                        'date' => $date,
                        'country_code' => $countryCode,
                        'is_recurring' => $this->isRecurringHoliday($holidayData),
                        'type' => $type,
                        'is_active' => true,
                        'source' => 'api',
                    ]);
                    $stats['imported']++;
                }
            }

            Log::info('Holiday sync completed', [
                'year' => $year,
                'country' => $countryCode,
                'stats' => $stats,
            ]);
        } catch (\Exception $e) {
            Log::error('Holiday sync error', [
                'year' => $year,
                'country' => $countryCode,
                'error' => $e->getMessage(),
            ]);
        }

        return $stats;
    }

    /**
     * Determine holiday type from API data
     */
    private function determineHolidayType(array $holidayData): string
    {
        $types = $holidayData['types'] ?? [];

        if (in_array('Public', $types)) {
            return 'public';
        }

        if (in_array('Bank', $types) || in_array('School', $types)) {
            return 'regional';
        }

        return 'public';
    }

    /**
     * Check if holiday is recurring (fixed date like Christmas)
     */
    private function isRecurringHoliday(array $holidayData): bool
    {
        // Fixed holidays have the same month/day every year
        return $holidayData['fixed'] ?? false;
    }

    /**
     * Validate country code
     */
    private function isValidCountryCode(string $code): bool
    {
        // ISO 3166-1 alpha-2 validation (2 uppercase letters)
        return preg_match('/^[A-Z]{2}$/', $code) === 1;
    }

    /**
     * Get available countries from API
     */
    public function getAvailableCountries(): array
    {
        try {
            $response = Http::timeout(30)->get(self::API_BASE_URL.'/AvailableCountries');

            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Exception $e) {
            Log::error('Failed to fetch available countries', ['error' => $e->getMessage()]);
        }

        return [];
    }

    /**
     * Check if sync is needed (last sync > 30 days ago)
     */
    public function needsSync(): bool
    {
        $settings = ClinicSetting::get();

        if (! $settings->last_holiday_sync) {
            return true;
        }

        return $settings->last_holiday_sync->lt(Carbon::now()->subDays(30));
    }

    /**
     * Deactivate past holidays (older than 1 year)
     */
    public function deactivateOldHolidays(): int
    {
        $cutoffDate = Carbon::now()->subYear();

        return Holiday::query()
            ->where('date', '<', $cutoffDate)
            ->where('is_active', true)
            ->update(['is_active' => false]);
    }

    /**
     * Get next upcoming holiday
     */
    public function getNextHoliday(?string $countryCode = null): ?Holiday
    {
        $settings = ClinicSetting::get();
        $countryCode = $countryCode ?? $settings->country_code;

        return Holiday::query()
            ->where('country_code', $countryCode)
            ->where('date', '>=', Carbon::today())
            ->where('is_active', true)
            ->orderBy('date')
            ->first();
    }

    /**
     * Check if API is accessible
     */
    public function checkApiHealth(): bool
    {
        try {
            $response = Http::timeout(10)->get(self::API_BASE_URL.'/AvailableCountries');

            return $response->successful();
        } catch (\Exception $e) {
            return false;
        }
    }
}
