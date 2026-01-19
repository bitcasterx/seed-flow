<?php

declare(strict_types=1);

namespace Webed\SeedFlow\Console\Commands;

use Illuminate\Console\Command;
use Throwable;
use Webed\SeedFlow\Console\Commands\Concerns\ResolvesSeedFlowEnv;
use Webed\SeedFlow\Support\ProcessedSeederRepository;
use Webed\SeedFlow\Support\SeedFlowSeederDiscovery;
use Webed\SeedFlow\Support\SeedFlowSeederRunner;

final class SeedFlowSeedCommand extends Command
{
    use ResolvesSeedFlowEnv;

    protected $signature = 'webed:seedflow:seed {--env= : dev|test|stage|prod (по умолчанию APP_ENV)}';

    protected $description = 'Запускает SeedFlow-сидеры в строгом порядке и учитывает уже выполненные.';

    public function __construct(
        private readonly ProcessedSeederRepository $processed,
        private readonly SeedFlowSeederDiscovery $discovery,
        private readonly SeedFlowSeederRunner $runner
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        if (! $this->processed->tableExists()) {
            $this->error('Не найдена таблица учета: ' . ProcessedSeederRepository::TABLE . '. Выполните webed:seedflow:migrate');

            return self::FAILURE;
        }

        try {
            $env = $this->resolveEnv($this->option('env'));
        } catch (Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $files = $this->discovery->listForEnv($env);
        if ($files === []) {
            $this->info('Нет сидеров для env=' . $env->value);

            return self::SUCCESS;
        }

        foreach ($files as $file) {
            if ($this->processed->isProcessed($file->seederName, $env->value)) {
                continue;
            }

            $this->output->write($this->formatLine($file->displayName()));

            try {
                $this->runner->runUp($file);
                $this->processed->markProcessed($file->seederName, $env->value);
            } catch (Throwable $e) {
                $this->output->writeln('fail');
                $this->error($e->getMessage());

                return self::FAILURE;
            }

            $this->output->writeln('ok');
        }

        return self::SUCCESS;
    }

    private function formatLine(string $name): string
    {
        $name = str_pad($name, 55, ' ');

        return $name . ' ..... ';
    }
}

