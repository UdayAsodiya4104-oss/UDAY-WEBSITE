@extends('layout')

@section('content')
<!-- Page Header -->
<section class="relative py-32 bg-black overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1541534741688-6078c6bfb5c5?q=80&w=2069&auto=format&fit=crop" class="w-full h-full object-cover opacity-20">
        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/90 to-black/80"></div>
    </div>
    <div class="relative z-10 text-center px-4 max-w-7xl mx-auto">
        <h4 class="text-electric-blue font-bold uppercase tracking-widest mb-6 text-lg">Membership Plans</h4>
        <h1 class="text-5xl md:text-7xl font-heading font-bold text-white uppercase tracking-wider mb-8">
            Choose Your <span class="text-transparent bg-clip-text bg-gradient-to-r from-electric-blue to-neon-cyan">Power</span>
        </h1>
        <p class="text-xl md:text-2xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
            Select a plan that matches your ambition. All prices in Indian Rupees (₹). No hidden fees. Cancel anytime.
        </p>
    </div>
</section>

<!-- Pricing Grid -->
<section class="py-24 bg-secondary relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-electric-blue/5 via-transparent to-neon-cyan/5"></div>
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-stretch">
            @foreach($plans as $index => $plan)
            @php
                $isPopular = $index === 1 || $plan->name === 'Pro' || $plan->name === 'Standard';
                $features = is_string($plan->features) ? explode(',', $plan->features) : (is_array($plan->features) ? $plan->features : []);
            @endphp

            <!-- Pricing Card -->
            <div class="glass-card p-8 rounded-xl hover-lift relative {{ $isPopular ? 'border-2 border-electric-blue shadow-glow-blue transform md:scale-105 z-10' : 'border-2 border-gray-800' }}">
                
                @if($isPopular)
                    <div class="absolute top-0 right-0 bg-electric-blue text-black text-xs font-bold px-4 py-2 uppercase tracking-widest transform translate-x-2 -translate-y-2 rounded-xl">
                        Most Popular
                    </div>
                @endif

                <h3 class="text-3xl font-heading font-bold text-white uppercase mb-4">{{ $plan->name }}</h3>
                <div class="mb-6">
                    <span class="text-5xl font-heading font-bold text-electric-blue">₹{{ number_format($plan->price, 0) }}</span>
                    <span class="text-gray-500 text-lg">/month</span>
                </div>

                <p class="text-gray-400 mb-8 border-b border-gray-800 pb-6 leading-relaxed">
                    Perfect for {{ strtolower($plan->name) }} fitness enthusiasts ready to commit to their goals.
                </p>

                <ul class="flex-grow space-y-4 mb-8">
                    @foreach($features as $feature)
                    <li class="flex items-start text-gray-300">
                        <i class="fa-solid fa-check-circle text-electric-blue mr-3 mt-1"></i>
                        <span>{{ trim($feature) }}</span>
                    </li>
                    @endforeach
                </ul>

                @auth
                    @if(Auth::user()->plan_id == $plan->id)
                        <button disabled class="w-full py-4 bg-gray-800 text-gray-400 font-heading font-bold uppercase tracking-widest text-lg rounded-xl cursor-not-allowed">
                            Current Plan
                        </button>
                    @else
                        <a href="{{ route('plans.confirm', $plan->id) }}" class="block w-full py-4 text-center font-heading font-bold uppercase tracking-widest text-lg transition duration-300 rounded-xl {{ $isPopular ? 'bg-electric-blue text-black hover:bg-neon-cyan shadow-glow-blue' : 'bg-transparent border-2 border-electric-blue text-electric-blue hover:bg-electric-blue hover:text-black' }}">
                            Select Plan
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="block w-full py-4 text-center font-heading font-bold uppercase tracking-widest text-lg transition duration-300 rounded-xl {{ $isPopular ? 'bg-electric-blue text-black hover:bg-neon-cyan shadow-glow-blue' : 'bg-transparent border-2 border-electric-blue text-electric-blue hover:bg-electric-blue hover:text-black' }}">
                        Login to Join
                    </a>
                @endauth
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-16 bg-black">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <div class="glass-card p-8 rounded-xl">
            <h3 class="text-2xl font-heading font-bold text-white uppercase mb-6">Frequently Asked Questions</h3>
            <div class="text-left space-y-4 text-gray-400">
                <div>
                    <h4 class="text-electric-blue font-bold mb-2">Are prices in Indian Rupees?</h4>
                    <p class="text-sm">Yes, all prices are displayed in Indian Rupees (₹) and include all applicable taxes.</p>
                </div>
                <div>
                    <h4 class="text-neon-cyan font-bold mb-2">Can I upgrade or downgrade my plan?</h4>
                    <p class="text-sm">Yes, you can upgrade or downgrade your plan at any time from your dashboard. Changes take effect immediately.</p>
                </div>
                <div>
                    <h4 class="text-electric-blue font-bold mb-2">What payment methods do you accept?</h4>
                    <p class="text-sm">We accept all major credit cards, debit cards, UPI, and net banking. All transactions are secure.</p>
                </div>
            </div>
            <div class="mt-8">
                <p class="text-gray-400 mb-4">
                    Have more questions? 
                    <a href="{{ route('contact') }}" class="text-electric-blue font-bold hover:text-neon-cyan transition">
                        Contact our support team
                    </a>
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
