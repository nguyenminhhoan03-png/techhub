<?php

declare(strict_types=1);

use Domain\Showcase\Entities\ShowcaseProduct;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('showcase_products')) {
            ShowcaseProduct::query()
                ->where('slug', 'website-ban-hang-thoi-trang-novawear')
                ->forceDelete();

            ShowcaseProduct::query()
                ->where('slug', 'thiet-ke-website-ban-hang-doanh-nghiep-laravel')
                ->update(['sort_order' => 1]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Intentional cleanup migration.
    }
};
