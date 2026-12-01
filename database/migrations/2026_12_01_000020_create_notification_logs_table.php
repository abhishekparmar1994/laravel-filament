<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_logs', function (Blueprint $table): void {
            $table->id();
            $table->string('recipient_type', 30);
            $table->unsignedBigInteger('recipient_id');
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->string('channel', 20);
            $table->string('event', 60);
            $table->string('title');
            $table->text('body');
            $table->string('status', 20)->default('sent');
            $table->json('provider_response')->nullable();
            $table->timestamps();

            $table->index(['recipient_type', 'recipient_id', 'created_at']);
            $table->index(['order_id', 'channel']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_logs');
    }
};
