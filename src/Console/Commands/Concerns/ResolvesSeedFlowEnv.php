<?php

declare(strict_types=1);

namespace Webed\SeedFlow\Console\Commands\Concerns;

use Webed\SeedFlow\Enums\SeedFlowEnv;

trait ResolvesSeedFlowEnv
{
    protected function resolveEnv(?string $value): SeedFlowEnv
    {
        $value = $value ?? (string) app()->environment();

        return SeedFlowEnv::fromString($value);
    }
}

