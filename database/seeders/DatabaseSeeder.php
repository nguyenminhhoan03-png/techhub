<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminAndSettingsSeeder::class,
            ToolSeeder::class,
            DeveloperSuiteToolsSeeder::class,
            ProxyCheckerToolSeeder::class,
            GameSeeder::class,
            HardwareAndArticleSeeder::class,
            DigitalDealSeeder::class,
            ShowcaseProductSeeder::class,
            WebsiteBuilderSeeder::class,
        ]);
    }
}
