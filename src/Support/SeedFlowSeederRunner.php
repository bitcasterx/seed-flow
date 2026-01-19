<?php

declare(strict_types=1);

namespace Webed\SeedFlow\Support;

use Illuminate\Contracts\Container\Container;

final class SeedFlowSeederRunner
{
    public function __construct(
        private readonly Container $container,
        private readonly SeedFlowSeederClassResolver $classResolver
    ) {
    }

    public function runUp(SeedFlowSeederFile $file): void
    {
        $instance = $this->makeInstance($file);

        $instance->up();
    }

    public function runDown(SeedFlowSeederFile $file): void
    {
        $instance = $this->makeInstance($file);

        $instance->down();
    }

    private function makeInstance(SeedFlowSeederFile $file): object
    {
        require_once $file->path;

        $class = $this->classResolver->resolve($file->env, $file->seederName);

        return $this->container->make($class);
    }
}

