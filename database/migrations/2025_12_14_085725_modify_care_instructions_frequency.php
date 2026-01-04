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
        Schema::table('care_instructions', function (Blueprint $table) {
            if (Schema::hasColumn('care_instructions', 'frequency_days')) {
                $table->renameColumn('frequency_days', 'frequency_value');
            }
            if (!Schema::hasColumn('care_instructions', 'frequency_unit')) {
                $table->string('frequency_unit')->default('days')->after('action_type'); // 'days', 'times_daily'
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('care_instructions', function (Blueprint $table) {
            $table->dropColumn('frequency_unit');
            $table->renameColumn('frequency_value', 'frequency_days');
        });
    }
};
