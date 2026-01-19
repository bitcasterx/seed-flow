<?php

declare(strict_types=1);

namespace Webed\SeedFlow\Console\Commands;

use Illuminate\Console\Command;
use InvalidArgumentException;
use Webed\SeedFlow\Enums\SeedFlowEnv;
use Webed\SeedFlow\Support\SeedFlowPaths;
use Webed\SeedFlow\Support\SeedFlowSeederClassResolver;

final class SeedFlowInstallCommand extends Command
{
    protected $signature = 'webed:seedflow:install';

    protected $description = 'Создает структуру database/seeders/SeedFlow/* и добавляет your_first_seeder в каждую среду.';

    public function __construct(
        private readonly SeedFlowSeederClassResolver $classResolver
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        SeedFlowPaths::ensureEnvDirs();

        $stub = $this->readStub();

        foreach (SeedFlowEnv::cases() as $env) {
            $dir = SeedFlowPaths::envDir($env);
            $path = $dir . '/your_first_seeder.php';

            if (file_exists($path)) {
                $this->line("Уже существует: {$path}");
                continue;
            }

            $seederName = 'your_first_seeder';
            [$namespace, $class] = $this->splitFqcn($this->classResolver->resolve($env, $seederName));

            $content = str_replace(
                ['{{ namespace }}', '{{ class }}'],
                [$namespace, $class],
                $stub
            );

            file_put_contents($path, $content);

            $this->info("Создан: {$path}");
        }

        return self::SUCCESS;
    }

    private function readStub(): string
    {
        $path = __DIR__ . '/../stubs/seedflow_seeder.stub';
        $content = file_get_contents($path);

        if ($content === false) {
            throw new InvalidArgumentException("Cannot read stub: {$path}");
        }

        return $content;
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function splitFqcn(string $fqcn): array
    {
        $pos = strrpos($fqcn, '\\');
        if ($pos === false) {
            throw new InvalidArgumentException("Invalid FQCN: {$fqcn}");
        }

        $namespace = substr($fqcn, 0, $pos);
        $class = substr($fqcn, $pos + 1);

        return [$namespace, $class];
    }
}

