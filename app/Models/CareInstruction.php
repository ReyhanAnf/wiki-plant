<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class CareInstruction extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'plant_id',
        'action_type',
        'frequency_value',
        'frequency_unit',
        'difficulty',
        'instruction',
        'icon_url',
    ];

    public function plant()
    {
        return $this->belongsTo(Plant::class);
    }
}
