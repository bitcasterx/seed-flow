<?php

declare(strict_types=1);

namespace Webed\SeedFlow\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Webed\SeedFlow\Enums\SeedFlowEnv;
use Webed\SeedFlow\Support\SeedFlowPaths;
use Webed\SeedFlow\Support\SeedFlowSeederClassResolver;

final class SeedFlowMakeCommand extends Command
{
    protected $signature = 'webed:seedflow:make {name : Имя сидера (например create_roles_seeder)} {--env= : dev|test|stage|prod (можно несколько, через запятую/пробел)}';

    protected $description = 'Создает новый SeedFlow-сидер (как миграция) в database/seeders/SeedFlow/{env}/';

    public function __construct(
        private readonly SeedFlowSeederClassResolver $classResolver
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $envs = SeedFlowEnv::parseMany($this->option('env'));
        if ($envs === []) {
            $this->error('Параметр --env обязателен (dev|test|stage|prod).');

            return self::FAILURE;
        }

        $name = (string) $this->argument('name');
        $name = Str::snake(Str::studly($name));
        if ($name === '') {
            throw new InvalidArgumentException('Seeder name is empty.');
        }

        $timestamp = now()->format('Y_m_d_His');
        $filename = "{$timestamp}_{$name}.php";
        $seederName = Str::beforeLast($filename, '.php');

        $stub = $this->readStub();

        foreach ($envs as $env) {
            $dir = SeedFlowPaths::envDir($env);
            if (! is_dir($dir)) {
                mkdir($dir, 0775, true);
            }

            $path = $dir . '/' . $filename;
            if (file_exists($path)) {
                $this->warn("Файл уже существует: {$path}");
                continue;
            }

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

