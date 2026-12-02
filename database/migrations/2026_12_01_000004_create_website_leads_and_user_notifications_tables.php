<?php

declare(strict_types=1);

use Application\Setting\Services\SettingService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('website_leads', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('website_id')->constrained('websites')->cascadeOnDelete();
            $table->string('page_slug', 150)->nullable();
            $table->string('customer_name', 120);
            $table->string('phone', 50)->nullable();
            $table->string('email', 150)->nullable();
            $table->text('message');
            $table->string('status', 30)->default('new');
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index(['website_id', 'created_at']);
        });

        Schema::create('user_notifications', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('type', 50)->default('info');
            $table->string('title', 200);
            $table->text('body')->nullable();
            $table->string('action_url', 500)->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'read_at', 'created_at']);
        });

        if (Schema::hasTable('system_settings')) {
            SettingService::set(
                key: 'telegram_bot_token',
                value: '',
                group: 'notifications',
                label: 'Telegram Bot Token (Thông báo đơn & lead)',
                type: 'text',
            );
            SettingService::set(
                key: 'telegram_chat_id',
                value: '',
                group: 'notifications',
                label: 'Telegram Chat ID (Nhận thông báo)',
                type: 'text',
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_notifications');
        Schema::dropIfExists('website_leads');
    }
};
