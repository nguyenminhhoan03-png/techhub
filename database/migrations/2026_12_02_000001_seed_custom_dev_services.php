<?php

declare(strict_types=1);

use Database\Seeders\ShowcaseProductSeeder;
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
            (new ShowcaseProductSeeder())->run();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('showcase_products')) {
            ShowcaseProduct::query()
                ->whereIn('slug', [
                    'nhan-thiet-ke-lap-trinh-website-tool-theo-yeu-cau',
                    'tu-van-ky-thuat-xay-dung-du-an-mau-do-an-cntt',
                ])
                ->forceDelete();
        }
    }
};
