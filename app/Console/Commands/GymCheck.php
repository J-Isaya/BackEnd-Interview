<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class GymCheck extends Command
{
    protected $signature = 'gym:check';
    protected $description = 'Verify your environment is ready for Backend Gym challenges';

    public function handle(): int
    {
        $this->newLine();
        $this->components->info('Backend Gym — Environment Check');
        $this->newLine();

        $allPassed = true;

        $allPassed = $this->checkPhpVersion() && $allPassed;
        $allPassed = $this->checkExtensions() && $allPassed;
        $allPassed = $this->checkComposerDeps() && $allPassed;
        $allPassed = $this->checkEnvFile() && $allPassed;
        $allPassed = $this->checkAppKey() && $allPassed;
        $allPassed = $this->checkDatabase() && $allPassed;

        $this->newLine();

        if ($allPassed) {
            $this->components->info('All checks passed! You\'re ready to start solving challenges.');
            $this->line('  Run <comment>php artisan gym:status</comment> to see available challenges.');
        } else {
            $this->components->error('Some checks failed. Fix the issues above and run gym:check again.');
        }

        $this->newLine();

        return $allPassed ? self::SUCCESS : self::FAILURE;
    }

    private function checkPhpVersion(): bool
    {
        $version = PHP_VERSION;
        $ok = version_compare($version, '8.2.0', '>=');

        if ($ok) {
            $this->components->twoColumnDetail("PHP version ($version)", '<fg=green>PASS</>');
        } else {
            $this->components->twoColumnDetail("PHP version ($version)", '<fg=red>FAIL — requires 8.2+</>');
        }

        return $ok;
    }

    private function checkExtensions(): bool
    {
        $required = ['pdo_sqlite', 'mbstring', 'xml', 'curl', 'tokenizer', 'json'];
        $allOk = true;

        foreach ($required as $ext) {
            $loaded = extension_loaded($ext);
            if ($loaded) {
                $this->components->twoColumnDetail("PHP ext-$ext", '<fg=green>PASS</>');
            } else {
                $this->components->twoColumnDetail("PHP ext-$ext", '<fg=red>FAIL — not loaded</>');
                $allOk = false;
            }
        }

        return $allOk;
    }

    private function checkComposerDeps(): bool
    {
        $vendorExists = is_dir(base_path('vendor'));

        if ($vendorExists) {
            $this->components->twoColumnDetail('Composer dependencies', '<fg=green>PASS</>');
        } else {
            $this->components->twoColumnDetail('Composer dependencies', '<fg=red>FAIL — run composer install</>');
        }

        return $vendorExists;
    }

    private function checkEnvFile(): bool
    {
        $exists = file_exists(base_path('.env'));

        if ($exists) {
            $this->components->twoColumnDetail('.env file', '<fg=green>PASS</>');
        } else {
            $this->components->twoColumnDetail('.env file', '<fg=red>FAIL — run cp .env.example .env</>');
        }

        return $exists;
    }

    private function checkAppKey(): bool
    {
        $key = config('app.key');
        $ok = ! empty($key);

        if ($ok) {
            $this->components->twoColumnDetail('APP_KEY', '<fg=green>PASS</>');
        } else {
            $this->components->twoColumnDetail('APP_KEY', '<fg=red>FAIL — run php artisan key:generate</>');
        }

        return $ok;
    }

    private function checkDatabase(): bool
    {
        try {
            \DB::connection()->getPdo();
            $this->components->twoColumnDetail('Database connection', '<fg=green>PASS</>');
            return true;
        } catch (\Exception $e) {
            $this->components->twoColumnDetail('Database connection', '<fg=red>FAIL — ' . class_basename($e) . '</>');
            return false;
        }
    }
}
