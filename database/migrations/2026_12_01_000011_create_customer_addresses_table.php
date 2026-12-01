<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_addresses', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->string('label', 50)->default('Home');
            $table->string('recipient_name')->nullable();
            $table->string('mobile', 20)->nullable();
            $table->text('address_line');
            $table->string('landmark')->nullable();
            $table->foreignId('area_id')->nullable()->constrained('delivery_areas')->nullOnDelete();
            $table->string('pincode', 10);
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->boolean('is_default')->default(false);
            $table->timestamps();

            $table->index(['customer_id', 'is_default']);
            $table->index('pincode');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_addresses');
    }
};
