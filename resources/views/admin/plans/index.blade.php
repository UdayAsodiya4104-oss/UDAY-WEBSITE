@extends('admin.layout')

@section('title', 'Manage Plans')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-3xl font-heading font-bold text-white uppercase tracking-wider">Membership Plans</h2>
    <a href="{{ route('admin.plans.create') }}" class="px-6 py-3 bg-electric-blue text-black font-heading font-bold uppercase text-sm tracking-widest hover:bg-neon-cyan transition duration-300 rounded-xl">
        <i class="fa-solid fa-plus mr-2"></i> Create New Plan
    </a>
</div>

@if($plans->count() > 0)
    <div class="bg-secondary border-2 border-gray-800 rounded-xl overflow-hidden">
        <table class="w-full">
            <thead class="bg-black/50 border-b border-gray-800">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-widest text-gray-400">Plan Name</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-widest text-gray-400">Price (₹)</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-widest text-gray-400">Members</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-widest text-gray-400">Workouts</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-widest text-gray-400">Diets</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-widest text-gray-400">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800">
                @foreach($plans as $plan)
                <tr class="hover:bg-black/30 transition">
                    <td class="px-6 py-4">
                        <span class="font-bold text-white uppercase text-lg">{{ $plan->name }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-electric-blue font-bold text-lg">₹{{ number_format($plan->price, 0) }}</span>
                    </td>
                    <td class="px-6 py-4 text-gray-300">
                        {{ $plan->users_count }}
                    </td>
                    <td class="px-6 py-4 text-gray-300">
                        {{ $plan->workout_programs_count }}
                    </td>
                    <td class="px-6 py-4 text-gray-300">
                        {{ $plan->diet_plans_count }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('admin.plans.edit', $plan) }}" class="px-4 py-2 bg-electric-blue/20 text-electric-blue border border-electric-blue/50 rounded-xl hover:bg-electric-blue/30 transition text-sm font-bold uppercase">
                                Edit
                            </a>
                            <form action="{{ route('admin.plans.destroy', $plan) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this plan?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-4 py-2 bg-red-500/20 text-red-400 border border-red-500/50 rounded-xl hover:bg-red-500/30 transition text-sm font-bold uppercase">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="bg-secondary border-2 border-gray-800 rounded-xl p-12 text-center">
        <i class="fa-solid fa-tags text-6xl text-gray-700 mb-4"></i>
        <p class="text-gray-400 mb-6">No plans found. Create your first membership plan.</p>
        <a href="{{ route('admin.plans.create') }}" class="inline-block px-6 py-3 bg-electric-blue text-black font-heading font-bold uppercase text-sm tracking-widest hover:bg-neon-cyan transition duration-300 rounded-xl">
            Create Plan
        </a>
    </div>
@endif
@endsection

