<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Plan;

use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function index()
    {
        return view('customer.index');
    }

    public function features()
    {
        return view('customer.features');
    }

    public function services()
    {
        return view('customer.services');
    }

    public function about()
    {
        return view('customer.about');
    }

    public function plans()
    {
        $plans = Plan::all();
        return view('customer.plans', compact('plans'));
    }

    public function confirmPurchase($planId)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to purchase a plan.');
        }

        $plan = \App\Models\Plan::findOrFail($planId);
        
        return view('customer.confirm-purchase', compact('plan', 'user'));
    }

    public function buyPlan(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'confirm' => 'required|accepted',
        ]);

        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to purchase a plan.');
        }

        $plan = \App\Models\Plan::findOrFail($request->plan_id);
        
        // Deactivate previous purchases
        \App\Models\PlanPurchase::where('user_id', $user->id)
            ->where('is_active', true)
            ->update(['is_active' => false]);
        
        // Calculate expiry date (30 days from now)
        $expiryDate = now()->addDays(30);
        
        // Create purchase record
        \App\Models\PlanPurchase::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'amount_paid' => $plan->price,
            'purchase_date' => now(),
            'expiry_date' => $expiryDate,
            'is_active' => true,
        ]);
        
        // Update user's plan and expiry
        $user->plan_id = $plan->id;
        $user->plan_expires_at = $expiryDate;
        $user->save();

        return redirect()->route('customer.dashboard')->with('success', 'Plan purchased successfully! Your membership is active until ' . $expiryDate->format('F d, Y') . '.');
    }
}
