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
        Schema::create('diet_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_id')->constrained('plans')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('meal_plan'); // JSON or text field for meal details
            $table->text('nutritional_info')->nullable(); // Calories, macros, etc.
            $table->string('diet_type')->default('balanced'); // balanced, high-protein, low-carb, etc.
            $table->integer('calories_per_day')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diet_plans');
    }
};
