<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArTarget extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'plant_id',
        'title',
        'description',
        'image_url',
        'cta_link',
        'cta_text',
        'is_active',
    ];

    public function plant()
    {
        return $this->belongsTo(Plant::class);
    }

    protected $casts = [
        'is_active' => 'boolean',
        'views_count' => 'integer',
    ];
}
