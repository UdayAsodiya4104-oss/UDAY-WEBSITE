<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DietPlan;
use App\Models\Plan;
use Illuminate\Http\Request;

class DietPlanController extends Controller
{
    public function index()
    {
        $diets = DietPlan::with('plan')->latest()->get();
        return view('admin.diet-plans.index', compact('diets'));
    }

    public function create()
    {
        $plans = Plan::all();
        return view('admin.diet-plans.create', compact('plans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'meal_plan' => 'required|string',
            'nutritional_info' => 'nullable|string',
            'diet_type' => 'required|string|max:255',
            'calories_per_day' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        // Convert meal plan string to array (supports JSON or comma separated)
        if (is_string($validated['meal_plan'])) {
            $decodedMeals = json_decode($validated['meal_plan'], true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decodedMeals)) {
                $validated['meal_plan'] = $decodedMeals;
            } else {
                $validated['meal_plan'] = collect(explode(',', $validated['meal_plan']))
                    ->map(fn($item) => trim($item))
                    ->filter()
                    ->values()
                    ->all();
            }
        }
        if (isset($validated['nutritional_info']) && is_string($validated['nutritional_info'])) {
            $decodedInfo = json_decode($validated['nutritional_info'], true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decodedInfo)) {
                $validated['nutritional_info'] = $decodedInfo;
            }
        }

        $validated['is_active'] = $request->has('is_active');
        DietPlan::create($validated);
        return redirect()->route('admin.diet-plans.index')->with('success', 'Diet plan created successfully!');
    }

    public function edit(DietPlan $dietPlan)
    {
        $plans = Plan::all();
        return view('admin.diet-plans.edit', compact('dietPlan', 'plans'));
    }

    public function update(Request $request, DietPlan $dietPlan)
    {
        $validated = $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'meal_plan' => 'required|string',
            'nutritional_info' => 'nullable|string',
            'diet_type' => 'required|string|max:255',
            'calories_per_day' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        if (is_string($validated['meal_plan'])) {
            $decodedMeals = json_decode($validated['meal_plan'], true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decodedMeals)) {
                $validated['meal_plan'] = $decodedMeals;
            } else {
                $validated['meal_plan'] = collect(explode(',', $validated['meal_plan']))
                    ->map(fn($item) => trim($item))
                    ->filter()
                    ->values()
                    ->all();
            }
        }
        if (isset($validated['nutritional_info']) && is_string($validated['nutritional_info'])) {
            $decodedInfo = json_decode($validated['nutritional_info'], true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decodedInfo)) {
                $validated['nutritional_info'] = $decodedInfo;
            }
        }

        $validated['is_active'] = $request->has('is_active');
        $dietPlan->update($validated);
        return redirect()->route('admin.diet-plans.index')->with('success', 'Diet plan updated successfully!');
    }

    public function destroy(DietPlan $dietPlan)
    {
        $dietPlan->delete();
        return redirect()->route('admin.diet-plans.index')->with('success', 'Diet plan deleted successfully!');
    }
}
