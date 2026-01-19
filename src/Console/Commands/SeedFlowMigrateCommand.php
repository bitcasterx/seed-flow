<?php

declare(strict_types=1);

namespace Webed\SeedFlow\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Webed\SeedFlow\Support\ProcessedSeederRepository;

final class SeedFlowMigrateCommand extends Command
{
    protected $signature = 'webed:seedflow:migrate';

    protected $description = 'Создает таблицу webed_processed_seeders для учета выполненных SeedFlow-сидеров.';

    public function handle(): int
    {
        if (Schema::hasTable(ProcessedSeederRepository::TABLE)) {
            $this->info('Table already exists: ' . ProcessedSeederRepository::TABLE);

            return self::SUCCESS;
        }

        Schema::create(ProcessedSeederRepository::TABLE, static function (Blueprint $table): void {
            $table->id();
            $table->string('seeder');
            $table->string('env');
            $table->timestamp('processed_at');
            $table->unique(['seeder', 'env']);
            $table->index(['env', 'processed_at']);
        });

        $this->info('Created table: ' . ProcessedSeederRepository::TABLE);

        return self::SUCCESS;
    }
}

