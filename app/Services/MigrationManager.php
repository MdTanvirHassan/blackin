<?php

namespace App\Services;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * Read/write access to Laravel's own migration repository and files.
 *
 * All execution goes through the `migrate` Artisan command with an explicit
 * --path, so batch tracking, transactions (where the driver supports them)
 * and the migrations table stay owned by Laravel itself.
 */
class MigrationManager
{
    /**
     * Open file handle used as a cross-process execution lock.
     *
     * @var resource|null
     */
    protected $lockHandle = null;

    public function path(): string
    {
        return database_path('migrations');
    }

    /**
     * All migration files on disk, keyed by migration name.
     *
     * @return array<string, array<string, mixed>>
     */
    public function files(): array
    {
        if (!File::isDirectory($this->path())) {
            return [];
        }

        $files = [];

        foreach (File::files($this->path()) as $file) {
            if (strtolower($file->getExtension()) !== 'php') {
                continue;
            }

            $name = $file->getBasename('.php');
            $contents = @file_get_contents($file->getPathname()) ?: '';

            $files[$name] = [
                'name' => $name,
                'file' => $file->getFilename(),
                'tables' => $this->tablesFrom($contents),
                'description' => $this->describe($name),
                'last_modified' => date('Y-m-d H:i:s', $file->getMTime()),
            ];
        }

        ksort($files);

        return $files;
    }

    public function hasRepository(): bool
    {
        try {
            return app('migrator')->repositoryExists();
        } catch (Throwable $e) {
            return false;
        }
    }

    /**
     * Migration name => batch, straight from Laravel's repository.
     *
     * @return array<string, int>
     */
    public function ran(): array
    {
        if (!$this->hasRepository()) {
            return [];
        }

        try {
            $rows = DB::table('migrations')->orderBy('id')->get(['migration', 'batch']);

            $ran = [];
            foreach ($rows as $row) {
                $ran[$row->migration] = (int) $row->batch;
            }

            return $ran;
        } catch (Throwable $e) {
            return [];
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function pending(): array
    {
        $ran = $this->ran();

        $pending = [];
        foreach ($this->files() as $name => $file) {
            if (!array_key_exists($name, $ran)) {
                $pending[] = $file;
            }
        }

        // Newest migration files first.
        return array_reverse($pending);
    }

    /**
     * Executed migrations. Laravel's default repository has no timestamp
     * column, so execution time is reported as not recorded.
     *
     * @return array<string, int>|array<int, array<string, mixed>>
     */
    public function migrated(): array
    {
        $ran = $this->ran();
        $files = $this->files();

        $rows = [];
        foreach ($ran as $name => $batch) {
            $rows[] = [
                'name' => $name,
                'batch' => (int) $batch,
                'description' => $files[$name]['description'] ?? $this->describe($name),
                'tables' => $files[$name]['tables'] ?? [],
                'file_exists' => isset($files[$name]),
                'last_modified' => $files[$name]['last_modified'] ?? null,
            ];
        }

        return array_reverse($rows);
    }

    /**
     * Legacy, untracked SQL files that live beside the app. They are listed
     * for reference only and are never executed by this manager.
     *
     * @return array<int, array<string, mixed>>
     */
    public function legacySqlFiles(): array
    {
        $directory = base_path('sqlupdates');

        if (!File::isDirectory($directory)) {
            return [];
        }

        $files = [];
        foreach (File::files($directory) as $file) {
            if (strtolower($file->getExtension()) !== 'sql') {
                continue;
            }

            $files[] = [
                'name' => $file->getFilename(),
                'size' => $file->getSize(),
                'last_modified' => date('Y-m-d H:i:s', $file->getMTime()),
            ];
        }

        usort($files, function ($a, $b) {
            return strnatcasecmp($a['name'], $b['name']);
        });

        return $files;
    }

    /**
     * Execute the given pending migrations, in the order Laravel resolves them.
     *
     * @param  array<int, string>  $names
     * @return array{results: array<int, array<string, mixed>>, locked: bool}
     */
    public function apply(array $names): array
    {
        $names = array_values(array_unique(array_filter(array_map(function ($name) {
            return is_string($name) ? trim($name) : '';
        }, $names))));

        $files = $this->files();
        $ran = $this->ran();

        $results = [];
        $selected = [];

        foreach ($names as $name) {
            if (!preg_match('/^\d{4}_\d{2}_\d{2}_\d{6}_[A-Za-z0-9_]+$/', $name) || !isset($files[$name])) {
                $results[] = $this->result($name, 'failed', 'Migration file not found or the identifier is invalid.');
                continue;
            }

            if (array_key_exists($name, $ran)) {
                $results[] = $this->result($name, 'skipped', 'Already executed - skipped to prevent duplicate execution.');
                continue;
            }

            $selected[$name] = $files[$name];
        }

        if (empty($selected)) {
            return ['results' => $results, 'locked' => false];
        }

        if (!$this->acquireLock()) {
            foreach ($selected as $name => $file) {
                $results[] = $this->result($name, 'failed', 'Another migration run is currently in progress. Please retry shortly.');
            }

            return ['results' => $results, 'locked' => true];
        }

        try {
            // The page may have been open for a while: recheck right before running.
            $ran = $this->ran();
            $toRun = [];

            foreach ($selected as $name => $file) {
                if (array_key_exists($name, $ran)) {
                    $results[] = $this->result($name, 'skipped', 'Already executed by another process - skipped.');
                } else {
                    $toRun[$name] = $file;
                }
            }

            if (!empty($toRun)) {
                $results = array_merge($results, $this->runBatch($toRun));
            }

            $this->logExecution($results);

            return ['results' => $results, 'locked' => false];
        } finally {
            $this->releaseLock();
        }
    }

    /**
     * @param  array<string, array<string, mixed>>  $migrations
     * @return array<int, array<string, mixed>>
     */
    protected function runBatch(array $migrations): array
    {
        $paths = array_map(function ($file) {
            return 'database/migrations/' . $file['file'];
        }, $migrations);

        $output = '';
        $exceptionMessage = null;

        try {
            $exitCode = Artisan::call('migrate', [
                '--path' => $paths,
                '--force' => true,
                '--no-interaction' => true,
            ]);

            $output = trim(Artisan::output());

            if ($exitCode !== 0 && $output === '') {
                $exceptionMessage = 'The migration command exited with code ' . $exitCode . '.';
            }
        } catch (Throwable $e) {
            $exceptionMessage = $e->getMessage();
            try {
                $output = trim(Artisan::output());
            } catch (Throwable $ignored) {
                // Output buffer unavailable; the exception message is enough.
            }
        }

        $ranAfter = $this->ran();

        // Laravel sorts migration files by name before running them.
        $ordered = array_keys($migrations);
        sort($ordered);

        $failed = null;
        foreach ($ordered as $name) {
            if (!array_key_exists($name, $ranAfter)) {
                $failed = $name;
                break;
            }
        }

        $results = [];
        foreach ($ordered as $name) {
            if (array_key_exists($name, $ranAfter)) {
                $results[] = $this->result($name, 'success', 'Migration applied successfully.', $ranAfter[$name]);
            } elseif ($name === $failed) {
                $message = $exceptionMessage ?: $output;
                if (trim((string) $message) === '') {
                    $message = 'Laravel did not record this migration in the migrations table after running it.';
                }
                $results[] = $this->result($name, 'failed', $this->cleanError($message));
            } else {
                $results[] = $this->result($name, 'skipped', 'Not executed because an earlier migration in this batch failed.');
            }
        }

        return $results;
    }

    /**
     * @return array<string, mixed>
     */
    protected function result(string $name, string $status, string $message, ?int $batch = null): array
    {
        return [
            'name' => $name,
            'status' => $status,
            'message' => $message,
            'batch' => $batch,
        ];
    }

    protected function describe(string $name): string
    {
        $label = preg_replace('/^\d{4}_\d{2}_\d{2}_\d{6}_/', '', $name);

        return Str::headline($label ?: $name);
    }

    /**
     * @return array<int, string>
     */
    protected function tablesFrom(string $contents): array
    {
        preg_match_all(
            '/Schema::(?:create|table|drop|dropIfExists|rename)\(\s*[\'"]([^\'"]+)[\'"]/',
            $contents,
            $matches
        );

        $tables = array_values(array_unique($matches[1] ?? []));
        sort($tables);

        return $tables;
    }

    protected function cleanError(string $message): string
    {
        $message = str_replace(base_path(), '[project]', $message);
        $message = preg_replace('/\n\s+at\s+.*$/s', '', $message);

        return Str::limit(trim($message), 1500);
    }

    protected function acquireLock(): bool
    {
        $directory = storage_path('framework');
        if (!File::isDirectory($directory)) {
            @mkdir($directory, 0775, true);
        }

        $handle = @fopen($directory . DIRECTORY_SEPARATOR . 'sql-update.lock', 'c');

        if ($handle === false) {
            return false;
        }

        if (!flock($handle, LOCK_EX | LOCK_NB)) {
            fclose($handle);

            return false;
        }

        $this->lockHandle = $handle;

        return true;
    }

    protected function releaseLock(): void
    {
        if (is_resource($this->lockHandle)) {
            flock($this->lockHandle, LOCK_UN);
            fclose($this->lockHandle);
        }

        $this->lockHandle = null;
    }

    /**
     * @param  array<int, array<string, mixed>>  $results
     */
    protected function logExecution(array $results): void
    {
        try {
            Log::info('SQL update manager executed migrations', [
                'user_id' => optional(auth()->user())->id,
                'results' => $results,
            ]);
        } catch (Throwable $ignored) {
            // Logging must never break the execution response.
        }
    }
}
