<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Contact;


class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::where('role', '!=', 'admin')->count();
        $activeMembers = User::whereNotNull('plan_id')
            ->where(function($query) {
                $query->whereNull('plan_expires_at')
                    ->orWhere('plan_expires_at', '>', now());
            })
            ->count();
        
        // Calculate Total Revenue from all purchases (in INR)
        $totalRevenue = \App\Models\PlanPurchase::sum('amount_paid');
        
        // Monthly Revenue
        $monthlyRevenue = \App\Models\PlanPurchase::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount_paid');
        
        // Active Plans Count
        $plansSold = User::whereNotNull('plan_id')->count();
        
        // Recent Purchases
        $recentPurchases = \App\Models\PlanPurchase::with(['user', 'plan'])
            ->latest()
            ->take(5)
            ->get();
        
        // Revenue by Plan
        $revenueByPlan = \App\Models\PlanPurchase::selectRaw('plans.name, SUM(plan_purchases.amount_paid) as total')
            ->join('plans', 'plan_purchases.plan_id', '=', 'plans.id')
            ->groupBy('plans.id', 'plans.name')
            ->get();

        return view('admin.dashboard', compact('totalUsers', 'activeMembers', 'plansSold', 'totalRevenue', 'monthlyRevenue', 'recentPurchases', 'revenueByPlan'));
    }

    public function contacts()
    {
        $contacts = Contact::latest()->get();
        return view('admin.contacts', compact('contacts'));
    }

    public function markContactAsRead(Contact $contact)
    {
        $contact->update(['is_read' => true]);
        return back()->with('success', 'Inquiry marked as read.');
    }
}
