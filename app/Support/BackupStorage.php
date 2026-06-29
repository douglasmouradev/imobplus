<?php

namespace App\Support;

use App\Models\BackupLog;
use App\Notifications\BackupFailedNotification;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

class BackupStorage
{
    public static function uploadToRemote(string $localPath, string $filename): ?string
    {
        $disk = config('imobplus.backup_disk');

        if (! $disk || $disk === 'local') {
            return null;
        }

        $remotePath = 'backups/'.now()->format('Y/m').'/'.$filename;

        Storage::disk($disk)->put($remotePath, File::get($localPath));

        return $remotePath;
    }

    public static function pruneLocal(int $keepDays): int
    {
        $dir = storage_path('app/backups');

        if (! is_dir($dir)) {
            return 0;
        }

        $removed = 0;
        $cutoff = now()->subDays($keepDays)->getTimestamp();

        foreach (File::files($dir) as $file) {
            if ($file->getMTime() < $cutoff) {
                File::delete($file->getPathname());
                $removed++;
            }
        }

        return $removed;
    }

    public static function logSuccess(string $filename, string $method, string $path, ?string $remotePath = null): void
    {
        BackupLog::query()->create([
            'filename' => $filename,
            'method' => $method,
            'size_bytes' => File::size($path),
            'disk' => $remotePath ? config('imobplus.backup_disk', 'local') : 'local',
            'remote_path' => $remotePath,
            'sucesso' => true,
        ]);
    }

    public static function logFailure(string $filename, string $erro): void
    {
        BackupLog::query()->create([
            'filename' => $filename,
            'method' => 'none',
            'sucesso' => false,
            'erro' => $erro,
        ]);

        $email = config('imobplus.backup_alert_email');

        if ($email) {
            Notification::route('mail', $email)
                ->notify(new BackupFailedNotification($filename, $erro));
        }
    }
}
