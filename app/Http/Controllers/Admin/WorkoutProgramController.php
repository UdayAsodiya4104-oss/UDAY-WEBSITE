<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkoutProgram;
use App\Models\Plan;
use Illuminate\Http\Request;

class WorkoutProgramController extends Controller
{
    public function index()
    {
        $workouts = WorkoutProgram::with('plan')->latest()->get();
        return view('admin.workout-programs.index', compact('workouts'));
    }

    public function create()
    {
        $plans = Plan::all();
        return view('admin.workout-programs.create', compact('plans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'exercises' => 'required|string',
            'duration_days' => 'required|integer|min:1',
            'difficulty_level' => 'required|in:beginner,intermediate,advanced',
            'sessions_per_week' => 'required|integer|min:1|max:7',
            'is_active' => 'boolean',
        ]);

        // Convert exercises string to array (supports JSON or comma separated)
        if (is_string($validated['exercises'])) {
            $decoded = json_decode($validated['exercises'], true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $validated['exercises'] = $decoded;
            } else {
                $validated['exercises'] = collect(explode(',', $validated['exercises']))
                    ->map(fn($item) => trim($item))
                    ->filter()
                    ->values()
                    ->all();
            }
        }

        $validated['is_active'] = $request->has('is_active');
        WorkoutProgram::create($validated);
        return redirect()->route('admin.workout-programs.index')->with('success', 'Workout program created successfully!');
    }

    public function edit(WorkoutProgram $workoutProgram)
    {
        $plans = Plan::all();
        return view('admin.workout-programs.edit', compact('workoutProgram', 'plans'));
    }

    public function update(Request $request, WorkoutProgram $workoutProgram)
    {
        $validated = $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'exercises' => 'required|string',
            'duration_days' => 'required|integer|min:1',
            'difficulty_level' => 'required|in:beginner,intermediate,advanced',
            'sessions_per_week' => 'required|integer|min:1|max:7',
            'is_active' => 'boolean',
        ]);

        if (is_string($validated['exercises'])) {
            $decoded = json_decode($validated['exercises'], true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $validated['exercises'] = $decoded;
            } else {
                $validated['exercises'] = collect(explode(',', $validated['exercises']))
                    ->map(fn($item) => trim($item))
                    ->filter()
                    ->values()
                    ->all();
            }
        }

        $validated['is_active'] = $request->has('is_active');
        $workoutProgram->update($validated);
        return redirect()->route('admin.workout-programs.index')->with('success', 'Workout program updated successfully!');
    }

    public function destroy(WorkoutProgram $workoutProgram)
    {
        $workoutProgram->delete();
        return redirect()->route('admin.workout-programs.index')->with('success', 'Workout program deleted successfully!');
    }
}
