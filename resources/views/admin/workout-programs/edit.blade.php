@extends('admin.layout')

@section('title', 'Edit Workout Program')

@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-3xl font-heading font-bold text-white uppercase tracking-widest">Edit Workout Program</h1>
        <p class="text-gray-400 mt-1">Update program details, difficulty, and availability.</p>
    </div>
    <a href="{{ route('admin.workout-programs.index') }}" class="px-6 py-3 bg-transparent border-2 border-gray-800 text-gray-300 font-heading font-bold uppercase text-sm tracking-widest hover:border-electric-blue hover:text-electric-blue transition duration-300 rounded-xl">
        <i class="fa-solid fa-arrow-left mr-2"></i> Back
    </a>
</div>

<div class="bg-secondary border-2 border-gray-800 rounded-xl shadow-2xl p-8">
    <form action="{{ route('admin.workout-programs.update', $workoutProgram) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Title</label>
                <input type="text" name="title" value="{{ old('title', $workoutProgram->title) }}" class="w-full bg-black border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300" required>
                @error('title') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Plan</label>
                <select name="plan_id" class="w-full bg-black border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300">
                    @foreach($plans as $plan)
                        <option value="{{ $plan->id }}" {{ old('plan_id', $workoutProgram->plan_id) == $plan->id ? 'selected' : '' }}>{{ $plan->name }} (₹{{ number_format($plan->price, 0) }})</option>
                    @endforeach
                </select>
                @error('plan_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Description</label>
            <textarea name="description" rows="3" class="w-full bg-black border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300">{{ old('description', $workoutProgram->description) }}</textarea>
            @error('description') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Duration (days)</label>
                <input type="number" name="duration_days" value="{{ old('duration_days', $workoutProgram->duration_days) }}" class="w-full bg-black border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300">
                @error('duration_days') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Sessions / week</label>
                <input type="number" name="sessions_per_week" value="{{ old('sessions_per_week', $workoutProgram->sessions_per_week) }}" class="w-full bg-black border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300">
                @error('sessions_per_week') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Difficulty</label>
                <select name="difficulty_level" class="w-full bg-black border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300">
                    @foreach(['beginner','intermediate','advanced'] as $level)
                        <option value="{{ $level }}" {{ old('difficulty_level', $workoutProgram->difficulty_level) === $level ? 'selected' : '' }}>{{ ucfirst($level) }}</option>
                    @endforeach
                </select>
                @error('difficulty_level') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Exercises (comma separated)</label>
            <input type="text" name="exercises" value="{{ old('exercises', is_array($workoutProgram->exercises) ? implode(', ', $workoutProgram->exercises) : '') }}" class="w-full bg-black border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300">
            @error('exercises') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
        </div>

        <div class="flex items-center justify-between pt-4">
            <label class="inline-flex items-center text-sm text-gray-300">
                <input type="checkbox" name="is_active" value="1" class="mr-2 rounded" {{ old('is_active', $workoutProgram->is_active) ? 'checked' : '' }}>
                Active
            </label>
            <div class="flex gap-3">
                <a href="{{ route('admin.workout-programs.index') }}" class="px-6 py-3 bg-transparent border-2 border-gray-800 text-gray-300 font-bold uppercase tracking-widest hover:border-electric-blue hover:text-electric-blue transition duration-300 rounded-xl">Cancel</a>
                <button type="submit" class="px-8 py-3 bg-electric-blue text-black font-heading font-bold uppercase tracking-widest hover:bg-neon-cyan transition duration-300 rounded-xl">Update Program</button>
            </div>
        </div>
    </form>
</div>
@endsection

