<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load(['plan', 'purchases.plan']);
        
        // Real plan expiry logic
        $planExpiryDate = $user->plan_expires_at ? Carbon::parse($user->plan_expires_at) : null;
        $daysLeft = 0;
        $progressPercentage = 0;
        $isExpired = false;

        if ($planExpiryDate) {
             $daysLeft = max(0, Carbon::now()->diffInDays($planExpiryDate, false));
             $isExpired = $planExpiryDate->isPast();
             // Assume 30 day cycle for visuals
             $progressPercentage = min(100, max(0, ($daysLeft / 30) * 100)); 
        }

        // Get workout programs for user's plan
        $workoutPrograms = $user->plan ? $user->plan->workoutPrograms()->where('is_active', true)->get() : collect();
        
        // Get diet plans for user's plan
        $dietPlans = $user->plan ? $user->plan->dietPlans()->where('is_active', true)->get() : collect();
        
        // Get purchase history
        $purchaseHistory = $user->purchases()->with('plan')->orderBy('created_at', 'desc')->get();

        return view('customer.dashboard', compact('user', 'planExpiryDate', 'daysLeft', 'progressPercentage', 'isExpired', 'workoutPrograms', 'dietPlans', 'purchaseHistory'));
    }

    public function diet()
    {
        $user = Auth::user()->load('plan');
        
        if (!$user->plan) {
            return redirect()->route('plans')->with('error', 'Please subscribe to a plan to view your diet.');
        }

        $dietContent = $user->plan->diet_content;

        return view('customer.diet', compact('user', 'dietContent'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', 'min:8'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = bcrypt($validated['password']);
        }

        $user->save();

        return back()->with('success', 'Profile updated successfully.');
    }
}
