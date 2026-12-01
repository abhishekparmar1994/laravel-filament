<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_slots', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('label', 100);
            $table->time('start_time');
            $table->time('end_time');
            $table->time('cutoff_time')->nullable();
            $table->unsignedInteger('max_orders')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_slots');
    }
};
