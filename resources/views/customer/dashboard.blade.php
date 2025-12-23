@extends('layout')

@section('content')
<!-- Page Header -->
<section class="relative py-20 bg-black overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-electric-blue/10 via-transparent to-neon-cyan/10"></div>
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-4xl md:text-5xl font-heading font-bold text-white uppercase tracking-wider mb-2">
                    My <span class="text-transparent bg-clip-text bg-gradient-to-r from-electric-blue to-neon-cyan">Dashboard</span>
                </h1>
                <p class="text-gray-400 text-lg">Welcome back, <span class="text-electric-blue font-bold">{{ $user->name }}</span>. Keep pushing towards your goals.</p>
            </div>
            <div class="hidden md:flex items-center gap-4">
                <a href="{{ route('plans') }}" class="px-6 py-3 glass border-2 border-electric-blue text-electric-blue font-heading font-bold uppercase text-sm tracking-widest hover:bg-electric-blue hover:text-black transition duration-300" rounded-xl>
                    Upgrade Plan
                </a>
            </div>
        </div>
    </div>
</section>

<div class="max-w-7xl mx-auto px-6 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        
        <!-- Sidebar Navigation -->
        <div class="lg:col-span-1">
            <div class="glass-card p-6 rounded-xl sticky top-24">
                <!-- Profile Section -->
                <div class="text-center mb-8 pb-8 border-b border-gray-800">
                    <div class="w-20 h-20 rounded-full bg-gradient-to-br from-electric-blue to-neon-cyan flex items-center justify-center text-3xl font-heading font-bold text-black mx-auto mb-4">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <h3 class="text-white font-bold text-lg mb-1">{{ $user->name }}</h3>
                    <p class="text-gray-400 text-sm">{{ $user->email }}</p>
                </div>

                <nav class="space-y-2">
                    <a href="{{ route('customer.dashboard') }}#profile" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-gray-800/50 hover:text-white transition duration-200">
                        <i class="fa-solid fa-user-pen w-5"></i>
                        <span>Update Profile</span>
                    </a>
                    <a href="{{ route('customer.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-electric-blue bg-electric-blue/10 border-l-4 border-electric-blue font-bold uppercase tracking-wide text-sm transition duration-200">
                        <i class="fa-solid fa-chart-pie w-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('customer.diet') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-gray-800/50 hover:text-white transition duration-200">
                        <i class="fa-solid fa-utensils w-5"></i>
                        <span>My Diet Plan</span>
                    </a>
                    <a href="{{ route('customer.dashboard') }}#workouts" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-gray-800/50 hover:text-white transition duration-200">
                        <i class="fa-solid fa-dumbbell w-5"></i>
                        <span>Workout Routines</span>
                    </a>
                    <a href="{{ route('customer.dashboard') }}#history" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-gray-800/50 hover:text-white transition duration-200">
                        <i class="fa-solid fa-history w-5"></i>
                        <span>Purchase History</span>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="lg:col-span-3 space-y-8">
            <!-- Profile Update -->
            <div id="profile" class="glass-card p-8 rounded-xl scroll-mt-24">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-heading font-bold text-white uppercase tracking-wider mb-2">Profile</h2>
                        <p class="text-gray-400">Update your personal information and password.</p>
                    </div>
                </div>
                <form action="{{ route('customer.profile.update') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Full Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full bg-black border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300" required>
                            @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full bg-black border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300" required>
                            @error('email') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">New Password (optional)</label>
                            <input type="password" name="password" class="w-full bg-black border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300" placeholder="Leave blank to keep current">
                            @error('password') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="w-full bg-black border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300" placeholder="Repeat new password">
                        </div>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="px-8 py-3 bg-electric-blue text-black font-heading font-bold uppercase tracking-widest hover:bg-neon-cyan transition duration-300 rounded-xl">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Membership Status Card -->
            <div class="glass-card p-8 rounded-xl hover-lift relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-electric-blue/10 rounded-full blur-3xl"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h2 class="text-2xl font-heading font-bold text-white uppercase tracking-wider mb-2">Membership Status</h2>
                            <p class="text-gray-400">Your active membership details</p>
                        </div>
                        @if($user->plan)
                            <span class="px-4 py-2 {{ $isExpired ? 'bg-red-500/20 text-red-400 border border-red-500/30' : 'bg-green-500/20 text-green-400 border border-green-500/30' }} rounded-xl font-bold uppercase text-xs tracking-widest">
                                {{ $isExpired ? 'Expired' : 'Active' }}
                            </span>
                        @endif
                    </div>

                    @if($user->plan)
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                            <div>
                                <p class="text-gray-400 text-xs font-bold uppercase tracking-widest mb-2">Active Plan</p>
                                <h3 class="text-2xl font-heading font-bold text-electric-blue uppercase">{{ $user->plan->name }}</h3>
                            </div>
                            <div>
                                <p class="text-gray-400 text-xs font-bold uppercase tracking-widest mb-2">Plan Expires</p>
                                <h3 class="text-xl font-bold text-white">
                                    {{ $planExpiryDate ? $planExpiryDate->format('M d, Y') : 'N/A' }}
                                </h3>
                                @if($planExpiryDate && !$isExpired)
                                    <p class="text-gray-500 text-sm mt-1">{{ $daysLeft }} days remaining</p>
                                @endif
                            </div>
                            <div>
                                <p class="text-gray-400 text-xs font-bold uppercase tracking-widest mb-2">Member ID</p>
                                <h3 class="text-xl font-bold text-white">#{{ str_pad($user->id, 6, '0', STR_PAD_LEFT) }}</h3>
                            </div>
                        </div>
                        
                        @if($planExpiryDate && !$isExpired)
                        <div class="mb-4">
                            <div class="flex justify-between text-xs text-gray-400 mb-2">
                                <span>Plan Progress</span>
                                <span>{{ round($progressPercentage) }}%</span>
                            </div>
                            <div class="w-full bg-gray-800 h-3 rounded-full overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-electric-blue to-neon-cyan transition-all duration-500" style="width: {{ $progressPercentage }}%"></div>
                            </div>
                        </div>
                        @endif

                        @if($isExpired)
                            <div class="mt-6 p-4 bg-red-500/10 border border-red-500/30 rounded-xl">
                                <p class="text-red-400 mb-4">Your membership has expired. Renew now to continue accessing all features.</p>
                                <a href="{{ route('plans') }}" class="inline-block px-6 py-2 bg-electric-blue text-black font-heading font-bold uppercase text-sm tracking-widest hover:bg-neon-cyan transition duration-300 rounded-xl">
                                    Renew Membership
                                </a>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-8">
                            <i class="fa-solid fa-id-card text-6xl text-gray-700 mb-4"></i>
                            <p class="text-gray-300 mb-6 text-lg">No active membership plan found.</p>
                            <a href="{{ route('plans') }}" class="inline-block px-8 py-3 bg-electric-blue text-black font-heading font-bold uppercase text-sm tracking-widest hover:bg-neon-cyan transition duration-300 rounded-xl shadow-glow-blue">
                                Get Membership
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="glass-card p-6 rounded-xl hover-lift text-center">
                    <div class="w-16 h-16 bg-electric-blue/20 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-dumbbell text-3xl text-electric-blue"></i>
                    </div>
                    <h3 class="text-3xl font-heading font-bold text-white mb-2">{{ $workoutPrograms->count() }}</h3>
                    <p class="text-gray-400 text-sm uppercase tracking-widest">Workout Programs</p>
                </div>
                <div class="glass-card p-6 rounded-xl hover-lift text-center">
                    <div class="w-16 h-16 bg-neon-cyan/20 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-bowl-food text-3xl text-neon-cyan"></i>
                    </div>
                    <h3 class="text-3xl font-heading font-bold text-white mb-2">{{ $dietPlans->count() }}</h3>
                    <p class="text-gray-400 text-sm uppercase tracking-widest">Diet Plans</p>
                </div>
                <div class="glass-card p-6 rounded-xl hover-lift text-center">
                    <div class="w-16 h-16 bg-electric-blue/20 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-history text-3xl text-electric-blue"></i>
                    </div>
                    <h3 class="text-3xl font-heading font-bold text-white mb-2">{{ $purchaseHistory->count() }}</h3>
                    <p class="text-gray-400 text-sm uppercase tracking-widest">Total Purchases</p>
                </div>
            </div>

            <!-- Workout Routines Section -->
            @if($user->plan && $workoutPrograms->count() > 0)
            <div id="workouts" class="glass-card p-8 rounded-xl scroll-mt-24">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-heading font-bold text-white uppercase tracking-wider mb-2">Your Workout Routines</h2>
                        <p class="text-gray-400">Personalized workout programs included in your {{ $user->plan->name }} plan</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($workoutPrograms as $program)
                    <div class="bg-black/50 p-6 rounded-xl border-2 border-gray-800 hover:border-electric-blue/50 transition duration-300">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h3 class="text-xl font-heading font-bold text-white uppercase mb-2">{{ $program->title }}</h3>
                                <div class="flex items-center gap-4 text-sm text-gray-400">
                                    <span><i class="fa-solid fa-clock text-electric-blue mr-1"></i> {{ $program->duration_days }} days</span>
                                    <span><i class="fa-solid fa-calendar text-neon-cyan mr-1"></i> {{ $program->sessions_per_week }}/week</span>
                                </div>
                            </div>
                            <span class="px-3 py-1 bg-electric-blue/20 text-electric-blue rounded-xl text-xs font-bold uppercase">
                                {{ ucfirst($program->difficulty_level) }}
                            </span>
                        </div>
                        @if($program->description)
                            <p class="text-gray-400 mb-4 text-sm leading-relaxed">{{ Str::limit($program->description, 100) }}</p>
                        @endif
                        @if(is_array($program->exercises) && count($program->exercises) > 0)
                            <div class="mb-4">
                                <p class="text-gray-500 text-xs uppercase tracking-widest mb-2">Exercises:</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach(array_slice($program->exercises, 0, 3) as $exercise)
                                        <span class="px-2 py-1 bg-gray-800 text-gray-300 rounded text-xs">{{ is_array($exercise) ? ($exercise['name'] ?? 'Exercise') : $exercise }}</span>
                                    @endforeach
                                    @if(count($program->exercises) > 3)
                                        <span class="px-2 py-1 bg-gray-800 text-gray-300 rounded text-xs">+{{ count($program->exercises) - 3 }} more</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Diet Plans Section -->
            @if($user->plan && $dietPlans->count() > 0)
            <div class="glass-card p-8 rounded-xl">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-heading font-bold text-white uppercase tracking-wider mb-2">Your Diet Plans</h2>
                        <p class="text-gray-400">Nutrition plans included in your {{ $user->plan->name }} membership</p>
                    </div>
                    <a href="{{ route('customer.diet') }}" class="text-electric-blue font-bold uppercase text-sm tracking-widest hover:text-neon-cyan transition">
                        View All <i class="fa-solid fa-arrow-right ml-2"></i>
                    </a>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($dietPlans as $diet)
                    <div class="bg-black/50 p-6 rounded-xl border-2 border-gray-800 hover:border-neon-cyan/50 transition duration-300">
                        <h3 class="text-xl font-heading font-bold text-white uppercase mb-3">{{ $diet->title }}</h3>
                        @if($diet->description)
                            <p class="text-gray-400 mb-4 text-sm leading-relaxed">{{ Str::limit($diet->description, 120) }}</p>
                        @endif
                        <div class="flex items-center gap-4 text-sm text-gray-400 mb-4">
                            @if($diet->calories_per_day)
                                <span><i class="fa-solid fa-fire text-neon-cyan mr-1"></i> {{ $diet->calories_per_day }} cal/day</span>
                            @endif
                            <span class="px-3 py-1 bg-neon-cyan/20 text-neon-cyan rounded-xl text-xs font-bold uppercase">
                                {{ ucfirst($diet->diet_type) }}
                            </span>
                        </div>
                        <a href="{{ route('customer.diet') }}" class="inline-flex items-center text-neon-cyan font-bold uppercase text-xs tracking-widest hover:text-electric-blue transition">
                            View Details <i class="fa-solid fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Purchase History -->
            <div id="history" class="glass-card p-8 rounded-xl scroll-mt-24">
                <h2 class="text-2xl font-heading font-bold text-white uppercase tracking-wider mb-6">Purchase History</h2>
                
                @if($purchaseHistory->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-black/50 border-b border-gray-800">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-widest text-gray-400">Plan</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-widest text-gray-400">Amount</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-widest text-gray-400">Purchase Date</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-widest text-gray-400">Expiry Date</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-widest text-gray-400">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-800">
                                @foreach($purchaseHistory as $purchase)
                                <tr class="hover:bg-black/30 transition">
                                    <td class="px-4 py-4">
                                        <span class="font-bold text-white uppercase">{{ $purchase->plan->name }}</span>
                                    </td>
                                    <td class="px-4 py-4">
                                        <span class="text-electric-blue font-bold">₹{{ number_format($purchase->amount_paid, 0) }}</span>
                                    </td>
                                    <td class="px-4 py-4 text-gray-400">
                                        {{ $purchase->purchase_date->format('M d, Y') }}
                                    </td>
                                    <td class="px-4 py-4 text-gray-400">
                                        {{ $purchase->expiry_date->format('M d, Y') }}
                                    </td>
                                    <td class="px-4 py-4">
                                        @if($purchase->is_active)
                                            <span class="px-3 py-1 bg-green-500/20 text-green-400 border border-green-500/30 rounded-xl text-xs font-bold uppercase">Active</span>
                                        @elseif($purchase->expiry_date->isPast())
                                            <span class="px-3 py-1 bg-red-500/20 text-red-400 border border-red-500/30 rounded-xl text-xs font-bold uppercase">Expired</span>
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
                        <p class="text-gray-400 mb-6">No purchase history found.</p>
                        <a href="{{ route('plans') }}" class="inline-block px-6 py-3 bg-electric-blue text-black font-heading font-bold uppercase text-sm tracking-widest hover:bg-neon-cyan transition duration-300 rounded-xl">
                            Browse Plans
                        </a>
                    </div>
                @endif
            </div>

            <!-- BMI Calculator -->
            <div class="glass-card p-8 rounded-xl">
                <h2 class="text-2xl font-heading font-bold text-white uppercase tracking-wider mb-6 flex items-center">
                    <i class="fa-solid fa-calculator text-electric-blue mr-3"></i> BMI Calculator
                </h2>
                <div class="bg-black/50 p-6 rounded-xl border-2 border-gray-800">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-400 text-xs font-bold uppercase tracking-widest mb-2">Height (cm)</label>
                            <input type="number" id="bmi_height" placeholder="e.g. 175" class="w-full bg-gray-900 border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition">
                        </div>
                        <div>
                            <label class="block text-gray-400 text-xs font-bold uppercase tracking-widest mb-2">Weight (kg)</label>
                            <input type="number" id="bmi_weight" placeholder="e.g. 70" class="w-full bg-gray-900 border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition">
                        </div>
                    </div>
                    <button onclick="calculateBMI()" class="w-full bg-electric-blue text-black font-heading font-bold uppercase text-sm tracking-widest py-3 rounded-xl hover:bg-neon-cyan transition duration-300 shadow-glow-blue">
                        Calculate BMI
                    </button>
                    
                    <div id="bmi_result_container" class="hidden mt-6 text-center border-t border-gray-800 pt-6">
                        <p class="text-gray-400 text-sm mb-2">Your BMI is</p>
                        <h3 class="text-5xl font-heading font-bold text-electric-blue mb-3" id="bmi_value">0.0</h3>
                        <p class="text-white font-bold text-lg" id="bmi_status">Normal</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function calculateBMI() {
        const height = document.getElementById('bmi_height').value;
        const weight = document.getElementById('bmi_weight').value;
        const resultContainer = document.getElementById('bmi_result_container');
        const valueEl = document.getElementById('bmi_value');
        const statusEl = document.getElementById('bmi_status');

        if(height && weight) {
            const hInM = height / 100;
            const bmi = (weight / (hInM * hInM)).toFixed(1);
            
            valueEl.innerText = bmi;
            
            let status = '';
            let colorClass = 'text-green-400';

            if(bmi < 18.5) { status = 'Underweight'; colorClass='text-blue-400'; }
            else if(bmi >= 18.5 && bmi < 24.9) { status = 'Normal Weight'; colorClass='text-green-400'; }
            else if(bmi >= 25 && bmi < 29.9) { status = 'Overweight'; colorClass='text-yellow-400'; }
            else { status = 'Obese'; colorClass='text-red-400'; }

            statusEl.innerText = status;
            statusEl.className = 'font-bold text-lg ' + colorClass;
            resultContainer.classList.remove('hidden');
        } else {
            alert('Please enter both height and weight.');
        }
    }
</script>
@endsection
