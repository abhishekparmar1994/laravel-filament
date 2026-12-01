<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('name_en');
            $table->string('name_local')->nullable();
            $table->string('slug')->unique();
            $table->string('sku', 64)->nullable()->unique();
            $table->text('short_description')->nullable();
            $table->string('freshness_note')->default('Farm fresh hand-picked daily');
            $table->string('image_url')->nullable();
            $table->string('unit', 20)->default('kg');
            $table->decimal('base_price_per_kg', 10, 2)->default(0);
            $table->decimal('yesterday_price_per_kg', 10, 2)->default(0);
            $table->decimal('opening_stock', 10, 2)->default(0);
            $table->decimal('current_stock', 10, 2)->default(0);
            $table->decimal('low_stock_threshold', 10, 2)->default(5);
            $table->boolean('allow_out_of_stock_order')->default(false);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['category_id', 'is_active']);
            $table->index(['is_featured', 'is_active']);
            $table->index('name_en');
            $table->index('name_local');
            $table->index('current_stock');
            $table->index('deleted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
