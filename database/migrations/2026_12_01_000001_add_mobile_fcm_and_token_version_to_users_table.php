<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('mobile', 20)->nullable()->unique()->after('email');
            $table->string('fcm_token')->nullable()->after('locale');
            $table->unsignedInteger('token_version')->default(1)->after('fcm_token');

            $table->index('token_version');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex(['token_version']);
            $table->dropUnique(['mobile']);
            $table->dropColumn(['mobile', 'fcm_token', 'token_version']);
        });
    }
};
