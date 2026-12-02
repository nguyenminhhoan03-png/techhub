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
        Schema::create('showcase_products', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 150)->unique();
            $table->string('name', 255);
            $table->string('product_type', 40)->default('website_template');
            $table->string('category', 80)->default('Website');
            $table->string('badge_text', 50)->nullable();
            $table->json('tech_stack')->nullable();
            $table->decimal('price_from', 14, 0)->default(0);
            $table->string('pricing_note', 150)->nullable();
            $table->string('demo_url', 600)->nullable();
            $table->string('video_url', 600)->nullable();
            $table->string('thumbnail_url', 600)->nullable();
            $table->json('packages')->nullable();
            $table->json('features')->nullable();
            $table->text('license_terms')->nullable();
            $table->text('compliance_notice')->nullable();
            $table->text('summary')->nullable();
            $table->longText('description_markdown')->nullable();
            $table->string('zalo_contact', 50)->nullable()->default('0866655803');
            $table->string('telegram_contact', 100)->nullable()->default('https://t.me/hoannm');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->string('meta_title', 255)->nullable();
            $table->string('meta_description', 500)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['product_type', 'is_active', 'sort_order']);
            $table->index(['is_featured', 'is_active']);
        });

        Schema::create('product_inquiries', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('showcase_product_id')->nullable()->constrained('showcase_products')->nullOnDelete();
            $table->string('product_name', 255)->nullable();
            $table->string('selected_package', 255)->nullable();
            $table->string('customer_name', 120);
            $table->string('contact_channel', 30)->default('zalo');
            $table->string('contact_value', 150);
            $table->string('budget_range', 100)->nullable();
            $table->text('message');
            $table->string('status', 30)->default('new');
            $table->text('admin_note')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_inquiries');
        Schema::dropIfExists('showcase_products');
    }
};
