<?php

declare(strict_types=1);

namespace Webed\SeedFlow\Support;

use Webed\SeedFlow\Enums\SeedFlowEnv;

final class SeedFlowPaths
{
    public const ROOT_RELATIVE = 'database/seeders/SeedFlow';

    public static function root(): string
    {
        return base_path(self::ROOT_RELATIVE);
    }

    public static function envDir(SeedFlowEnv $env): string
    {
        return base_path(self::ROOT_RELATIVE . '/' . $env->value);
    }

    public static function ensureEnvDirs(): void
    {
        foreach (SeedFlowEnv::cases() as $env) {
            $dir = self::envDir($env);
            if (! is_dir($dir)) {
                mkdir($dir, 0775, true);
            }
        }
    }
}

