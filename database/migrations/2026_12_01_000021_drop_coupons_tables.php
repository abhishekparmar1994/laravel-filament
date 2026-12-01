<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('coupon_redemptions');

        if (Schema::hasTable('orders')) {
            if (Schema::hasColumn('orders', 'coupon_id')) {
                Schema::table('orders', function (Blueprint $table): void {
                    $table->dropConstrainedForeignId('coupon_id');
                });
            }

            if (Schema::hasColumn('orders', 'coupon_code')) {
                Schema::table('orders', function (Blueprint $table): void {
                    $table->dropColumn('coupon_code');
                });
            }
        }

        Schema::dropIfExists('coupons');
    }

    public function down(): void {}
};
