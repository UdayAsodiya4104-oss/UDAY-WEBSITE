@extends('admin.layout')

@section('title', 'Edit User')

@section('content')
<div class="max-w-2xl mx-auto bg-secondary border-2 border-gray-800 rounded-xl shadow-2xl p-8">
    <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        
        <div>
            <label for="name" class="block text-sm font-bold text-gray-400 uppercase tracking-wider mb-2">Full Name</label>
            <input type="text" name="name" id="name" class="w-full bg-black border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300 placeholder-zinc-600" value="{{ old('name', $user->name) }}" required>
            @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-bold text-gray-400 uppercase tracking-wider mb-2">Email Address</label>
            <input type="email" name="email" id="email" class="w-full bg-black border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300 placeholder-zinc-600" value="{{ old('email', $user->email) }}" required>
            @error('email') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
        </div>

        <div class="p-4 bg-zinc-900 border-2 border-gray-800 rounded">
            <h4 class="text-gray-400 text-xs uppercase tracking-widest mb-4">Change Password (Optional)</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="password" class="block text-sm font-bold text-gray-500 uppercase tracking-wider mb-2">New Password</label>
                    <input type="password" name="password" id="password" class="w-full bg-black border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300 placeholder-zinc-600">
                    @error('password') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-bold text-gray-500 uppercase tracking-wider mb-2">Confirm New Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="w-full bg-black border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300 placeholder-zinc-600">
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="role" class="block text-sm font-bold text-gray-400 uppercase tracking-wider mb-2">Role</label>
                <select name="role" id="role" class="w-full bg-black border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300">
                    <option value="customer" {{ old('role', $user->role) == 'customer' ? 'selected' : '' }}>Customer</option>
                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
            <div>
                <label for="plan_id" class="block text-sm font-bold text-gray-400 uppercase tracking-wider mb-2">Plan</label>
                <select name="plan_id" id="plan_id" class="w-full bg-black border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300">
                    <option value="">-- No Plan --</option>
                    @foreach($plans as $plan)
                        <option value="{{ $plan->id }}" {{ old('plan_id', $user->plan_id) == $plan->id ? 'selected' : '' }}>{{ $plan->name }} (₹{{ number_format($plan->price, 0) }})</option>
                    @endforeach
                </select>
                @error('plan_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
            
            <div class="md:col-span-2">
                <label for="plan_expires_at" class="block text-sm font-bold text-gray-400 uppercase tracking-wider mb-2">Plan Expiry Date</label>
                <input type="date" name="plan_expires_at" id="plan_expires_at" class="w-full bg-black border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300 placeholder-zinc-600" value="{{ old('plan_expires_at', $user->plan_expires_at ? \Carbon\Carbon::parse($user->plan_expires_at)->format('Y-m-d') : '') }}">
                @error('plan_expires_at') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                <p class="text-xs text-gray-500 mt-1">Leave blank for no specific expiry (or strictly follow plan duration if automated later).</p>
            </div>
        </div>

        <div class="flex justify-end pt-6">
            <a href="{{ route('admin.users.index') }}" class="mr-4 px-6 py-3 bg-transparent border-2 border-gray-800 text-gray-400 font-bold uppercase tracking-widest hover:border-white hover:text-white transition duration-300" rounded-xl>Cancel</a>
            <button type="submit" class="px-8 py-3 bg-electric-blue text-black font-heading font-bold uppercase tracking-widest hover:bg-neon-cyan transition duration-300" rounded-xl>Update User</button>
        </div>
    </form>
</div>
@endsection
