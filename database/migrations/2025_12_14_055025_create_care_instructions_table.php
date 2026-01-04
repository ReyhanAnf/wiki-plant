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
        Schema::create('care_instructions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('plant_id')->constrained()->onDelete('cascade');
            $table->string('action_type'); // e.g., 'Menyiram', 'Memupuk'
            $table->integer('frequency_days'); // e.g., 7 for weekly
            $table->enum('difficulty', ['Easy', 'Medium', 'Hard'])->default('Easy');
            $table->text('instruction')->nullable();
            $table->string('icon_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('care_instructions');
    }
};
