<?php

declare(strict_types=1);

namespace Webed\SeedFlow\Console\Commands;

use Illuminate\Console\Command;
use Throwable;
use Webed\SeedFlow\Console\Commands\Concerns\ResolvesSeedFlowEnv;
use Webed\SeedFlow\Enums\SeedFlowEnv;
use Webed\SeedFlow\Support\ProcessedSeederRepository;
use Webed\SeedFlow\Support\SeedFlowPaths;
use Webed\SeedFlow\Support\SeedFlowSeederFile;
use Webed\SeedFlow\Support\SeedFlowSeederRunner;

final class SeedFlowRollbackCommand extends Command
{
    use ResolvesSeedFlowEnv;

    protected $signature = 'webed:seedflow:rollback {--steps=1 : Сколько сидеров откатить (по умолчанию 1)} {--env= : dev|test|stage|prod (по умолчанию APP_ENV)}';

    protected $description = 'Откатывает последние N SeedFlow-сидеров текущей среды.';

    public function __construct(
        private readonly ProcessedSeederRepository $processed,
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

        $steps = (int) $this->option('steps');
        if ($steps < 1) {
            $this->error('Параметр --steps должен быть >= 1');

            return self::FAILURE;
        }

        try {
            $env = $this->resolveEnv($this->option('env'));
        } catch (Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $otherCount = $this->processed->otherEnvsCount($env->value);
        if ($otherCount > 0) {
            $this->error('Rollback возможен только внутри одной env.');
            $this->error("В таблице учета найдены сидеры других сред: {$otherCount} шт.");
            $this->error('Приведите таблицу webed_processed_seeders к одной среде и повторите rollback.');

            return self::FAILURE;
        }

        $rows = $this->processed->latestForEnv($env->value, $steps);
        if ($rows === []) {
            $this->info('Нечего откатывать для env=' . $env->value);

            return self::SUCCESS;
        }

        foreach ($rows as $row) {
            $seederName = $row['seeder'];
            $filePath = SeedFlowPaths::envDir($env) . '/' . $seederName . '.php';

            if (! file_exists($filePath)) {
                $this->error("Не найден файл сидера: {$filePath}");

                return self::FAILURE;
            }

            $file = new SeedFlowSeederFile(
                env: SeedFlowEnv::fromString($env->value),
                path: $filePath,
                basename: basename($filePath),
                seederName: $seederName
            );

            $this->output->write($this->formatLine($file->displayName()));

            try {
                $this->runner->runDown($file);
                $this->processed->unmarkProcessed($seederName, $env->value);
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

