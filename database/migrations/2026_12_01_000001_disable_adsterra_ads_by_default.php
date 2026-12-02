<?php

declare(strict_types=1);

use Application\Setting\Services\SettingService;
use Domain\Ad\Entities\Advertisement;
use Domain\Setting\Entities\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('system_settings')) {
            SettingService::set(
                key: 'adsterra_social_bar_enabled',
                value: '0',
                group: 'ads',
                label: 'Trạng Thái Hiển Thị Social Bar',
                type: 'boolean',
            );

            Setting::query()->where('key', 'adsterra_social_bar_enabled')->update([
                'description' => 'Mặc định tắt để giữ website sạch sẽ, không hiển thị popup/banner quảng cáo bên thứ ba.',
            ]);
        }

        if (Schema::hasTable('advertisements')) {
            Advertisement::query()
                ->where('name', 'like', 'Adsterra%')
                ->update(['is_active' => false]);
        }

        Cache::flush();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('system_settings')) {
            SettingService::set(
                key: 'adsterra_social_bar_enabled',
                value: '1',
                group: 'ads',
                label: 'Trạng Thái Hiển Thị Social Bar',
                type: 'boolean',
            );
        }

        if (Schema::hasTable('advertisements')) {
            Advertisement::query()
                ->where('name', 'like', 'Adsterra%')
                ->update(['is_active' => true]);
        }

        Cache::flush();
    }
};
