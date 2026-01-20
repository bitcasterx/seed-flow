<?php

declare(strict_types=1);

namespace Webed\SeedFlow;

use Illuminate\Support\ServiceProvider;
use Webed\SeedFlow\Console\Commands\SeedFlowMakeCommand;
use Webed\SeedFlow\Console\Commands\SeedFlowRollbackCommand;
use Webed\SeedFlow\Console\Commands\SeedFlowSeedCommand;

final class SeedFlowServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->commands([
            SeedFlowMakeCommand::class,
            SeedFlowSeedCommand::class,
            SeedFlowRollbackCommand::class,
        ]);
    }
}

