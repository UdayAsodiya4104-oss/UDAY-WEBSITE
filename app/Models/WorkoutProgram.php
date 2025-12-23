<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkoutProgram extends Model
{
    protected $fillable = [
        'plan_id',
        'title',
        'description',
        'exercises',
        'duration_days',
        'difficulty_level',
        'sessions_per_week',
        'is_active',
    ];

    protected $casts = [
        'exercises' => 'array',
        'is_active' => 'boolean',
    ];

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }
}
