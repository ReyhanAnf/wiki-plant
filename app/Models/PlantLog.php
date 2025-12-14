<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlantLog extends Model
{
    use HasFactory;

    protected $guarded = [];

    /**
     * Get the plant that owns the log.
     */
    public function plant()
    {
        return $this->belongsTo(Plant::class);
    }
}