<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_weight_options', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('weight_label', 50);
            $table->decimal('weight_in_kg', 8, 3);
            $table->decimal('price', 10, 2);
            $table->boolean('is_custom_price')->default(false);
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();

            $table->unique(['product_id', 'weight_label']);
            $table->index(['product_id', 'is_enabled']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_weight_options');
    }
};
