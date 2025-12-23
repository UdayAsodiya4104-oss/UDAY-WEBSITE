@extends('layout')

@section('content')
<!-- Page Header -->
<section class="relative py-20 bg-black overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-electric-blue/10 via-transparent to-neon-cyan/10"></div>
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <h1 class="text-4xl md:text-5xl font-heading font-bold text-white uppercase tracking-wider mb-2">
            Confirm <span class="text-transparent bg-clip-text bg-gradient-to-r from-electric-blue to-neon-cyan">Purchase</span>
        </h1>
        <p class="text-gray-400 text-lg">Review your plan details before confirming</p>
    </div>
</section>

<section class="py-12 bg-secondary relative overflow-hidden">
    <div class="max-w-4xl mx-auto px-6 relative z-10">
        <div class="glass-card p-8 rounded-xl mb-8">
            <h2 class="text-2xl font-heading font-bold text-white uppercase mb-6">Plan Details</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div>
                    <p class="text-gray-400 text-sm uppercase tracking-widest mb-2">Plan Name</p>
                    <h3 class="text-3xl font-heading font-bold text-electric-blue uppercase">{{ $plan->name }}</h3>
                </div>
                <div>
                    <p class="text-gray-400 text-sm uppercase tracking-widest mb-2">Price</p>
                    <h3 class="text-3xl font-heading font-bold text-neon-cyan">₹{{ number_format($plan->price, 0) }}</h3>
                    <p class="text-gray-500 text-sm mt-1">per month</p>
                </div>
            </div>

            <div class="mb-8">
                <p class="text-gray-400 text-sm uppercase tracking-widest mb-4">Plan Features</p>
                <ul class="space-y-3">
                    @php
                        $features = is_string($plan->features) ? explode(',', $plan->features) : (is_array($plan->features) ? $plan->features : []);
                    @endphp
                    @foreach($features as $feature)
                    <li class="flex items-start text-gray-300">
                        <i class="fa-solid fa-check-circle text-electric-blue mr-3 mt-1"></i>
                        <span>{{ trim($feature) }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-black/50 p-6 rounded-xl border-2 border-gray-800 mb-8">
                <h4 class="text-white font-bold uppercase mb-4">Membership Terms</h4>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li class="flex items-start">
                        <i class="fa-solid fa-check text-neon-cyan mr-2 mt-1"></i>
                        <span>Membership valid for 30 days from purchase date</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fa-solid fa-check text-neon-cyan mr-2 mt-1"></i>
                        <span>Access to all features included in {{ $plan->name }} plan</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fa-solid fa-check text-neon-cyan mr-2 mt-1"></i>
                        <span>You can upgrade or renew anytime from your dashboard</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fa-solid fa-check text-neon-cyan mr-2 mt-1"></i>
                        <span>All payments are secure and processed safely</span>
                    </li>
                </ul>
            </div>

            <form action="{{ route('plans.buy') }}" method="POST" id="purchaseForm">
                @csrf
                <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                <input type="hidden" name="confirm" value="1">
                
                <div class="flex flex-col sm:flex-row gap-4">
                    <button type="submit" class="flex-1 py-4 bg-electric-blue text-black font-heading font-bold uppercase text-lg tracking-widest hover:bg-neon-cyan transition duration-300 rounded-xl shadow-glow-blue">
                        <i class="fa-solid fa-check mr-2"></i> Confirm Purchase
                    </button>
                    <a href="{{ route('plans') }}" class="flex-1 py-4 bg-transparent border-2 border-gray-800 text-gray-400 font-heading font-bold uppercase text-lg tracking-widest hover:border-electric-blue hover:text-electric-blue transition duration-300 rounded-xl text-center">
                        <i class="fa-solid fa-arrow-left mr-2"></i> Go Back
                    </a>
                </div>
            </form>
        </div>

        <div class="glass-card p-6 rounded-xl">
            <div class="flex items-start">
                <i class="fa-solid fa-shield-halved text-electric-blue text-2xl mr-4"></i>
                <div>
                    <h4 class="text-white font-bold uppercase mb-2">Secure Payment</h4>
                    <p class="text-gray-400 text-sm">Your payment information is encrypted and secure. We use industry-standard security measures to protect your data.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

