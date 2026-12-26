<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buy_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            $table->unsignedBigInteger('base_price');
            $table->string('discount_basis', 20)->default('unit');
            $table->unsignedInteger('quota');
            $table->dateTime('starts_at')->index();
            $table->dateTime('ends_at')->index();
            $table->string('status', 20)->default('scheduled')->index();
            $table->dateTime('closed_at')->nullable();
            $table->unsignedInteger('final_participants_count')->nullable();
            $table->unsignedInteger('final_units_count')->nullable();
            $table->unsignedTinyInteger('final_discount_percent')->nullable();
            $table->unsignedBigInteger('final_unit_price')->nullable();
            $table->timestamps();

            $table->index(['status', 'starts_at', 'ends_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buy_groups');
    }
};
