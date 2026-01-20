<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('webed_processed_seeders', static function (Blueprint $table): void {
            $table->id();
            $table->string('seeder');
            $table->string('env');
            $table->timestamp('processed_at');
            $table->unique(['seeder', 'env']);
            $table->index(['env', 'processed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('webed_processed_seeders');
    }
};

