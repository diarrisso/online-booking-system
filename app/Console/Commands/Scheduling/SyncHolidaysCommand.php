<?php

namespace App\Console\Commands\Scheduling;

use App\Models\ClinicSetting;
use App\Services\Scheduling\HolidayService;
use Illuminate\Console\Command;

class SyncHolidaysCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'holidays:sync
                            {--country= : Country code (ISO 3166-1 alpha-2)}
                            {--force : Force sync even if recently synced}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync public holidays from Nager.Date API';

    /**
     * Execute the console command.
     */
    public function handle(HolidayService $service): int
    {
        $this->info('🌍 Holiday Sync Started');
        $this->newLine();

        // Check API health
        if (! $service->checkApiHealth()) {
            $this->error('❌ Cannot reach Nager.Date API. Please check your internet connection.');

            return self::FAILURE;
        }

        $this->info('✅ API is accessible');

        $countryCode = $this->option('country') ?? ClinicSetting::getSetting('country_code', 'FR');
        $force = $this->option('force');

        // Check if sync is needed
        if (! $force && ! $service->needsSync()) {
            $settings = ClinicSetting::get();
            $lastSync = $settings->last_holiday_sync?->diffForHumans() ?? 'Never';

            $this->warn("⏭️  Sync not needed. Last sync: {$lastSync}");
            $this->info('Use --force to sync anyway');

            return self::SUCCESS;
        }

        $this->info("Country: {$countryCode}");
        $this->info('Syncing holidays for current year and next year...');
        $this->newLine();

        try {
            $stats = $service->syncHolidays($countryCode);

            $this->newLine();
            $this->info('✅ Sync Complete!');
            $this->table(
                ['Action', 'Count'],
                [
                    ['Imported', $stats['imported']],
                    ['Updated', $stats['updated']],
                    ['Skipped', $stats['skipped']],
                ]
            );

            // Show next upcoming holiday
            $nextHoliday = $service->getNextHoliday($countryCode);
            if ($nextHoliday) {
                $this->newLine();
                $this->info("📅 Next Holiday: {$nextHoliday->name} on {$nextHoliday->date->format('d/m/Y')}");
            }

            // Deactivate old holidays
            $this->newLine();
            $this->info('🧹 Cleaning up old holidays...');
            $deactivated = $service->deactivateOldHolidays();
            $this->info("Deactivated {$deactivated} old holidays");

            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->error('❌ Sync failed: '.$e->getMessage());

            return self::FAILURE;
        }
    }
}
