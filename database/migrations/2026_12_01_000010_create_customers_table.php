<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('mobile', 20)->unique();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('landmark')->nullable();
            $table->foreignId('area_id')->nullable()->constrained('delivery_areas')->nullOnDelete();
            $table->string('status', 20)->default('active');
            $table->string('fcm_token')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->unsignedInteger('token_version')->default(1);
            $table->timestamps();

            $table->index('email');
            $table->index('name');
            $table->index(['status', 'created_at']);
            $table->index('token_version');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
