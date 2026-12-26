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
            $table->string('order_number', 40)->unique();
            $table->foreignId('buy_group_id')->constrained('buy_groups')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('product_name_snapshot', 160);
            $table->unsignedBigInteger('base_unit_price');
            $table->unsignedTinyInteger('final_discount_percent')->nullable();
            $table->unsignedBigInteger('final_unit_price')->nullable();
            $table->unsignedInteger('quantity');
            $table->unsignedBigInteger('total_amount')->nullable();
            $table->string('recipient_name', 120);
            $table->string('recipient_phone', 30);
            $table->text('shipping_address');
            $table->string('status', 30)->default('joined')->index();
            $table->boolean('stock_released')->default(false);
            $table->boolean('stock_deducted')->default(false);
            $table->dateTime('payment_due_at')->nullable()->index();
            $table->dateTime('paid_at')->nullable()->index();
            $table->string('courier_name', 60)->nullable();
            $table->string('tracking_number', 80)->nullable();
            $table->dateTime('shipped_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->dateTime('cancelled_at')->nullable();
            $table->dateTime('expired_at')->nullable();
            $table->timestamps();

            $table->unique(['buy_group_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
