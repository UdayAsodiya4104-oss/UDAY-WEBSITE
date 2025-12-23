@extends('layout')

@section('content')
<!-- Cinematic Hero Section -->
<section class="relative h-screen flex items-center justify-center -mt-20 overflow-hidden">
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=2070&auto=format&fit=crop" alt="Premium Gym Background" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-black via-black/80 to-black/60"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent"></div>
    </div>

    <!-- Content -->
    <div class="relative z-10 w-full max-w-7xl mx-auto px-6 mt-20">
        <div class="text-center max-w-5xl mx-auto">
            <h4 class="text-electric-blue font-bold uppercase tracking-widest mb-6 text-lg animate-pulse">Welcome to Elite Fitness</h4>
            <h1 class="text-6xl md:text-8xl lg:text-9xl font-heading font-bold text-white uppercase leading-none mb-8">
                Unleash <br> Your <span class="text-transparent bg-clip-text bg-gradient-to-r from-electric-blue via-neon-cyan to-electric-blue">Potential</span>
            </h1>
            <p class="text-xl md:text-2xl text-gray-300 font-light mb-12 max-w-3xl mx-auto leading-relaxed">
                Join India's premier fitness revolution. Elite equipment, certified trainers, and personalized coaching that transforms lives.
            </p>
            <div class="flex flex-col sm:flex-row gap-6 justify-center mb-16">
                <a href="{{ route('plans') }}" class="px-12 py-5 bg-electric-blue text-black font-heading font-bold uppercase text-lg tracking-widest hover:bg-neon-cyan transition duration-300 shadow-glow-blue-lg hover-lift rounded-xl">
                    Join Now
                </a>
                <a href="{{ route('plans') }}" class="px-12 py-5 glass border-2 border-electric-blue text-electric-blue font-heading font-bold uppercase text-lg tracking-widest hover:bg-electric-blue hover:text-black transition duration-300 hover-lift rounded-xl">
                    View Plans
                </a>
            </div>
            
            <!-- Gym Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto">
                <div class="glass-card p-6 rounded-xl hover-lift">
                    <div class="text-4xl font-heading font-bold text-electric-blue mb-2">{{ \App\Models\User::whereNotNull('plan_id')->count() }}+</div>
                    <div class="text-sm uppercase tracking-widest text-gray-400">Active Members</div>
                </div>
                <div class="glass-card p-6 rounded-xl hover-lift">
                    <div class="text-4xl font-heading font-bold text-neon-cyan mb-2">{{ \App\Models\User::where('role', 'admin')->count() > 0 ? '15+' : '10+' }}</div>
                    <div class="text-sm uppercase tracking-widest text-gray-400">Certified Trainers</div>
                </div>
                <div class="glass-card p-6 rounded-xl hover-lift">
                    <div class="text-4xl font-heading font-bold text-electric-blue mb-2">24/7</div>
                    <div class="text-sm uppercase tracking-widest text-gray-400">Access</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scroll Indicator -->
    <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 z-10 animate-bounce">
        <i class="fa-solid fa-chevron-down text-electric-blue text-2xl"></i>
    </div>
</section>

<!-- Training Categories Section -->
<section class="py-24 bg-black relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-electric-blue/5 to-transparent"></div>
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="text-center mb-16">
            <h4 class="text-electric-blue font-bold uppercase tracking-widest mb-4">Training Programs</h4>
            <h2 class="text-4xl md:text-5xl font-heading font-bold text-white uppercase mb-6">Choose Your <span class="text-neon-cyan">Path</span></h2>
            <p class="text-xl text-gray-400 max-w-2xl mx-auto">Specialized training programs designed for every fitness level</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Weightlifting Card -->
            <div class="glass-card p-8 rounded-xl hover-lift group relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-electric-blue/20 rounded-full blur-3xl group-hover:bg-electric-blue/40 transition duration-500"></div>
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-electric-blue/20 rounded-xl flex items-center justify-center mb-6 group-hover:bg-electric-blue/40 transition duration-300">
                        <i class="fa-solid fa-dumbbell text-3xl text-electric-blue"></i>
                    </div>
                    <h3 class="text-2xl font-heading font-bold text-white uppercase mb-4">Weightlifting</h3>
                    <p class="text-gray-400 mb-6 leading-relaxed">Build strength and muscle mass with our professional-grade equipment and expert guidance.</p>
                    <div class="flex items-center text-electric-blue font-bold uppercase text-sm tracking-widest group-hover:text-neon-cyan transition">
                        Explore <i class="fa-solid fa-arrow-right ml-2"></i>
                    </div>
                </div>
            </div>
            
            <!-- Cardio & HIIT Card -->
            <div class="glass-card p-8 rounded-xl hover-lift group relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-neon-cyan/20 rounded-full blur-3xl group-hover:bg-neon-cyan/40 transition duration-500"></div>
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-neon-cyan/20 rounded-xl flex items-center justify-center mb-6 group-hover:bg-neon-cyan/40 transition duration-300">
                        <i class="fa-solid fa-person-running text-3xl text-neon-cyan"></i>
                    </div>
                    <h3 class="text-2xl font-heading font-bold text-white uppercase mb-4">Cardio & HIIT</h3>
                    <p class="text-gray-400 mb-6 leading-relaxed">High-intensity interval training to boost endurance, burn calories, and improve cardiovascular health.</p>
                    <div class="flex items-center text-neon-cyan font-bold uppercase text-sm tracking-widest group-hover:text-electric-blue transition">
                        Explore <i class="fa-solid fa-arrow-right ml-2"></i>
                    </div>
                </div>
            </div>
            
            <!-- Yoga Card -->
            <div class="glass-card p-8 rounded-xl hover-lift group relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-electric-blue/20 rounded-full blur-3xl group-hover:bg-electric-blue/40 transition duration-500"></div>
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-electric-blue/20 rounded-xl flex items-center justify-center mb-6 group-hover:bg-electric-blue/40 transition duration-300">
                        <i class="fa-solid fa-spa text-3xl text-electric-blue"></i>
                    </div>
                    <h3 class="text-2xl font-heading font-bold text-white uppercase mb-4">Yoga</h3>
                    <p class="text-gray-400 mb-6 leading-relaxed">Find balance, flexibility, and inner peace with our guided yoga sessions for all levels.</p>
                    <div class="flex items-center text-electric-blue font-bold uppercase text-sm tracking-widest group-hover:text-neon-cyan transition">
                        Explore <i class="fa-solid fa-arrow-right ml-2"></i>
                    </div>
                </div>
            </div>
            
            <!-- Strength Training Card -->
            <div class="glass-card p-8 rounded-xl hover-lift group relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-neon-cyan/20 rounded-full blur-3xl group-hover:bg-neon-cyan/40 transition duration-500"></div>
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-neon-cyan/20 rounded-xl flex items-center justify-center mb-6 group-hover:bg-neon-cyan/40 transition duration-300">
                        <i class="fa-solid fa-fire text-3xl text-neon-cyan"></i>
                    </div>
                    <h3 class="text-2xl font-heading font-bold text-white uppercase mb-4">Strength Training</h3>
                    <p class="text-gray-400 mb-6 leading-relaxed">Comprehensive strength programs designed to maximize power, stability, and functional movement.</p>
                    <div class="flex items-center text-neon-cyan font-bold uppercase text-sm tracking-widest group-hover:text-electric-blue transition">
                        Explore <i class="fa-solid fa-arrow-right ml-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Us Section -->
<section class="py-24 bg-secondary relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-electric-blue/5 via-transparent to-neon-cyan/5"></div>
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="relative">
                <div class="absolute -top-6 -left-6 w-32 h-32 border-t-4 border-l-4 border-electric-blue opacity-50"></div>
                <div class="absolute -bottom-6 -right-6 w-32 h-32 border-b-4 border-r-4 border-neon-cyan opacity-50"></div>
                <img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?q=80&w=1000&auto=format&fit=crop" alt="Gym Interior" class="w-full h-full object-cover rounded-xl grayscale hover:grayscale-0 transition duration-700 relative z-10">
            </div>
            <div>
                <h4 class="text-electric-blue font-bold uppercase tracking-widest mb-4 text-lg">About Us</h4>
                <h2 class="text-4xl md:text-5xl font-heading font-bold text-white uppercase mb-8 leading-tight">
                    Mission & <span class="text-neon-cyan">Vision</span>
                </h2>
                <p class="text-gray-300 mb-6 leading-relaxed text-lg">
                    At GymApp, we're not just a gym—we're a movement. Our mission is to empower every individual to unlock their true potential through world-class facilities, certified trainers, and personalized fitness solutions.
                </p>
                <p class="text-gray-400 mb-8 leading-relaxed">
                    We believe fitness is a journey, not a destination. Whether you're taking your first step or training for competition, our state-of-the-art equipment, expert guidance, and supportive community are here to elevate your journey.
                </p>
                <ul class="space-y-4 mb-10">
                    <li class="flex items-center text-gray-200 text-lg">
                        <i class="fa-solid fa-check-circle text-electric-blue mr-4 text-xl"></i> 
                        Certified Expert Trainers with 10+ Years Experience
                    </li>
                    <li class="flex items-center text-gray-200 text-lg">
                        <i class="fa-solid fa-check-circle text-neon-cyan mr-4 text-xl"></i> 
                        State-of-the-Art Equipment from Leading Brands
                    </li>
                    <li class="flex items-center text-gray-200 text-lg">
                        <i class="fa-solid fa-check-circle text-electric-blue mr-4 text-xl"></i> 
                        Personalized Diet & Workout Plans
                    </li>
                    <li class="flex items-center text-gray-200 text-lg">
                        <i class="fa-solid fa-check-circle text-neon-cyan mr-4 text-xl"></i> 
                        24/7 Access with Premium Amenities
                    </li>
                </ul>
                <a href="{{ route('about') }}" class="inline-flex items-center text-electric-blue font-bold uppercase tracking-widest border-b-2 border-electric-blue pb-2 hover:text-neon-cyan hover:border-neon-cyan transition duration-300">
                    Read More About Us <i class="fa-solid fa-arrow-right ml-3"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="py-24 bg-black relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-electric-blue/5 to-transparent"></div>
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="text-center mb-16">
            <h4 class="text-neon-cyan font-bold uppercase tracking-widest mb-4">Why Choose Us</h4>
            <h2 class="text-4xl md:text-5xl font-heading font-bold text-white uppercase mb-6">
                Your Success is <span class="text-electric-blue">Our Mission</span>
            </h2>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <div class="space-y-8">
                <div class="glass-card p-8 rounded-xl hover-lift group">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-16 h-16 bg-electric-blue/20 rounded-xl flex items-center justify-center text-electric-blue text-2xl group-hover:bg-electric-blue/40 transition duration-300">
                            <i class="fa-solid fa-certificate"></i>
                        </div>
                        <div class="ml-6">
                            <h3 class="text-2xl font-heading font-bold text-white uppercase mb-3">Certified Trainers</h3>
                            <p class="text-gray-400 leading-relaxed">Our trainers hold international certifications and bring years of experience to help you achieve your fitness goals safely and effectively.</p>
                        </div>
                    </div>
                </div>
                
                <div class="glass-card p-8 rounded-xl hover-lift group">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-16 h-16 bg-neon-cyan/20 rounded-xl flex items-center justify-center text-neon-cyan text-2xl group-hover:bg-neon-cyan/40 transition duration-300">
                            <i class="fa-solid fa-user-tie"></i>
                        </div>
                        <div class="ml-6">
                            <h3 class="text-2xl font-heading font-bold text-white uppercase mb-3">Personalized Coaching</h3>
                            <p class="text-gray-400 leading-relaxed">Every member receives a customized workout and nutrition plan tailored to their specific goals, fitness level, and lifestyle.</p>
                        </div>
                    </div>
                </div>
                
                <div class="glass-card p-8 rounded-xl hover-lift group">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-16 h-16 bg-electric-blue/20 rounded-xl flex items-center justify-center text-electric-blue text-2xl group-hover:bg-electric-blue/40 transition duration-300">
                            <i class="fa-solid fa-chart-line"></i>
                        </div>
                        <div class="ml-6">
                            <h3 class="text-2xl font-heading font-bold text-white uppercase mb-3">Progress Tracking</h3>
                            <p class="text-gray-400 leading-relaxed">Advanced analytics and tracking tools help you monitor your progress, set goals, and stay motivated throughout your fitness journey.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Testimonial Card -->
            <div class="glass-card p-10 rounded-xl flex flex-col justify-center hover-lift">
                <div class="mb-8">
                    <i class="fa-solid fa-quote-left text-5xl text-electric-blue opacity-50"></i>
                </div>
                <blockquote class="text-2xl text-white font-medium italic mb-8 leading-relaxed">
                    "GymApp transformed my life. The trainers are incredible, the equipment is top-notch, and the personalized diet plan helped me achieve results I never thought possible. This isn't just a gym—it's a lifestyle."
                </blockquote>
                <div class="flex items-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-electric-blue to-neon-cyan rounded-full mr-6 flex items-center justify-center text-white font-bold text-xl">
                        RS
                    </div>
                    <div>
                        <h4 class="text-white font-bold uppercase text-lg">Rahul Sharma</h4>
                        <p class="text-electric-blue text-sm uppercase tracking-widest">Professional Athlete</p>
                        <div class="flex mt-2">
                            <i class="fa-solid fa-star text-yellow-400"></i>
                            <i class="fa-solid fa-star text-yellow-400"></i>
                            <i class="fa-solid fa-star text-yellow-400"></i>
                            <i class="fa-solid fa-star text-yellow-400"></i>
                            <i class="fa-solid fa-star text-yellow-400"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Membership Plans Preview Section -->
<section class="py-24 bg-secondary relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-electric-blue/5 via-transparent to-neon-cyan/5"></div>
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="text-center mb-16">
            <h4 class="text-electric-blue font-bold uppercase tracking-widest mb-4">Membership Plans</h4>
            <h2 class="text-4xl md:text-5xl font-heading font-bold text-white uppercase mb-6">
                Choose Your <span class="text-neon-cyan">Plan</span>
            </h2>
            <p class="text-xl text-gray-400 max-w-2xl mx-auto">Flexible membership options designed for every fitness enthusiast</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            @php
                $plans = \App\Models\Plan::take(3)->get();
                $planNames = ['Basic', 'Pro', 'Elite'];
            @endphp
            @foreach($plans as $index => $plan)
            @php
                $isPopular = $index === 1; // Middle plan is popular
                $planName = $planNames[$index] ?? $plan->name;
            @endphp
            <div class="glass-card p-8 rounded-xl hover-lift relative {{ $isPopular ? 'border-2 border-electric-blue shadow-glow-blue' : '' }}">
                @if($isPopular)
                    <div class="absolute top-0 right-0 bg-electric-blue text-black text-xs font-bold px-4 py-2 uppercase tracking-widest transform translate-x-2 -translate-y-2">
                        Most Popular
                    </div>
                @endif
                
                <h3 class="text-3xl font-heading font-bold text-white uppercase mb-4">{{ $planName }}</h3>
                <div class="mb-6">
                    <span class="text-5xl font-heading font-bold text-electric-blue">₹{{ number_format($plan->price, 0) }}</span>
                    <span class="text-gray-500 text-lg">/month</span>
                </div>
                
                <p class="text-gray-400 mb-8 border-b border-gray-800 pb-6">
                    Perfect for {{ strtolower($planName) }} fitness enthusiasts ready to commit.
                </p>
                
                <ul class="space-y-4 mb-8">
                    @php
                        $features = is_string($plan->features) ? explode(',', $plan->features) : (is_array($plan->features) ? $plan->features : []);
                    @endphp
                    @foreach(array_slice($features, 0, 4) as $feature)
                    <li class="flex items-start text-gray-300">
                        <i class="fa-solid fa-check-circle text-electric-blue mr-3 mt-1"></i>
                        <span>{{ trim($feature) }}</span>
                    </li>
                    @endforeach
                </ul>
                
                <a href="{{ route('plans') }}" class="block w-full py-4 text-center font-heading font-bold uppercase tracking-widest transition duration-300 {{ $isPopular ? 'bg-electric-blue text-black hover:bg-neon-cyan' : 'bg-transparent border-2 border-electric-blue text-electric-blue hover:bg-electric-blue hover:text-black' }}">
                    View Details
                </a>
            </div>
            @endforeach
        </div>
        
        <div class="text-center">
            <a href="{{ route('plans') }}" class="inline-flex items-center text-electric-blue font-bold uppercase tracking-widest hover:text-neon-cyan transition">
                View All Plans <i class="fa-solid fa-arrow-right ml-3"></i>
            </a>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-24 bg-black relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="text-center mb-16">
            <h4 class="text-neon-cyan font-bold uppercase tracking-widest mb-4">Testimonials</h4>
            <h2 class="text-4xl md:text-5xl font-heading font-bold text-white uppercase mb-6">
                What Our <span class="text-electric-blue">Members Say</span>
            </h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @php
                $testimonials = [
                    ['name' => 'Priya Patel', 'role' => 'Fitness Enthusiast', 'text' => 'The personalized workout routines and diet plans have been game-changers. I\'ve lost 15kg in 3 months!'],
                    ['name' => 'Arjun Mehta', 'role' => 'Bodybuilder', 'text' => 'Best gym in the city! The trainers know their stuff and the equipment is always maintained perfectly.'],
                    ['name' => 'Sneha Reddy', 'role' => 'Yoga Instructor', 'text' => 'The yoga sessions are incredible. The peaceful environment and expert guidance help me find my center every day.'],
                ];
            @endphp
            @foreach($testimonials as $testimonial)
            <div class="glass-card p-8 rounded-xl hover-lift">
                <div class="flex mb-6">
                    @for($i = 0; $i < 5; $i++)
                        <i class="fa-solid fa-star text-yellow-400"></i>
                    @endfor
                </div>
                <p class="text-gray-300 mb-6 leading-relaxed italic">"{{ $testimonial['text'] }}"</p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gradient-to-br from-electric-blue to-neon-cyan rounded-full mr-4 flex items-center justify-center text-white font-bold">
                        {{ substr($testimonial['name'], 0, 1) }}
                    </div>
                    <div>
                        <h4 class="text-white font-bold uppercase">{{ $testimonial['name'] }}</h4>
                        <p class="text-electric-blue text-sm uppercase tracking-widest">{{ $testimonial['role'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Final CTA Section -->
<section class="py-24 bg-gradient-to-br from-black via-secondary to-black relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-electric-blue/10 via-transparent to-neon-cyan/10"></div>
    <div class="max-w-4xl mx-auto px-6 text-center relative z-10">
        <h2 class="text-4xl md:text-6xl font-heading font-bold text-white uppercase tracking-wider mb-8">
            Ready to <span class="text-transparent bg-clip-text bg-gradient-to-r from-electric-blue to-neon-cyan">Transform</span>?
        </h2>
        <p class="text-xl md:text-2xl text-gray-300 mb-12 leading-relaxed">
            Join thousands of members who have transformed their lives. Your fitness journey starts today.
        </p>
        <div class="flex flex-col sm:flex-row gap-6 justify-center mb-16">
            <a href="{{ route('plans') }}" class="px-12 py-5 bg-electric-blue text-black font-heading font-bold uppercase text-xl tracking-widest hover:bg-neon-cyan transition duration-300 shadow-glow-blue-lg hover-lift rounded-xl">
                Start Your Journey
            </a>
            <a href="{{ route('contact') }}" class="px-12 py-5 glass border-2 border-electric-blue text-electric-blue font-heading font-bold uppercase text-xl tracking-widest hover:bg-electric-blue hover:text-black transition duration-300 hover-lift rounded-xl">
                Contact Us
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-16">
            <div class="text-center">
                <i class="fa-solid fa-dumbbell text-4xl text-electric-blue mb-4"></i>
                <h4 class="text-white font-bold uppercase mb-2">Train</h4>
                <p class="text-gray-400 text-sm">Professional Equipment</p>
            </div>
            <div class="text-center">
                <i class="fa-solid fa-bowl-food text-4xl text-neon-cyan mb-4"></i>
                <h4 class="text-white font-bold uppercase mb-2">Eat</h4>
                <p class="text-gray-400 text-sm">Personalized Nutrition</p>
            </div>
            <div class="text-center">
                <i class="fa-solid fa-trophy text-4xl text-electric-blue mb-4"></i>
                <h4 class="text-white font-bold uppercase mb-2">Achieve</h4>
                <p class="text-gray-400 text-sm">Your Goals</p>
            </div>
        </div>
    </div>
</section>
@endsection
