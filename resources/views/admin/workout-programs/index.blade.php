@extends('admin.layout')

@section('title', 'Manage Workout Programs')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-3xl font-heading font-bold text-white uppercase tracking-wider">Workout Programs</h2>
    <a href="{{ route('admin.workout-programs.create') }}" class="px-6 py-3 bg-electric-blue text-black font-heading font-bold uppercase text-sm tracking-widest hover:bg-neon-cyan transition duration-300 rounded-xl">
        <i class="fa-solid fa-plus mr-2"></i> Create New Program
    </a>
</div>

@if($workouts->count() > 0)
    <div class="bg-secondary border-2 border-gray-800 rounded-xl overflow-hidden">
        <table class="w-full">
            <thead class="bg-black/50 border-b border-gray-800">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-widest text-gray-400">Title</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-widest text-gray-400">Plan</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-widest text-gray-400">Duration</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-widest text-gray-400">Difficulty</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-widest text-gray-400">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-widest text-gray-400">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800">
                @foreach($workouts as $workout)
                <tr class="hover:bg-black/30 transition">
                    <td class="px-6 py-4">
                        <span class="font-bold text-white">{{ $workout->title }}</span>
                    </td>
                    <td class="px-6 py-4 text-gray-300">
                        {{ $workout->plan->name }}
                    </td>
                    <td class="px-6 py-4 text-gray-300">
                        {{ $workout->duration_days }} days
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 bg-electric-blue/20 text-electric-blue rounded-xl text-xs font-bold uppercase">
                            {{ ucfirst($workout->difficulty_level) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($workout->is_active)
                            <span class="px-3 py-1 bg-green-500/20 text-green-400 border border-green-500/30 rounded-xl text-xs font-bold uppercase">Active</span>
                        @else
                            <span class="px-3 py-1 bg-gray-500/20 text-gray-400 border border-gray-500/30 rounded-xl text-xs font-bold uppercase">Inactive</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('admin.workout-programs.edit', $workout) }}" class="px-4 py-2 bg-electric-blue/20 text-electric-blue border border-electric-blue/50 rounded-xl hover:bg-electric-blue/30 transition text-sm font-bold uppercase">
                                Edit
                            </a>
                            <form action="{{ route('admin.workout-programs.destroy', $workout) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this workout program?');">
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
        <i class="fa-solid fa-dumbbell text-6xl text-gray-700 mb-4"></i>
        <p class="text-gray-400 mb-6">No workout programs found. Create your first program.</p>
        <a href="{{ route('admin.workout-programs.create') }}" class="inline-block px-6 py-3 bg-electric-blue text-black font-heading font-bold uppercase text-sm tracking-widest hover:bg-neon-cyan transition duration-300 rounded-xl">
            Create Program
        </a>
    </div>
@endif
@endsection

