<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('landing_pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('headline');
            $table->text('subheadline')->nullable();
            $table->string('product_name');
            $table->decimal('price', 12, 2);
            $table->decimal('compare_price', 12, 2)->nullable();
            $table->string('image');
            $table->string('video_url')->nullable();
            $table->string('button_text', 60)->default('Order Now');
            $table->string('benefits_title')->nullable();
            $table->json('benefits')->nullable();
            $table->text('description')->nullable();
            $table->string('certificate_title')->nullable();
            $table->text('certificate_text')->nullable();
            $table->string('certificate_image')->nullable();
            $table->json('reviews')->nullable();
            $table->json('faqs')->nullable();
            $table->decimal('delivery_inside', 10, 2)->default(70);
            $table->decimal('delivery_outside', 10, 2)->default(150);
            $table->string('phone', 30)->nullable();
            $table->string('whatsapp', 30)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('landing_orders', function (Blueprint $table) {
            $table->id();
            $table->string('number', 20)->nullable()->unique();
            $table->foreignId('landing_page_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('phone', 20);
            $table->text('address');
            $table->string('zone', 20);
            $table->unsignedSmallInteger('quantity')->default(1);
            $table->decimal('unit_price', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->decimal('delivery_fee', 10, 2)->default(0);
            $table->decimal('total', 12, 2);
            $table->string('note')->nullable();
            $table->string('status', 20)->default('pending');
            $table->string('ip', 45)->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('phone');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_orders');
        Schema::dropIfExists('landing_pages');
    }
};
