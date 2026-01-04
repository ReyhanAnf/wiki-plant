<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plant extends Model
{
    use HasFactory;

        protected $guarded = [];



        /**

         * Get the logs for the plant.

         */

            public function plantLogs()

            {

                return $this->hasMany(PlantLog::class)->latest();

            }

    public function arTarget()
    {
        return $this->hasOne(ArTarget::class);
    }

    public function careInstructions()
    {
        return $this->hasMany(CareInstruction::class);
    }

    public function getDifficultyAttribute()
    {
        if ($this->careInstructions->isEmpty()) {
            return 'Unknown';
        }

        $avgDifficulty = $this->careInstructions->map(function ($instruction) {
            return match ($instruction->difficulty) {
                'Easy' => 1,
                'Medium' => 2,
                'Hard' => 3,
                default => 1,
            };
        })->avg();

        if ($avgDifficulty <= 1.5) return 'Low Maintenance';
        if ($avgDifficulty <= 2.5) return 'Medium';
        return 'Expert Only';
    }
}
