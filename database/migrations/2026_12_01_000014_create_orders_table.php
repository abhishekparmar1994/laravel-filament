<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            $table->string('order_number', 50)->unique();
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->foreignId('delivery_area_id')->nullable()->constrained('delivery_areas')->nullOnDelete();
            $table->foreignId('delivery_boy_id')->nullable()->constrained('delivery_boys')->nullOnDelete();
            $table->foreignId('delivery_slot_id')->nullable()->constrained('delivery_slots')->nullOnDelete();
            $table->foreignId('coupon_id')->nullable()->constrained('coupons')->nullOnDelete();
            $table->date('delivery_date');
            $table->string('delivery_slot', 100)->default('8:00 AM - 12:00 PM');
            $table->string('fulfillment_type', 20)->default('delivery');
            $table->string('status', 30)->default('confirmed');
            $table->string('payment_method', 20)->default('cod');
            $table->string('payment_status', 20)->default('pending');
            $table->boolean('cod_collected')->default(false);
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->string('coupon_code', 50)->nullable();
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('delivery_fee', 10, 2)->default(0);
            $table->decimal('grand_total', 10, 2)->default(0);
            $table->json('delivery_address_snapshot')->nullable();
            $table->text('customer_notes')->nullable();
            $table->text('admin_notes')->nullable();
            $table->string('cancellation_reason')->nullable();
            $table->string('failure_reason')->nullable();
            $table->json('timeline')->nullable();
            $table->timestamp('payment_expires_at')->nullable();
            $table->timestamps();

            $table->index(['delivery_date', 'status']);
            $table->index(['delivery_boy_id', 'delivery_date', 'status']);
            $table->index(['customer_id', 'created_at']);
            $table->index(['payment_method', 'payment_status']);
            $table->index('payment_expires_at');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
