<?php

namespace App\Console\Commands;

use App\Services\CacheService;
use Illuminate\Console\Command;

class CacheWarmUp extends Command
{
    protected $signature = 'cache:warmup';

    protected $description = 'Warm up application cache with frequently accessed data';

    public function handle(CacheService $cacheService): int
    {
        $this->info('Warming up cache...');

        $cacheService->warmUpCache();

        $this->info('✓ Cache warmed up successfully!');

        return Command::SUCCESS;
    }
}
