<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->string('customer_name');
            $table->string('whatsapp_number');
            $table->enum('order_type', ['dine_in', 'takeaway']);
            $table->text('notes')->nullable();
            $table->enum('payment_method', ['cash', 'qris']);
            $table->string('payment_status')->default('pending'); // pending, paid, expired, failed
            $table->string('order_status')->default('pending_payment'); // pending_payment, processing, completed, cancelled
            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('total_amount');
            $table->string('midtrans_order_id')->nullable()->index();
            $table->string('qris_payload')->nullable();
            $table->string('snap_token')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};