<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DietPlan extends Model
{
    protected $fillable = [
        'plan_id',
        'title',
        'description',
        'meal_plan',
        'nutritional_info',
        'diet_type',
        'calories_per_day',
        'is_active',
    ];

    protected $casts = [
        'meal_plan' => 'array',
        'nutritional_info' => 'array',
        'is_active' => 'boolean',
    ];

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }
}
