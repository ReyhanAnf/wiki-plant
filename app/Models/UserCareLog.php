<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class UserCareLog extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_plant_id',
        'care_instruction_id',
        'action_type',
        'performed_at',
        'notes',
    ];

    protected $casts = [
        'performed_at' => 'datetime',
    ];

    public function userPlant()
    {
        return $this->belongsTo(UserPlant::class);
    }

    public function careInstruction()
    {
        return $this->belongsTo(CareInstruction::class);
    }
}
