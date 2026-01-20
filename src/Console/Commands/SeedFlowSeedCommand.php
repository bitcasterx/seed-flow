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

    protected $signature = 'webed:seedflow:seed {--env= : dev|test|stage|prod (по умолчанию APP_ENV)} {--force : Разрешить выполнение если найдены сидеры другой среды (например, после импорта базы)}';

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
            $this->error('Не найдена таблица учета: ' . ProcessedSeederRepository::TABLE . '. Выполните php artisan migrate');

            return self::FAILURE;
        }

        try {
            $env = $this->resolveEnv($this->option('env'));
        } catch (Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $otherCount = $this->processed->otherEnvsCount($env->value);
        if ($otherCount > 0 && ! (bool) $this->option('force')) {
            $this->warn(str_repeat('!', 72));
            $this->warn('ВНИМАНИЕ: В таблице учета найдены сидеры, выполненные в ДРУГОЙ среде.');
            $this->warn("Количество записей других env: {$otherCount}");
            $this->warn('Это может означать, что база была импортирована/перенесена.');
            $this->warn('По умолчанию SeedFlow НЕ запускает сидирование в такой ситуации.');
            $this->warn('Если вы уверены, запустите повторно с флагом: --force');
            $this->warn(str_repeat('!', 72));
            $this->newLine();

            return self::FAILURE;
        }

        if ($otherCount > 0 && (bool) $this->option('force')) {
            $this->warn(str_repeat('!', 72));
            $this->warn('ВНИМАНИЕ: Обнаружены сидеры другой env в таблице учета. Продолжаю из-за --force.');
            $this->warn("Количество записей других env: {$otherCount}");
            $this->warn(str_repeat('!', 72));
            $this->newLine();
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

