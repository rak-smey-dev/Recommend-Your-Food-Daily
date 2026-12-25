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
    Schema::create('recommendation_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('recommendation_id')
            ->constrained()
            ->cascadeOnDelete();
        $table->foreignId('food_id')
            ->nullable()
            ->constrained('foods')
            ->nullOnDelete();
        $table->foreignId('activity_id')
            ->nullable()
            ->constrained('activities')
            ->nullOnDelete();
        $table->string('item_type');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('recommendation_items');
}
};
