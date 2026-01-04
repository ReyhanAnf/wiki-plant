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
        Schema::create('user_plants', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('plant_id')->constrained()->onDelete('cascade');
            $table->string('nickname')->nullable();
            $table->date('adopted_at');
            $table->timestamps();

            // Prevent duplicate adoption of same plant by same user? Maybe allow multiple?
            // Let's allow multiple for now (e.g., I have 2 separate Monsteras),
            // but for simplicity in scanner, maybe just check if existing.
            // For MVP, allow multiple is fine.
        });

        Schema::create('user_care_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_plant_id')->constrained('user_plants')->onDelete('cascade');
            // Link to the specific instruction template if available
            $table->foreignUuid('care_instruction_id')->nullable()->constrained('care_instructions')->onDelete('set null');

            $table->string('action_type'); // Copied from instruction or ad-hoc
            $table->dateTime('performed_at');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_care_logs');
        Schema::dropIfExists('user_plants');
    }
};
