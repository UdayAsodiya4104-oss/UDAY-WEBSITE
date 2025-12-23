<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = ['name', 'price', 'features', 'diet_content'];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function workoutPrograms()
    {
        return $this->hasMany(WorkoutProgram::class);
    }

    public function dietPlans()
    {
        return $this->hasMany(DietPlan::class);
    }

    public function purchases()
    {
        return $this->hasMany(PlanPurchase::class);
    }
}
