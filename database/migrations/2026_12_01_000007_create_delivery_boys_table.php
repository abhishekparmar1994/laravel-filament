<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_boys', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('mobile', 20)->unique();
            $table->string('password');
            $table->string('photo_url')->nullable();
            $table->string('vehicle_type', 50)->nullable();
            $table->string('vehicle_number', 30)->nullable();
            $table->json('assigned_area_ids')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('status', 20)->default('active');
            $table->string('fcm_token')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->unsignedInteger('token_version')->default(1);
            $table->timestamps();

            $table->index(['is_active', 'status']);
            $table->index('token_version');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_boys');
    }
};
