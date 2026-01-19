<?php

declare(strict_types=1);

namespace Webed\SeedFlow\Support;

use Illuminate\Support\Str;
use Webed\SeedFlow\Enums\SeedFlowEnv;

final class SeedFlowSeederClassResolver
{
    public function resolve(SeedFlowEnv $env, string $seederName): string
    {
        $envNamespace = Str::studly($env->value);

        $timestamp = null;
        $namePart = $seederName;

        if (preg_match('/^(\d{4}_\d{2}_\d{2}_\d{6})_(.+)$/', $seederName, $m) === 1) {
            $timestamp = str_replace('_', '', $m[1]);
            $namePart = $m[2];
        }

        $studlyName = Str::studly($namePart);
        $class = 'SeedFlow' . $envNamespace . $studlyName;

        if ($timestamp !== null) {
            $class .= $timestamp;
        }

        return "Database\\Seeders\\SeedFlow\\{$envNamespace}\\{$class}";
    }
}

