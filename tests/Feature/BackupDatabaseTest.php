<?php

namespace Tests\Feature;

use App\Support\DatabaseBackup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class BackupDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_backup_via_php_on_sqlite(): void
    {
        $path = storage_path('app/backups/test-backup.sql');
        File::ensureDirectoryExists(dirname($path));

        $config = config('database.connections.'.config('database.default'));

        $this->assertTrue(DatabaseBackup::viaPhp($config, $path));
        $this->assertFileExists($path);
        $this->assertStringContainsString('CREATE TABLE', File::get($path));

        File::delete($path);
    }

    public function test_imob_backup_command_succeeds(): void
    {
        $this->artisan('imob:backup', ['--path' => storage_path('app/backups/test-cli')])
            ->assertSuccessful();
    }
}
