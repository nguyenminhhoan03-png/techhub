<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('access_logs', function (Blueprint $table): void {
            if (! Schema::hasColumn('access_logs', 'country_code')) {
                $table->char('country_code', 2)->nullable()->after('ip_address');
                $table->index(['country_code', 'created_at'], 'idx_country_created');
            }
        });
    }

    public function down(): void
    {
        Schema::table('access_logs', function (Blueprint $table): void {
            if (Schema::hasColumn('access_logs', 'country_code')) {
                $table->dropIndex('idx_country_created');
                $table->dropColumn('country_code');
            }
        });
    }
};
