@extends('admin.layout')

@section('title', 'Manage Diet Plans')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-3xl font-heading font-bold text-white uppercase tracking-wider">Diet Plans</h2>
    <a href="{{ route('admin.diet-plans.create') }}" class="px-6 py-3 bg-electric-blue text-black font-heading font-bold uppercase text-sm tracking-widest hover:bg-neon-cyan transition duration-300 rounded-xl">
        <i class="fa-solid fa-plus mr-2"></i> Create New Diet Plan
    </a>
</div>

@if($diets->count() > 0)
    <div class="bg-secondary border-2 border-gray-800 rounded-xl overflow-hidden">
        <table class="w-full">
            <thead class="bg-black/50 border-b border-gray-800">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-widest text-gray-400">Title</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-widest text-gray-400">Plan</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-widest text-gray-400">Type</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-widest text-gray-400">Calories/Day</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-widest text-gray-400">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-widest text-gray-400">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800">
                @foreach($diets as $diet)
                <tr class="hover:bg-black/30 transition">
                    <td class="px-6 py-4">
                        <span class="font-bold text-white">{{ $diet->title }}</span>
                    </td>
                    <td class="px-6 py-4 text-gray-300">
                        {{ $diet->plan->name }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 bg-neon-cyan/20 text-neon-cyan rounded-xl text-xs font-bold uppercase">
                            {{ ucfirst($diet->diet_type) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-300">
                        {{ $diet->calories_per_day ?? 'N/A' }}
                    </td>
                    <td class="px-6 py-4">
                        @if($diet->is_active)
                            <span class="px-3 py-1 bg-green-500/20 text-green-400 border border-green-500/30 rounded-xl text-xs font-bold uppercase">Active</span>
                        @else
                            <span class="px-3 py-1 bg-gray-500/20 text-gray-400 border border-gray-500/30 rounded-xl text-xs font-bold uppercase">Inactive</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('admin.diet-plans.edit', $diet) }}" class="px-4 py-2 bg-electric-blue/20 text-electric-blue border border-electric-blue/50 rounded-xl hover:bg-electric-blue/30 transition text-sm font-bold uppercase">
                                Edit
                            </a>
                            <form action="{{ route('admin.diet-plans.destroy', $diet) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this diet plan?');">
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
        <i class="fa-solid fa-bowl-food text-6xl text-gray-700 mb-4"></i>
        <p class="text-gray-400 mb-6">No diet plans found. Create your first diet plan.</p>
        <a href="{{ route('admin.diet-plans.create') }}" class="inline-block px-6 py-3 bg-electric-blue text-black font-heading font-bold uppercase text-sm tracking-widest hover:bg-neon-cyan transition duration-300 rounded-xl">
            Create Diet Plan
        </a>
    </div>
@endif
@endsection

