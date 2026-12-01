<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_prices', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->date('date');
            $table->decimal('yesterday_price', 10, 2)->default(0);
            $table->decimal('today_price', 10, 2)->default(0);
            $table->decimal('percentage_change', 8, 2)->default(0);
            $table->boolean('is_visible')->default(true);
            $table->foreignId('updated_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['product_id', 'date']);
            $table->index(['date', 'is_visible']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_prices');
    }
};
