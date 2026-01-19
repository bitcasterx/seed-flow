<?php

declare(strict_types=1);

namespace Webed\SeedFlow\Support;

use Illuminate\Support\Str;
use Webed\SeedFlow\Enums\SeedFlowEnv;

final class SeedFlowSeederDiscovery
{
    /**
     * @return list<SeedFlowSeederFile>
     */
    public function listForEnv(SeedFlowEnv $env): array
    {
        $dir = SeedFlowPaths::envDir($env);
        if (! is_dir($dir)) {
            return [];
        }

        $files = glob($dir . '/*.php') ?: [];
        $seeders = [];

        foreach ($files as $path) {
            $basename = basename($path);
            if (! Str::endsWith($basename, '.php')) {
                continue;
            }

            $seederName = Str::beforeLast($basename, '.php');

            $seeders[] = new SeedFlowSeederFile(
                env: $env,
                path: $path,
                basename: $basename,
                seederName: $seederName
            );
        }

        usort(
            $seeders,
            static fn (SeedFlowSeederFile $a, SeedFlowSeederFile $b): int => strcmp($a->basename, $b->basename)
        );

        return $seeders;
    }
}

