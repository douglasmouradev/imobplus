<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Redis;

class HealthController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $checks = [
            'database' => $this->checkDatabase(),
            'cache' => $this->checkCache(),
            'queue' => $this->checkQueue(),
            'storage' => $this->checkStorage(),
        ];

        $healthy = collect($checks)->every(fn (array $check) => $check['ok']);

        return response()->json([
            'status' => $healthy ? 'ok' : 'degraded',
            'checks' => $checks,
            'timestamp' => now()->toIso8601String(),
        ], $healthy ? 200 : 503);
    }

    /**
     * @return array{ok: bool, message: string}
     */
    private function checkDatabase(): array
    {
        try {
            DB::connection()->getPdo();

            return ['ok' => true, 'message' => 'connected'];
        } catch (\Throwable $e) {
            return ['ok' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * @return array{ok: bool, message: string}
     */
    private function checkCache(): array
    {
        try {
            Cache::store()->put('health_check', 'ok', 10);
            $value = Cache::store()->get('health_check');

            return ['ok' => $value === 'ok', 'message' => config('cache.default')];
        } catch (\Throwable $e) {
            return ['ok' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * @return array{ok: bool, message: string}
     */
    private function checkQueue(): array
    {
        try {
            $connection = config('queue.default');

            if ($connection === 'redis') {
                Redis::connection()->ping();

                return ['ok' => true, 'message' => 'redis'];
            }

            if ($connection === 'database') {
                DB::table('jobs')->limit(1)->count();

                return ['ok' => true, 'message' => 'database'];
            }

            Queue::connection()->size('default');

            return ['ok' => true, 'message' => $connection];
        } catch (\Throwable $e) {
            return ['ok' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * @return array{ok: bool, message: string}
     */
    private function checkStorage(): array
    {
        try {
            $disk = \App\Support\MediaStorage::disk();
            $disk->put('_health_check', 'ok');
            $ok = $disk->get('_health_check') === 'ok';
            $disk->delete('_health_check');

            return ['ok' => $ok, 'message' => \App\Support\MediaStorage::diskName()];
        } catch (\Throwable $e) {
            return ['ok' => false, 'message' => $e->getMessage()];
        }
    }
}
