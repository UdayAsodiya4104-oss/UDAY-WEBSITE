@extends('admin.layout')

@section('title', 'Create Diet Plan')

@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-3xl font-heading font-bold text-white uppercase tracking-widest">Create Diet Plan</h1>
        <p class="text-gray-400 mt-1">Attach nutrition plans to memberships with calories and type.</p>
    </div>
    <a href="{{ route('admin.diet-plans.index') }}" class="px-6 py-3 bg-transparent border-2 border-gray-800 text-gray-300 font-heading font-bold uppercase text-sm tracking-widest hover:border-electric-blue hover:text-electric-blue transition duration-300 rounded-xl">
        <i class="fa-solid fa-arrow-left mr-2"></i> Back
    </a>
</div>

<div class="bg-secondary border-2 border-gray-800 rounded-xl shadow-2xl p-8">
    <form action="{{ route('admin.diet-plans.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Title</label>
                <input type="text" name="title" value="{{ old('title') }}" class="w-full bg-black border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300" required>
                @error('title') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Plan</label>
                <select name="plan_id" class="w-full bg-black border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300">
                    @foreach($plans as $plan)
                        <option value="{{ $plan->id }}" {{ old('plan_id') == $plan->id ? 'selected' : '' }}>{{ $plan->name }} (₹{{ number_format($plan->price, 0) }})</option>
                    @endforeach
                </select>
                @error('plan_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Description</label>
            <textarea name="description" rows="3" class="w-full bg-black border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300">{{ old('description') }}</textarea>
            @error('description') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Calories / day</label>
                <input type="number" name="calories_per_day" value="{{ old('calories_per_day', 2000) }}" class="w-full bg-black border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300">
                @error('calories_per_day') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Diet Type</label>
                <select name="diet_type" class="w-full bg-black border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300">
                    @foreach(['balanced','keto','vegan','vegetarian','high-protein'] as $type)
                        <option value="{{ $type }}" {{ old('diet_type') === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                    @endforeach
                </select>
                @error('diet_type') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Active</label>
                <label class="inline-flex items-center mt-3 text-sm text-gray-300">
                    <input type="checkbox" name="is_active" value="1" class="mr-2 rounded" {{ old('is_active', true) ? 'checked' : '' }}>
                    Available to members
                </label>
            </div>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Meal Plan (comma separated)</label>
            <input type="text" name="meal_plan" value="{{ old('meal_plan') }}" class="w-full bg-black border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300" placeholder="Breakfast: Oats, Lunch: Grilled chicken, Dinner: Paneer salad">
            @error('meal_plan') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            <p class="text-xs text-gray-500 mt-1">We will split by comma and store as a list.</p>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Nutritional Info (JSON)</label>
            <textarea name="nutritional_info" rows="3" class="w-full bg-black border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300" placeholder='{"protein":"140g","carbs":"180g","fat":"60g"}'>{{ old('nutritional_info') }}</textarea>
            @error('nutritional_info') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            <p class="text-xs text-gray-500 mt-1">Optional. Provide JSON for macros.</p>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4">
            <a href="{{ route('admin.diet-plans.index') }}" class="px-6 py-3 bg-transparent border-2 border-gray-800 text-gray-300 font-bold uppercase tracking-widest hover:border-electric-blue hover:text-electric-blue transition duration-300 rounded-xl">Cancel</a>
            <button type="submit" class="px-8 py-3 bg-electric-blue text-black font-heading font-bold uppercase tracking-widest hover:bg-neon-cyan transition duration-300 rounded-xl">Create Diet Plan</button>
        </div>
    </form>
</div>
@endsection

