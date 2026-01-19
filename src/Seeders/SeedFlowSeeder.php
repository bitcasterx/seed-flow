<?php

declare(strict_types=1);

namespace Webed\SeedFlow\Seeders;

abstract class SeedFlowSeeder
{
    abstract public function up(): void;

    public function down(): void
    {
        //
    }
}

