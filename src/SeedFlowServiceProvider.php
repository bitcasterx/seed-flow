<?php

declare(strict_types=1);

namespace Webed\SeedFlow;

use Illuminate\Support\ServiceProvider;
use Webed\SeedFlow\Console\Commands\SeedFlowInstallCommand;
use Webed\SeedFlow\Console\Commands\SeedFlowMakeCommand;
use Webed\SeedFlow\Console\Commands\SeedFlowMigrateCommand;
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
        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->commands([
            SeedFlowMigrateCommand::class,
            SeedFlowMakeCommand::class,
            SeedFlowSeedCommand::class,
            SeedFlowRollbackCommand::class,
            SeedFlowInstallCommand::class,
        ]);
    }
}

