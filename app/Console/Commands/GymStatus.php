<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class GymStatus extends Command
{
    protected $signature = 'gym:status';
    protected $description = 'Show available challenges and your progress';

    private array $challenges = [
        [
            'branch' => 'problem/user-profile-update',
            'name' => 'Update User Profile API',
            'difficulty' => 'Easy',
            'time' => '30–45 min',
            'skills' => ['Validation', 'Form Requests', 'JSON Responses'],
            'test' => 'UserProfileTest',
        ],
        [
            'branch' => 'problem/add-rate-limiter',
            'name' => 'Add Login Rate Limiting',
            'difficulty' => 'Easy–Medium',
            'time' => '30–45 min',
            'skills' => ['Rate Limiting', 'Security', 'Auth'],
            'test' => 'LoginRateLimitTest',
        ],
        [
            'branch' => 'problem/fix-n-plus-one',
            'name' => 'Fix N+1 Query in Orders',
            'difficulty' => 'Medium',
            'time' => '45–60 min',
            'skills' => ['Eager Loading', 'Eloquent', 'Performance'],
            'test' => 'OrderNPlusOneTest',
        ],
        [
            'branch' => 'problem/implement-soft-deletes',
            'name' => 'Implement Soft Deletes + Restore',
            'difficulty' => 'Medium',
            'time' => '45–60 min',
            'skills' => ['SoftDeletes', 'Restore', 'Query Scoping'],
            'test' => 'SoftDeletePostTest',
        ],
        [
            'branch' => 'problem/secure-file-upload',
            'name' => 'Secure File Upload Endpoint',
            'difficulty' => 'Medium',
            'time' => '45–60 min',
            'skills' => ['File Validation', 'Storage', 'Security'],
            'test' => 'FileUploadTest',
        ],
        [
            'branch' => 'problem/cursor-pagination',
            'name' => 'Implement Cursor Pagination',
            'difficulty' => 'Hard',
            'time' => '60–90 min',
            'skills' => ['Cursor Pagination', 'API Design', 'Query Optimization'],
            'test' => 'CursorPaginationTest',
        ],
        [
            'branch' => 'problem/stock-race-condition',
            'name' => 'Fix Stock Race Condition',
            'difficulty' => 'Hard',
            'time' => '60–90 min',
            'skills' => ['DB Transactions', 'Locking', 'Concurrency'],
            'test' => 'StockManagementTest',
        ],
        [
            'branch' => 'problem/cache-invalidation',
            'name' => 'Implement Cache Invalidation',
            'difficulty' => 'Hard',
            'time' => '60–90 min',
            'skills' => ['Caching', 'Cache Invalidation', 'Performance'],
            'test' => 'ProductCacheTest',
        ],
        [
            'branch' => 'problem/polymorphic-comments',
            'name' => 'Build Polymorphic Comments',
            'difficulty' => 'Hard',
            'time' => '60–90 min',
            'skills' => ['Polymorphic Relations', 'Nested Resources', 'API Design'],
            'test' => 'PolymorphicCommentTest',
        ],
        [
            'branch' => 'problem/rbac-policies',
            'name' => 'Role-Based Access Control',
            'difficulty' => 'Hard',
            'time' => '60–90 min',
            'skills' => ['Authorization', 'Policies', 'Middleware'],
            'test' => 'RBACTest',
        ],
        [
            'branch' => 'problem/advanced-search',
            'name' => 'Advanced Search & Filter API',
            'difficulty' => 'Hard',
            'time' => '60–90 min',
            'skills' => ['Query Scopes', 'Dynamic Filters', 'Sorting'],
            'test' => 'PostSearchFilterTest',
        ],
        [
            'branch' => 'problem/idempotent-orders',
            'name' => 'Idempotent Order Creation',
            'difficulty' => 'Hard',
            'time' => '60–90 min',
            'skills' => ['Idempotency', 'API Design', 'Distributed Systems'],
            'test' => 'IdempotentOrderTest',
        ],
    ];

    public function handle(): int
    {
        $this->newLine();
        $this->components->info('Backend Gym — Challenge Progress');
        $this->newLine();

        $currentBranch = trim(shell_exec('git rev-parse --abbrev-ref HEAD 2>/dev/null') ?? '');

        $rows = [];
        $solved = 0;
        $total = count($this->challenges);

        foreach ($this->challenges as $challenge) {
            $status = $this->getChallengeStatus($challenge, $currentBranch);

            if ($status === 'solved') {
                $solved++;
            }

            $statusDisplay = match ($status) {
                'solved' => '<fg=green>SOLVED</>',
                'active' => '<fg=yellow>ACTIVE</>',
                'unsolved' => '<fg=gray>—</>',
            };

            $difficultyDisplay = match ($challenge['difficulty']) {
                'Easy' => '<fg=green>' . $challenge['difficulty'] . '</>',
                'Easy–Medium' => '<fg=green>' . $challenge['difficulty'] . '</>',
                'Medium' => '<fg=yellow>' . $challenge['difficulty'] . '</>',
                'Hard' => '<fg=red>' . $challenge['difficulty'] . '</>',
                default => $challenge['difficulty'],
            };

            $rows[] = [
                $statusDisplay,
                $challenge['name'],
                $difficultyDisplay,
                $challenge['time'],
                implode(', ', $challenge['skills']),
            ];
        }

        $this->table(
            ['Status', 'Challenge', 'Difficulty', 'Time', 'Skills'],
            $rows,
        );

        $this->newLine();
        $this->components->info("Progress: {$solved}/{$total} challenges solved");

        if ($currentBranch && $currentBranch !== 'main') {
            $this->line("  Current branch: <comment>{$currentBranch}</comment>");
        }

        $this->newLine();
        $this->line('  Start a challenge: <comment>git checkout problem/{challenge-name}</comment>');
        $this->line('  Run its tests:     <comment>php artisan test --filter={TestName}</comment>');
        $this->newLine();

        return self::SUCCESS;
    }

    private function getChallengeStatus(array $challenge, string $currentBranch): string
    {
        if ($currentBranch === $challenge['branch']) {
            $testFile = base_path("tests/Feature/{$challenge['test']}.php");
            if (file_exists($testFile)) {
                $result = null;
                $output = [];
                exec('php artisan test --filter=' . $challenge['test'] . ' 2>&1', $output, $result);

                if ($result === 0) {
                    return 'solved';
                }
            }

            return 'active';
        }

        $branchExists = trim(shell_exec("git branch --list '{$challenge['branch']}' 2>/dev/null") ?? '') !== '';

        if (! $branchExists) {
            return 'unsolved';
        }

        return 'unsolved';
    }
}
