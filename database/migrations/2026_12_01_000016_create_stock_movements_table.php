<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->decimal('change_kg', 10, 2);
            $table->decimal('balance_after', 10, 2)->nullable();
            $table->string('reason', 30)->default('manual_correction');
            $table->string('note')->nullable();
            $table->decimal('supplier_cost', 10, 2)->nullable();
            $table->timestamps();

            $table->index(['product_id', 'created_at']);
            $table->index(['reason', 'created_at']);
            $table->index('order_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
