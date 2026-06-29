<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;

class DatabaseBackup
{
    /**
     * @param  array<string, mixed>  $config
     * @return array{ok: bool, method: string|null}
     */
    public static function create(array $config, string $path): array
    {
        if (self::viaMysqldump($config, $path)) {
            return ['ok' => true, 'method' => 'mysqldump'];
        }

        if (self::viaDocker($config, $path)) {
            return ['ok' => true, 'method' => 'docker'];
        }

        if (self::viaPhp($config, $path)) {
            return ['ok' => true, 'method' => 'php'];
        }

        return ['ok' => false, 'method' => null];
    }

    /**
     * @param  array<string, mixed>  $config
     */
    public static function viaMysqldump(array $config, string $path): bool
    {
        $binary = self::resolveMysqldumpBinary();

        if (! $binary) {
            return false;
        }

        $password = $config['password'] ?? '';

        $command = [
            $binary,
            '--host='.$config['host'],
            '--port='.(string) ($config['port'] ?? 3306),
            '--user='.$config['username'],
            '--single-transaction',
            '--routines',
            '--triggers',
            $config['database'],
        ];

        if ($password !== '') {
            array_splice($command, 4, 0, ['--password='.$password]);
        }

        $result = Process::timeout(600)->run($command);

        if (! $result->successful()) {
            return false;
        }

        File::put($path, $result->output());

        return true;
    }

    /**
     * @param  array<string, mixed>  $config
     */
    public static function viaDocker(array $config, string $path): bool
    {
        if (! config('imobplus.backup_docker', true)) {
            return false;
        }

        $compose = self::resolveDockerComposeBinary();

        if (! $compose) {
            return false;
        }

        $service = config('imobplus.backup_docker_service', 'mysql');
        $password = escapeshellarg((string) ($config['password'] ?? ''));
        $database = escapeshellarg((string) $config['database']);
        $user = escapeshellarg((string) $config['username']);

        $dump = sprintf(
            'mysqldump -u%s -p%s --single-transaction --routines --triggers %s',
            $user,
            $password,
            $database,
        );

        $composeFile = base_path('docker-compose.yml');

        if (! File::exists($composeFile)) {
            return false;
        }

        $command = sprintf(
            '%s -f %s exec -T %s sh -c %s',
            $compose,
            escapeshellarg($composeFile),
            escapeshellarg($service),
            escapeshellarg($dump),
        );

        $result = Process::timeout(600)->run($command);

        if (! $result->successful()) {
            return false;
        }

        File::put($path, $result->output());

        return true;
    }

    /**
     * @param  array<string, mixed>  $config
     */
    public static function viaPhp(array $config, string $path): bool
    {
        if (($config['driver'] ?? '') === 'sqlite') {
            return self::viaSqlite($config, $path);
        }

        $database = $config['database'];
        $key = 'Tables_in_'.$database;

        $tables = collect(DB::select('SHOW TABLES'))
            ->map(fn ($row) => (array) $row)
            ->map(fn (array $row) => $row[$key] ?? reset($row))
            ->filter()
            ->values();

        if ($tables->isEmpty()) {
            return false;
        }

        $handle = fopen($path, 'w');

        if ($handle === false) {
            return false;
        }

        fwrite($handle, "-- Imob+ backup (PHP)\n");
        fwrite($handle, 'SET FOREIGN_KEY_CHECKS=0;'."\n\n");

        foreach ($tables as $table) {
            $create = DB::selectOne('SHOW CREATE TABLE `'.str_replace('`', '``', $table).'`');
            $createSql = $create->{'Create Table'} ?? null;

            if (! $createSql) {
                continue;
            }

            fwrite($handle, "DROP TABLE IF EXISTS `{$table}`;\n");
            fwrite($handle, $createSql.";\n\n");

            DB::table($table)->orderBy(DB::raw('1'))->lazy(200)->each(function ($row) use ($handle, $table) {
                $values = collect((array) $row)->map(function ($value) {
                    if ($value === null) {
                        return 'NULL';
                    }

                    if (is_bool($value)) {
                        return $value ? '1' : '0';
                    }

                    if (is_int($value) || is_float($value)) {
                        return (string) $value;
                    }

                    return "'".str_replace(["\\", "'"], ["\\\\", "\\'"], (string) $value)."'";
                });

                $columns = $values->keys()->map(fn ($c) => '`'.$c.'`')->implode(', ');
                $sqlValues = $values->values()->implode(', ');

                fwrite($handle, "INSERT INTO `{$table}` ({$columns}) VALUES ({$sqlValues});\n");
            });

            fwrite($handle, "\n");
        }

        fwrite($handle, "SET FOREIGN_KEY_CHECKS=1;\n");
        fclose($handle);

        return true;
    }

    /**
     * @param  array<string, mixed>  $config
     */
    private static function viaSqlite(array $config, string $path): bool
    {
        $tables = collect(DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'"))
            ->pluck('name');

        if ($tables->isEmpty()) {
            return false;
        }

        $handle = fopen($path, 'w');

        if ($handle === false) {
            return false;
        }

        fwrite($handle, "-- Imob+ backup (SQLite)\n");

        foreach ($tables as $table) {
            $create = DB::selectOne('SELECT sql FROM sqlite_master WHERE type = ? AND name = ?', ['table', $table]);
            $createSql = $create->sql ?? null;

            if (! $createSql) {
                continue;
            }

            fwrite($handle, "DROP TABLE IF EXISTS \"{$table}\";\n");
            fwrite($handle, $createSql.";\n\n");

            DB::table($table)->orderBy(DB::raw('1'))->lazy(200)->each(function ($row) use ($handle, $table) {
                $values = collect((array) $row)->map(function ($value) {
                    if ($value === null) {
                        return 'NULL';
                    }

                    if (is_int($value) || is_float($value)) {
                        return (string) $value;
                    }

                    return "'".str_replace("'", "''", (string) $value)."'";
                });

                $columns = $values->keys()->map(fn ($c) => '"'.$c.'"')->implode(', ');
                $sqlValues = $values->values()->implode(', ');

                fwrite($handle, "INSERT INTO \"{$table}\" ({$columns}) VALUES ({$sqlValues});\n");
            });

            fwrite($handle, "\n");
        }

        fclose($handle);

        return true;
    }

    public static function resolveMysqldumpBinary(): ?string
    {
        $configured = config('imobplus.mysqldump_path');

        if (is_string($configured) && $configured !== '' && File::exists($configured)) {
            return $configured;
        }

        $which = PHP_OS_FAMILY === 'Windows' ? 'where mysqldump' : 'which mysqldump';
        $result = Process::run($which);

        if ($result->successful()) {
            $line = trim(strtok($result->output(), PHP_EOL));

            if ($line !== '' && File::exists($line)) {
                return $line;
            }
        }

        if (PHP_OS_FAMILY === 'Windows') {
            foreach (self::windowsMysqlDumpCandidates() as $candidate) {
                if (File::exists($candidate)) {
                    return $candidate;
                }
            }
        }

        return null;
    }

    /**
     * @return list<string>
     */
    private static function windowsMysqlDumpCandidates(): array
    {
        $candidates = [];

        foreach (['C:\\Program Files\\MySQL', 'C:\\Program Files (x86)\\MySQL'] as $base) {
            if (! is_dir($base)) {
                continue;
            }

            foreach (glob($base.DIRECTORY_SEPARATOR.'*'.DIRECTORY_SEPARATOR.'bin'.DIRECTORY_SEPARATOR.'mysqldump.exe') ?: [] as $path) {
                $candidates[] = $path;
            }
        }

        foreach (['C:\\xampp\\mysql\\bin\\mysqldump.exe', 'C:\\laragon\\bin\\mysql\\mysql-8.0.30-winx64\\bin\\mysqldump.exe'] as $path) {
            $candidates[] = $path;
        }

        return $candidates;
    }

    public static function resolveDockerComposeBinary(): ?string
    {
        foreach (['docker compose', 'docker-compose'] as $binary) {
            $result = Process::run($binary.' version');

            if ($result->successful()) {
                return $binary;
            }
        }

        return null;
    }
}
