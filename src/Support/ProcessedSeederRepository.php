<?php

declare(strict_types=1);

namespace Webed\SeedFlow\Support;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

final class ProcessedSeederRepository
{
    public const TABLE = 'webed_processed_seeders';

    public function tableExists(): bool
    {
        return DB::getSchemaBuilder()->hasTable(self::TABLE);
    }

    public function isProcessed(string $seederName, string $env): bool
    {
        return DB::table(self::TABLE)
            ->where('seeder', $seederName)
            ->where('env', $env)
            ->exists();
    }

    public function markProcessed(string $seederName, string $env): void
    {
        DB::table(self::TABLE)->insert([
            'seeder' => $seederName,
            'env' => $env,
            'processed_at' => CarbonImmutable::now(),
        ]);
    }

    public function unmarkProcessed(string $seederName, string $env): void
    {
        DB::table(self::TABLE)
            ->where('seeder', $seederName)
            ->where('env', $env)
            ->delete();
    }

    public function otherEnvsCount(string $env): int
    {
        return (int) DB::table(self::TABLE)
            ->where('env', '!=', $env)
            ->count();
    }

    /**
     * @return list<array{seeder: string, env: string, processed_at: string}>
     */
    public function latestForEnv(string $env, int $steps): array
    {
        $rows = DB::table(self::TABLE)
            ->select(['seeder', 'env', 'processed_at'])
            ->where('env', $env)
            ->orderByDesc('processed_at')
            ->orderByDesc('id')
            ->limit($steps)
            ->get();

        return $rows->map(static fn ($r): array => [
            'seeder' => (string) $r->seeder,
            'env' => (string) $r->env,
            'processed_at' => (string) $r->processed_at,
        ])->all();
    }
}

