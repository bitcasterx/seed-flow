<?php

declare(strict_types=1);

namespace Webed\SeedFlow\Support;

use Webed\SeedFlow\Enums\SeedFlowEnv;

final class SeedFlowSeederFile
{
    public function __construct(
        public readonly SeedFlowEnv $env,
        public readonly string $path,
        public readonly string $basename,
        public readonly string $seederName
    ) {
    }

    public function displayName(): string
    {
        return $this->seederName;
    }
}

