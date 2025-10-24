<?php

namespace App\Console\Commands\Scheduling;

use App\Services\Scheduling\TimeSlotGeneratorService;
use Illuminate\Console\Command;

class GenerateTimeSlotsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'slots:generate
                            {--days=90 : Number of days to generate slots for}
                            {--regenerate : Delete existing auto-generated slots and regenerate}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate time slots for all doctors based on their schedules';

    /**
     * Execute the console command.
     */
    public function handle(TimeSlotGeneratorService $service): int
    {
        $days = (int) $this->option('days');
        $regenerate = $this->option('regenerate');

        $this->info('🗓️  Time Slot Generation Started');
        $this->info("Generating slots for the next {$days} days...");
        $this->newLine();

        try {
            if ($regenerate) {
                $this->warn('⚠️  Regenerating all auto-generated slots...');
                $stats = $service->regenerateSlots($days);
            } else {
                $stats = $service->generateSlotsForPeriod($days);
            }

            $this->newLine();
            $this->info('✅ Generation Complete!');
            $this->table(
                ['Metric', 'Count'],
                [
                    ['Doctors Processed', $stats['doctors_processed']],
                    ['Slots Generated', $stats['total_generated']],
                    ['Slots Blocked', $stats['total_blocked']],
                    ['Errors', count($stats['errors'])],
                ]
            );

            if (! empty($stats['errors'])) {
                $this->newLine();
                $this->error('❌ Errors encountered:');
                foreach ($stats['errors'] as $error) {
                    $this->line("  - {$error}");
                }
            }

            // Update blocked slots
            $this->newLine();
            $this->info('🔒 Updating blocked slots...');
            $blockStats = $service->updateBlockedSlots();
            $this->info("Updated {$blockStats['updated']} slots based on holidays/closures/leaves");

            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->error('❌ Generation failed: '.$e->getMessage());
            $this->error($e->getTraceAsString());

            return self::FAILURE;
        }
    }
}
