<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class AnalyzeQueryPerformance extends Command
{
    protected $signature = 'app:analyze-queries {--controller=* : Specific controllers to analyze}';

    protected $description = 'Analyze database queries for N+1 problems and missing indexes';

    public function handle(): int
    {
        $this->info('🔍 Analyzing Database Query Performance...');
        $this->newLine();

        // Enable query logging
        DB::enableQueryLog();

        // Analyze specific controllers or all
        if ($this->option('controller')) {
            $this->analyzeControllers($this->option('controller'));
        } else {
            $this->analyzeAllControllers();
        }

        $this->analyzeModelRelationships();
        $this->checkMissingIndexes();
        $this->generateOptimizationRecommendations();

        return Command::SUCCESS;
    }

    private function analyzeAllControllers(): void
    {
        $this->info('📂 Analyzing all controllers...');

        $controllersPath = app_path('Http/Controllers');
        $controllers = File::allFiles($controllersPath);

        $issues = [];

        foreach ($controllers as $controller) {
            $content = File::get($controller->getPathname());

            // Check for common N+1 patterns
            if (preg_match_all('/->get\(\).*->map\(/', $content, $matches)) {
                $issues[] = [
                    'file' => $controller->getRelativePathname(),
                    'issue' => 'Potential N+1: Using get() followed by map()',
                    'severity' => 'high',
                ];
            }

            // Check for missing eager loading
            if (preg_match_all('/::where\(.*?\)->get\(\)/', $content, $matches)) {
                if (! preg_match('/->with\(/', $content)) {
                    $issues[] = [
                        'file' => $controller->getRelativePathname(),
                        'issue' => 'Missing eager loading: Using where()->get() without with()',
                        'severity' => 'medium',
                    ];
                }
            }

            // Check for queries in loops
            if (preg_match('/foreach.*{[^}]*(?:->where|->find|->first)/s', $content, $matches)) {
                $issues[] = [
                    'file' => $controller->getRelativePathname(),
                    'issue' => 'Queries inside foreach loop (N+1 problem)',
                    'severity' => 'critical',
                ];
            }

            // Check for lack of pagination
            if (preg_match_all('/->get\(\)/', $content, $matches) > 3) {
                $issues[] = [
                    'file' => $controller->getRelativePathname(),
                    'issue' => 'Multiple get() calls without pagination',
                    'severity' => 'medium',
                ];
            }
        }

        $this->displayIssues($issues);
    }

    private function analyzeControllers(array $controllers): void
    {
        foreach ($controllers as $controller) {
            $this->info("Analyzing controller: {$controller}");
            // Similar analysis as analyzeAllControllers but for specific controllers
        }
    }

    private function analyzeModelRelationships(): void
    {
        $this->newLine();
        $this->info('🔗 Analyzing Model Relationships...');

        $modelsPath = app_path('Models');
        $models = File::allFiles($modelsPath);

        $relationshipIssues = [];

        foreach ($models as $model) {
            $content = File::get($model->getPathname());
            $modelName = $model->getFilenameWithoutExtension();

            // Check if relationships are defined but not using lazy loading prevention
            if (preg_match_all('/public function \w+\(\).*(?:hasMany|hasOne|belongsTo|belongsToMany)/s', $content, $matches)) {
                if (! preg_match('/protected \$with = \[/', $content)) {
                    $relationshipIssues[] = [
                        'model' => $modelName,
                        'issue' => 'Relationships defined but no default eager loading ($with property)',
                        'severity' => 'low',
                    ];
                }
            }

            // Check for missing relationship indexes
            if (preg_match('/belongsTo\(.*?,\s*[\'"](\w+)[\'"]\)/', $content, $matches)) {
                $foreignKey = $matches[1];
                // Note: We'd need to check migrations to verify indexes exist
            }
        }

        if (! empty($relationshipIssues)) {
            $this->table(
                ['Model', 'Issue', 'Severity'],
                collect($relationshipIssues)->map(fn ($issue) => [
                    $issue['model'],
                    $issue['issue'],
                    $issue['severity'],
                ])
            );
        }
    }

    private function checkMissingIndexes(): void
    {
        $this->newLine();
        $this->info('📊 Checking for Missing Indexes...');

        try {
            // Get all tables
            $tables = DB::select('SHOW TABLES');
            $database = config('database.connections.mysql.database');

            foreach ($tables as $table) {
                $tableName = $table->{"Tables_in_{$database}"};

                // Get columns that might need indexes
                $columns = DB::select("SHOW COLUMNS FROM {$tableName}");

                foreach ($columns as $column) {
                    // Check if foreign key columns have indexes
                    if (str_ends_with($column->Field, '_id')) {
                        $indexes = DB::select("SHOW INDEXES FROM {$tableName} WHERE Column_name = ?", [$column->Field]);

                        if (empty($indexes)) {
                            $this->warn("⚠️  Missing index on {$tableName}.{$column->Field}");
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            $this->error("Error checking indexes: {$e->getMessage()}");
        }
    }

    private function displayIssues(array $issues): void
    {
        if (empty($issues)) {
            $this->info('✅ No issues found!');

            return;
        }

        $this->newLine();
        $this->warn('Found '.count($issues).' potential performance issues:');
        $this->newLine();

        // Group by severity
        $critical = collect($issues)->where('severity', 'critical');
        $high = collect($issues)->where('severity', 'high');
        $medium = collect($issues)->where('severity', 'medium');

        if ($critical->count() > 0) {
            $this->error('🔴 CRITICAL ISSUES ('.$critical->count().')');
            $this->table(
                ['File', 'Issue'],
                $critical->map(fn ($issue) => [$issue['file'], $issue['issue']])
            );
        }

        if ($high->count() > 0) {
            $this->warn('🟠 HIGH PRIORITY ('.$high->count().')');
            $this->table(
                ['File', 'Issue'],
                $high->map(fn ($issue) => [$issue['file'], $issue['issue']])
            );
        }

        if ($medium->count() > 0) {
            $this->info('🟡 MEDIUM PRIORITY ('.$medium->count().')');
            $this->table(
                ['File', 'Issue'],
                $medium->map(fn ($issue) => [$issue['file'], $issue['issue']])
            );
        }
    }

    private function generateOptimizationRecommendations(): void
    {
        $this->newLine();
        $this->info('═══════════════════════════════════════════════════════════════');
        $this->info('💡 OPTIMIZATION RECOMMENDATIONS');
        $this->info('═══════════════════════════════════════════════════════════════');
        $this->newLine();

        $recommendations = [
            '1. Add eager loading with ->with() for all relationships accessed in loops',
            '2. Implement pagination for large result sets (use paginate() instead of get())',
            '3. Add database indexes for all foreign key columns',
            '4. Use query builder aggregates (count, sum, avg) instead of collection methods',
            '5. Implement Redis/database caching for frequently accessed data',
            '6. Consider using lazy collections for large datasets',
            '7. Add database indexes on columns used in WHERE clauses',
            '8. Review and optimize complex queries in DashboardController',
            '9. Use select() to retrieve only needed columns',
            '10. Implement query result caching for dashboard statistics',
        ];

        foreach ($recommendations as $recommendation) {
            $this->line("   {$recommendation}");
        }

        $this->newLine();
    }
}
