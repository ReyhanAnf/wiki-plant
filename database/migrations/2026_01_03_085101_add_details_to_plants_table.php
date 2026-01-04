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
        Schema::table('plants', function (Blueprint $table) {
            $table->string('family')->nullable()->after('species');
            $table->string('origin')->nullable()->after('family');
            $table->text('description')->nullable()->after('origin'); // Detailed description
            $table->enum('care_level', ['easy', 'medium', 'hard'])->default('medium')->after('description');
            $table->enum('sunlight', ['full_sun', 'partial_shade', 'shade'])->default('partial_shade')->after('care_level');
            $table->enum('watering', ['frequent', 'moderate', 'sparse'])->default('moderate')->after('sunlight');
            $table->string('temperature')->nullable()->after('watering');
            $table->string('category')->nullable()->after('temperature');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plants', function (Blueprint $table) {
            $table->dropColumn([
                'family',
                'origin',
                'description',
                'care_level',
                'sunlight',
                'watering',
                'temperature',
                'category'
            ]);
        });
    }
};
