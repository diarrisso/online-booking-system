<?php

namespace App\Console\Commands\Scheduling;

use App\Services\Scheduling\TimeSlotGeneratorService;
use Illuminate\Console\Command;

class CleanupOldSlotsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'slots:cleanup
                            {--days=30 : Keep slots from the last N days}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up old time slots without appointments';

    /**
     * Execute the console command.
     */
    public function handle(TimeSlotGeneratorService $service): int
    {
        $days = (int) $this->option('days');

        $this->info('🧹 Cleaning Up Old Slots');
        $this->info("Removing slots older than {$days} days...");
        $this->newLine();

        try {
            $deleted = $service->cleanupOldSlots($days);

            $this->info('✅ Cleanup Complete!');
            $this->info("Deleted {$deleted} old slots");

            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->error('❌ Cleanup failed: '.$e->getMessage());

            return self::FAILURE;
        }
    }
}
