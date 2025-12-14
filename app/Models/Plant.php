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

    }
