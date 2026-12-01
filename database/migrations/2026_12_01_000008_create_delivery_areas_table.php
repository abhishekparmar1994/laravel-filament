<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_areas', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('city', 100)->default('Ahmedabad');
            $table->string('pincode', 10);
            $table->foreignId('assigned_delivery_boy_id')->nullable()->constrained('delivery_boys')->nullOnDelete();
            $table->decimal('delivery_fee', 10, 2)->nullable();
            $table->decimal('free_delivery_above', 10, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['pincode', 'is_active']);
            $table->index('name');
            $table->index('assigned_delivery_boy_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_areas');
    }
};
