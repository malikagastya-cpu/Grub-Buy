<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('discount_tiers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('buy_group_id')->constrained('buy_groups')->cascadeOnDelete();
            $table->unsignedInteger('min_threshold');
            $table->unsignedTinyInteger('discount_percent');
            $table->timestamps();

            $table->unique(['buy_group_id', 'min_threshold']);
            $table->unique(['buy_group_id', 'discount_percent']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discount_tiers');
    }
};
