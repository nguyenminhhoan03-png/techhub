<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $demoUrls = [
            'valenzo-menswear-thoi-trang-nam-cao-cap' => 'https://valenzo.muabanwebsite.io.vn',
            'nha-khoa-aura-dat-lich-kham-chuan-y-khoa' => 'https://aura.muabanwebsite.io.vn',
            'azure-voyage-dat-du-thuyen-resort-5-sao' => 'https://azure.muabanwebsite.io.vn',
        ];

        foreach ($demoUrls as $slug => $url) {
            DB::table('showcase_products')
                ->where('slug', $slug)
                ->update([
                    'demo_url'   => $url,
                    'updated_at' => now(),
                ]);

            Cache::forget("showcase:detail:{$slug}");
        }
    }

    public function down(): void
    {
        // Keep live demo URLs intact on rollback
    }
};
