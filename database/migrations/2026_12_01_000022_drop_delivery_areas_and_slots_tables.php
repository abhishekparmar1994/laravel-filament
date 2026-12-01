<?php

declare(strict_types=1);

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
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table): void {
                if (Schema::hasColumn('orders', 'delivery_area_id')) {
                    $table->dropConstrainedForeignId('delivery_area_id');
                }

                if (Schema::hasColumn('orders', 'delivery_slot_id')) {
                    $table->dropConstrainedForeignId('delivery_slot_id');
                }
            });
        }

        if (Schema::hasTable('customers') && Schema::hasColumn('customers', 'area_id')) {
            Schema::table('customers', function (Blueprint $table): void {
                $table->dropConstrainedForeignId('area_id');
            });
        }

        if (Schema::hasTable('customer_addresses') && Schema::hasColumn('customer_addresses', 'area_id')) {
            Schema::table('customer_addresses', function (Blueprint $table): void {
                $table->dropConstrainedForeignId('area_id');
            });
        }

        Schema::dropIfExists('delivery_areas');
        Schema::dropIfExists('delivery_slots');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Intentionally irreversible removal of Delivery Areas & Delivery Slots features.
    }
};
