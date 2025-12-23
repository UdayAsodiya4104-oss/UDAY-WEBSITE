<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Plan;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory(10)->create();

        User::create([
            'name' => 'Admin User',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $plans = [
            [
                'name' => 'Free',
                'price' => 0.00,
                'features' => 'Basic Access, Open Gym',
                'diet_content' => "High-Protein General Guide:\nFocus on chicken, fish, paneer, and eggs.\nDrink 3L water daily.\nAvoid sugar and processed foods."
            ],
            [
                'name' => 'Standard',
                'price' => 2500.00,
                'features' => 'Standard Access, Priority Support, Group Classes',
                'diet_content' => "Pro Meal Timing (Indian Style):\n- Breakfast: Oats Upma + 2 Eggs\n- Lunch: Brown Rice + Chicken Curry / Paneer Bhurji\n- Pre-Workout: Banana + Black Coffee\n- Dinner: Roti + Dal Tadka + Salad\nTarget: 2500 kcal/day."
            ],
            [
                'name' => 'Premium',
                'price' => 8000.00,
                'features' => 'All Access, 24/7 Support, Personal Trainer, Sauna & Spa',
                'diet_content' => "Elite Supplement Stack & Nutrition:\n- Morning: Multivitamin + Omega 3\n- Workout: Pre-workout + BCAA\n- Post-Workout: Isolate Protein + Creatine\n- Bedtime: Casein Protein / Warm Milk\nRest Days: Low carb (Chapati/Rice), high fat (Nuts/Ghee).\nWorkout Days: High carb loading."
            ],
        ];

        foreach ($plans as $plan) {
            Plan::create($plan);
        }
    }
}
