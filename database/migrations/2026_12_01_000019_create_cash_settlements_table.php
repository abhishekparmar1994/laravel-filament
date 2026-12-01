<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cash_settlements', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('delivery_boy_id')->constrained('delivery_boys')->restrictOnDelete();
            $table->date('date');
            $table->decimal('cod_collected_amount', 10, 2)->default(0);
            $table->decimal('submitted_amount', 10, 2)->default(0);
            $table->string('status', 20)->default('pending');
            $table->foreignId('verified_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['delivery_boy_id', 'date']);
            $table->index(['date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_settlements');
    }
};
