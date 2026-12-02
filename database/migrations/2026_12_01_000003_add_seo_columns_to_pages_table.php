<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table): void {
            $table->string('meta_title', 255)->nullable()->after('is_home');
            $table->string('meta_description', 500)->nullable()->after('meta_title');
            $table->string('og_image_url', 600)->nullable()->after('meta_description');
            $table->boolean('noindex')->default(false)->after('og_image_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table): void {
            $table->dropColumn(['meta_title', 'meta_description', 'og_image_url', 'noindex']);
        });
    }
};
