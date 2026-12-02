<?php

declare(strict_types=1);

use Database\Seeders\ShowcaseProductSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('showcase_products')) {
            (new ShowcaseProductSeeder())->run();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Idempotent data sync; no destructive rollback needed.
    }
};
