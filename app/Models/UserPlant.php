<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class UserPlant extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'plant_id',
        'nickname',
        'adopted_at',
    ];

    protected $casts = [
        'adopted_at' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function plant()
    {
        return $this->belongsTo(Plant::class);
    }

    public function logs()
    {
        return $this->hasMany(UserCareLog::class);
    }
}
