<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('access_logs', function (Blueprint $table) {
            $table->id();
            $table->char('request_id', 26)->index();
            $table->string('ip_address', 45);
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('method', 10);
            $table->string('path', 255);
            $table->string('route_name', 120)->nullable();
            $table->text('query_string')->nullable();
            $table->unsignedSmallInteger('status_code');
            $table->unsignedInteger('latency_ms')->default(0);
            $table->string('user_agent', 255)->nullable();
            $table->string('referer', 255)->nullable();
            $table->string('error_class', 180)->nullable();
            $table->text('error_message')->nullable();
            $table->unsignedTinyInteger('shard_id')->default(0);
            $table->timestamp('created_at')->useCurrent();

            // Composite Indexes tối ưu cho Admin Filter
            $table->index(['created_at', 'status_code'], 'idx_created_status');
            $table->index(['ip_address', 'created_at'], 'idx_ip_created');
            $table->index(['path', 'created_at'], 'idx_path_created');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('access_logs');
    }
};
