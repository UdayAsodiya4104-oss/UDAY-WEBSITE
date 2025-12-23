@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
<!-- Revenue Analytics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Revenue -->
    <div class="bg-secondary border-2 border-gray-800 p-6 rounded-xl hover:border-electric-blue/50 transition duration-300 group relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-electric-blue/10 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-widest mb-2">Total Revenue</p>
                    <h3 class="text-3xl font-heading font-bold text-electric-blue">₹{{ number_format($totalRevenue, 0) }}</h3>
                </div>
                <div class="p-4 bg-electric-blue/20 rounded-xl text-electric-blue group-hover:bg-electric-blue/30 transition duration-300">
                    <i class="fa-solid fa-indian-rupee-sign text-2xl"></i>
                </div>
            </div>
            <div class="text-xs text-green-400 font-medium flex items-center">
                <i class="fa-solid fa-arrow-up mr-1"></i> All Time
            </div>
        </div>
    </div>

    <!-- Monthly Revenue -->
    <div class="bg-secondary border-2 border-gray-800 p-6 rounded-xl hover:border-neon-cyan/50 transition duration-300 group relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-neon-cyan/10 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-widest mb-2">Monthly Revenue</p>
                    <h3 class="text-3xl font-heading font-bold text-neon-cyan">₹{{ number_format($monthlyRevenue, 0) }}</h3>
                </div>
                <div class="p-4 bg-neon-cyan/20 rounded-xl text-neon-cyan group-hover:bg-neon-cyan/30 transition duration-300">
                    <i class="fa-solid fa-calendar text-2xl"></i>
                </div>
            </div>
            <div class="text-xs text-green-400 font-medium flex items-center">
                <i class="fa-solid fa-calendar-days mr-1"></i> {{ now()->format('M Y') }}
            </div>
        </div>
    </div>

    <!-- Active Members -->
    <div class="bg-secondary border-2 border-gray-800 p-6 rounded-xl hover:border-electric-blue/50 transition duration-300 group relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-electric-blue/10 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-widest mb-2">Active Members</p>
                    <h3 class="text-3xl font-heading font-bold text-white">{{ $activeMembers }}</h3>
                </div>
                <div class="p-4 bg-electric-blue/20 rounded-xl text-electric-blue group-hover:bg-electric-blue/30 transition duration-300">
                    <i class="fa-solid fa-users text-2xl"></i>
                </div>
            </div>
            <div class="text-xs text-green-400 font-medium flex items-center">
                <i class="fa-solid fa-check-circle mr-1"></i> With Active Plans
            </div>
        </div>
    </div>

    <!-- Total Users -->
    <div class="bg-secondary border-2 border-gray-800 p-6 rounded-xl hover:border-neon-cyan/50 transition duration-300 group relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-neon-cyan/10 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-widest mb-2">Total Users</p>
                    <h3 class="text-3xl font-heading font-bold text-white">{{ $totalUsers }}</h3>
                </div>
                <div class="p-4 bg-neon-cyan/20 rounded-xl text-neon-cyan group-hover:bg-neon-cyan/30 transition duration-300">
                    <i class="fa-solid fa-user-group text-2xl"></i>
                </div>
            </div>
            <div class="text-xs text-gray-400 font-medium flex items-center">
                <i class="fa-solid fa-info-circle mr-1"></i> Registered Users
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Revenue by Plan -->
    <div class="lg:col-span-2 bg-secondary border-2 border-gray-800 rounded-xl p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-heading font-bold text-white uppercase tracking-wider">Revenue by Plan</h3>
        </div>
        @if($revenueByPlan->count() > 0)
            <div class="space-y-4">
                @foreach($revenueByPlan as $planRevenue)
                <div class="bg-black/50 p-4 rounded-xl border-2 border-gray-800">
                    <div class="flex items-center justify-between mb-2">
                        <span class="font-bold text-white uppercase">{{ $planRevenue->name }}</span>
                        <span class="text-electric-blue font-bold text-lg">₹{{ number_format($planRevenue->total, 0) }}</span>
                    </div>
                    @php
                        $percentage = $totalRevenue > 0 ? ($planRevenue->total / $totalRevenue) * 100 : 0;
                    @endphp
                    <div class="w-full bg-gray-800 h-2 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-electric-blue to-neon-cyan transition-all duration-500" style="width: {{ $percentage }}%"></div>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">{{ number_format($percentage, 1) }}% of total revenue</p>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <p class="text-gray-400">No revenue data available</p>
            </div>
        @endif
    </div>

    <!-- Quick Actions -->
    <div class="bg-secondary border-2 border-gray-800 rounded-xl p-6">
        <h3 class="text-xl font-heading font-bold text-white uppercase tracking-wider mb-6">Quick Actions</h3>
        <div class="space-y-3">
            <a href="{{ route('admin.plans.index') }}" class="block w-full bg-electric-blue/20 hover:bg-electric-blue/30 border-2 border-electric-blue/50 text-electric-blue px-4 py-3 rounded-xl font-bold uppercase text-sm tracking-widest transition duration-300 text-center">
                <i class="fa-solid fa-tags mr-2"></i> Manage Plans
            </a>
            <a href="{{ route('admin.workout-programs.index') }}" class="block w-full bg-neon-cyan/20 hover:bg-neon-cyan/30 border-2 border-neon-cyan/50 text-neon-cyan px-4 py-3 rounded-xl font-bold uppercase text-sm tracking-widest transition duration-300 text-center">
                <i class="fa-solid fa-dumbbell mr-2"></i> Manage Workouts
            </a>
            <a href="{{ route('admin.diet-plans.index') }}" class="block w-full bg-electric-blue/20 hover:bg-electric-blue/30 border-2 border-electric-blue/50 text-electric-blue px-4 py-3 rounded-xl font-bold uppercase text-sm tracking-widest transition duration-300 text-center">
                <i class="fa-solid fa-bowl-food mr-2"></i> Manage Diets
            </a>
            <a href="{{ route('admin.users.index') }}" class="block w-full bg-neon-cyan/20 hover:bg-neon-cyan/30 border-2 border-neon-cyan/50 text-neon-cyan px-4 py-3 rounded-xl font-bold uppercase text-sm tracking-widest transition duration-300 text-center">
                <i class="fa-solid fa-users mr-2"></i> Manage Users
            </a>
        </div>
    </div>
</div>

<!-- Recent Purchases -->
<div class="bg-secondary border-2 border-gray-800 rounded-xl p-6">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-xl font-heading font-bold text-white uppercase tracking-wider">Recent Purchases</h3>
        <a href="{{ route('admin.users.index') }}" class="text-electric-blue font-bold uppercase text-xs tracking-widest hover:text-neon-cyan transition">
            View All <i class="fa-solid fa-arrow-right ml-1"></i>
        </a>
    </div>
    
    @if($recentPurchases->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-black/50 border-b border-gray-800">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-widest text-gray-400">Member</th>
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-widest text-gray-400">Plan</th>
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-widest text-gray-400">Amount</th>
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-widest text-gray-400">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-widest text-gray-400">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @foreach($recentPurchases as $purchase)
                    <tr class="hover:bg-black/30 transition">
                        <td class="px-4 py-4">
                            <div class="flex items-center">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-electric-blue to-neon-cyan flex items-center justify-center text-black font-bold text-xs mr-3">
                                    {{ strtoupper(substr($purchase->user->name, 0, 1)) }}
                                </div>
                                <span class="font-bold text-white">{{ $purchase->user->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-4">
                            <span class="text-gray-300 uppercase font-bold">{{ $purchase->plan->name }}</span>
                        </td>
                        <td class="px-4 py-4">
                            <span class="text-electric-blue font-bold">₹{{ number_format($purchase->amount_paid, 0) }}</span>
                        </td>
                        <td class="px-4 py-4 text-gray-400 text-sm">
                            {{ $purchase->created_at->format('M d, Y') }}
                        </td>
                        <td class="px-4 py-4">
                            @if($purchase->is_active)
                                <span class="px-3 py-1 bg-green-500/20 text-green-400 border border-green-500/30 rounded-xl text-xs font-bold uppercase">Active</span>
                            @else
                                <span class="px-3 py-1 bg-gray-500/20 text-gray-400 border border-gray-500/30 rounded-xl text-xs font-bold uppercase">Inactive</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="text-center py-12">
            <i class="fa-solid fa-receipt text-6xl text-gray-700 mb-4"></i>
            <p class="text-gray-400">No recent purchases found.</p>
        </div>
    @endif
</div>
@endsection
