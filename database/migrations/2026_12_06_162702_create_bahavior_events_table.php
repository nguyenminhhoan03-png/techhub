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
        Schema::create('behavior_events', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address', 45);
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('event_type', 50);
            $table->string('target_slug', 150)->nullable();
            $table->string('keyword', 150)->nullable();
            $table->json('metadata')->nullable();
            $table->unsignedTinyInteger('shard_id')->default(0);
            $table->timestamp('created_at')->useCurrent();

            $table->index(['event_type', 'created_at'], 'idx_event_created');
            $table->index(['ip_address', 'created_at'], 'idx_beh_ip_created');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('behavior_events');
    }
};
