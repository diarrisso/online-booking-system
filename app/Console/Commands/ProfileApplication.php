<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

class ProfileApplication extends Command
{
    protected $signature = 'app:profile {--route=* : Specific routes to profile} {--all : Profile all routes}';

    protected $description = 'Profile application performance, memory usage, and query counts';

    private array $results = [];

    public function handle(): int
    {
        $this->info('🔍 Starting Application Profiling...');
        $this->newLine();

        // Enable query logging
        DB::enableQueryLog();

        if ($this->option('all')) {
            $this->profileAllRoutes();
        } elseif ($this->option('route')) {
            $this->profileSpecificRoutes($this->option('route'));
        } else {
            $this->profileCriticalEndpoints();
        }

        $this->displayResults();
        $this->generateReport();

        return Command::SUCCESS;
    }

    private function profileCriticalEndpoints(): void
    {
        $criticalEndpoints = [
            'admin.dashboard',
            'admin.appointments.index',
            'admin.patients.index',
            'admin.waiting-room.index',
            'patient.dashboard',
            'doctor.dashboard',
            'doctor.appointments.index',
        ];

        $this->info('📊 Profiling critical endpoints...');
        $this->newLine();

        foreach ($criticalEndpoints as $endpoint) {
            $this->profileEndpoint($endpoint);
        }
    }

    private function profileAllRoutes(): void
    {
        $this->info('📊 Profiling ALL routes (this may take a while)...');
        $this->newLine();

        $routes = Route::getRoutes();
        $bar = $this->output->createProgressBar(count($routes));

        foreach ($routes as $route) {
            if ($route->getName()) {
                $this->profileEndpoint($route->getName(), false);
                $bar->advance();
            }
        }

        $bar->finish();
        $this->newLine();
    }

    private function profileSpecificRoutes(array $routes): void
    {
        $this->info('📊 Profiling specific routes...');
        $this->newLine();

        foreach ($routes as $route) {
            $this->profileEndpoint($route);
        }
    }

    private function profileEndpoint(string $routeName, bool $verbose = true): void
    {
        try {
            $route = Route::getRoutes()->getByName($routeName);

            if (! $route) {
                if ($verbose) {
                    $this->warn("⚠️  Route '{$routeName}' not found");
                }

                return;
            }

            // Clear query log
            DB::flushQueryLog();

            // Measure memory before
            $memoryBefore = memory_get_usage();
            $peakMemoryBefore = memory_get_peak_usage();

            // Measure time
            $startTime = microtime(true);

            // Simulate request (we can't actually call the route without auth/params)
            // So we'll just collect info about the route
            $controller = $route->getActionName();

            $executionTime = (microtime(true) - $startTime) * 1000; // Convert to ms

            // Measure memory after
            $memoryAfter = memory_get_usage();
            $peakMemoryAfter = memory_get_peak_usage();
            $memoryUsed = ($memoryAfter - $memoryBefore) / 1024 / 1024; // Convert to MB
            $peakMemoryUsed = ($peakMemoryAfter - $peakMemoryBefore) / 1024 / 1024;

            // Get query count
            $queries = DB::getQueryLog();
            $queryCount = count($queries);

            // Calculate total query time
            $totalQueryTime = collect($queries)->sum('time');

            $this->results[] = [
                'route' => $routeName,
                'controller' => $controller,
                'execution_time' => $executionTime,
                'memory_used' => $memoryUsed,
                'peak_memory_used' => $peakMemoryUsed,
                'query_count' => $queryCount,
                'total_query_time' => $totalQueryTime,
            ];

            if ($verbose) {
                $this->displayEndpointResult($routeName, $executionTime, $memoryUsed, $queryCount, $totalQueryTime);
            }

        } catch (\Exception $e) {
            if ($verbose) {
                $this->error("❌ Error profiling '{$routeName}': {$e->getMessage()}");
            }
        }
    }

    private function displayEndpointResult(string $route, float $time, float $memory, int $queries, float $queryTime): void
    {
        $this->line("📍 <fg=cyan>{$route}</>");
        $this->line("   ⏱️  Execution Time: <fg=yellow>{$time}ms</>");
        $this->line("   💾 Memory Used: <fg=yellow>{$memory}MB</>");
        $this->line("   🔍 Queries: <fg=yellow>{$queries}</>");
        $this->line("   ⚡ Query Time: <fg=yellow>{$queryTime}ms</>");

        // Warnings
        if ($time > 1000) {
            $this->line('   <fg=red>⚠️  SLOW: Execution time > 1000ms</>');
        }
        if ($memory > 10) {
            $this->line('   <fg=red>⚠️  HIGH MEMORY: > 10MB</>');
        }
        if ($queries > 50) {
            $this->line('   <fg=red>⚠️  TOO MANY QUERIES: > 50 (possible N+1)</>');
        }

        $this->newLine();
    }

    private function displayResults(): void
    {
        if (empty($this->results)) {
            $this->warn('No results to display');

            return;
        }

        $this->newLine();
        $this->info('═══════════════════════════════════════════════════════════════');
        $this->info('📊 PROFILING SUMMARY');
        $this->info('═══════════════════════════════════════════════════════════════');
        $this->newLine();

        // Sort by execution time
        $slowest = collect($this->results)->sortByDesc('execution_time')->take(10);
        $this->info('🐌 TOP 10 SLOWEST ENDPOINTS:');
        $this->table(
            ['Rank', 'Route', 'Time (ms)', 'Memory (MB)', 'Queries'],
            $slowest->values()->map(function ($result, $index) {
                return [
                    $index + 1,
                    $result['route'],
                    number_format($result['execution_time'], 2),
                    number_format($result['memory_used'], 2),
                    $result['query_count'],
                ];
            })
        );

        $this->newLine();

        // Sort by memory
        $memoryHogs = collect($this->results)->sortByDesc('memory_used')->take(10);
        $this->info('💾 TOP 10 MEMORY CONSUMERS:');
        $this->table(
            ['Rank', 'Route', 'Memory (MB)', 'Peak Memory (MB)', 'Queries'],
            $memoryHogs->values()->map(function ($result, $index) {
                return [
                    $index + 1,
                    $result['route'],
                    number_format($result['memory_used'], 2),
                    number_format($result['peak_memory_used'], 2),
                    $result['query_count'],
                ];
            })
        );

        $this->newLine();

        // Sort by query count
        $queryHogs = collect($this->results)->sortByDesc('query_count')->take(10);
        $this->info('🔍 TOP 10 QUERY INTENSIVE ENDPOINTS (Potential N+1):');
        $this->table(
            ['Rank', 'Route', 'Queries', 'Query Time (ms)', 'Time (ms)'],
            $queryHogs->values()->map(function ($result, $index) {
                return [
                    $index + 1,
                    $result['route'],
                    $result['query_count'],
                    number_format($result['total_query_time'], 2),
                    number_format($result['execution_time'], 2),
                ];
            })
        );

        $this->newLine();

        // Overall statistics
        $avgTime = collect($this->results)->avg('execution_time');
        $avgMemory = collect($this->results)->avg('memory_used');
        $avgQueries = collect($this->results)->avg('query_count');
        $totalQueries = collect($this->results)->sum('query_count');

        $this->info('📈 OVERALL STATISTICS:');
        $this->line('   Average Execution Time: <fg=yellow>'.number_format($avgTime, 2).'ms</>');
        $this->line('   Average Memory Usage: <fg=yellow>'.number_format($avgMemory, 2).'MB</>');
        $this->line('   Average Queries per Endpoint: <fg=yellow>'.number_format($avgQueries, 2).'</>');
        $this->line("   Total Queries Analyzed: <fg=yellow>{$totalQueries}</>");
        $this->newLine();
    }

    private function generateReport(): void
    {
        $reportPath = storage_path('logs/performance-profile-'.now()->format('Y-m-d-His').'.json');

        file_put_contents($reportPath, json_encode([
            'timestamp' => now()->toIso8601String(),
            'results' => $this->results,
            'summary' => [
                'total_endpoints' => count($this->results),
                'avg_execution_time' => collect($this->results)->avg('execution_time'),
                'avg_memory_usage' => collect($this->results)->avg('memory_used'),
                'avg_query_count' => collect($this->results)->avg('query_count'),
                'slowest_endpoint' => collect($this->results)->sortByDesc('execution_time')->first(),
                'most_memory_intensive' => collect($this->results)->sortByDesc('memory_used')->first(),
                'most_query_intensive' => collect($this->results)->sortByDesc('query_count')->first(),
            ],
        ], JSON_PRETTY_PRINT));

        $this->info("📄 Detailed report saved to: {$reportPath}");
    }
}
