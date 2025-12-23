@extends('layout')

@section('content')
<!-- Hero Section -->
<section class="relative py-32 bg-black overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=2070&auto=format&fit=crop" class="w-full h-full object-cover opacity-20">
        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/90 to-black/80"></div>
    </div>
    <div class="relative z-10 text-center px-4 max-w-7xl mx-auto">
        <h4 class="text-electric-blue font-bold uppercase tracking-widest mb-6 text-lg">Our Services</h4>
        <h1 class="text-5xl md:text-7xl font-heading font-bold text-white uppercase tracking-wider mb-8">
            Premium <span class="text-transparent bg-clip-text bg-gradient-to-r from-electric-blue to-neon-cyan">Fitness</span> Services
        </h1>
        <p class="text-xl md:text-2xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
            Comprehensive fitness solutions designed to help you achieve your goals, no matter where you are in your fitness journey.
        </p>
    </div>
</section>

<!-- Main Services Grid -->
<section class="py-24 bg-secondary relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-electric-blue/5 via-transparent to-neon-cyan/5"></div>
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
            <!-- Personal Training -->
            <div class="glass-card p-8 rounded-xl hover-lift group">
                <div class="w-20 h-20 bg-electric-blue/20 rounded-xl flex items-center justify-center mb-6 group-hover:bg-electric-blue/40 transition duration-300">
                    <i class="fa-solid fa-user-tie text-4xl text-electric-blue"></i>
                </div>
                <h3 class="text-2xl font-heading font-bold text-white uppercase mb-4">Personal Training</h3>
                <p class="text-gray-400 mb-6 leading-relaxed">One-on-one sessions with certified trainers tailored to your specific goals and fitness level.</p>
                <ul class="space-y-2 mb-6">
                    <li class="flex items-center text-gray-300 text-sm">
                        <i class="fa-solid fa-check text-electric-blue mr-2"></i> Customized workout plans
                    </li>
                    <li class="flex items-center text-gray-300 text-sm">
                        <i class="fa-solid fa-check text-electric-blue mr-2"></i> Form correction & technique
                    </li>
                    <li class="flex items-center text-gray-300 text-sm">
                        <i class="fa-solid fa-check text-electric-blue mr-2"></i> Progress tracking
                    </li>
                </ul>
                <a href="{{ route('contact') }}" class="inline-flex items-center text-electric-blue font-bold uppercase text-sm tracking-widest hover:text-neon-cyan transition">
                    Learn More <i class="fa-solid fa-arrow-right ml-2"></i>
                </a>
            </div>

            <!-- Group Classes -->
            <div class="glass-card p-8 rounded-xl hover-lift group">
                <div class="w-20 h-20 bg-neon-cyan/20 rounded-xl flex items-center justify-center mb-6 group-hover:bg-neon-cyan/40 transition duration-300">
                    <i class="fa-solid fa-users text-4xl text-neon-cyan"></i>
                </div>
                <h3 class="text-2xl font-heading font-bold text-white uppercase mb-4">Group Classes</h3>
                <p class="text-gray-400 mb-6 leading-relaxed">High-energy group fitness classes designed to keep you motivated and engaged.</p>
                <ul class="space-y-2 mb-6">
                    <li class="flex items-center text-gray-300 text-sm">
                        <i class="fa-solid fa-check text-neon-cyan mr-2"></i> HIIT & Cardio sessions
                    </li>
                    <li class="flex items-center text-gray-300 text-sm">
                        <i class="fa-solid fa-check text-neon-cyan mr-2"></i> Yoga & Pilates
                    </li>
                    <li class="flex items-center text-gray-300 text-sm">
                        <i class="fa-solid fa-check text-neon-cyan mr-2"></i> Zumba & Dance fitness
                    </li>
                </ul>
                <a href="{{ route('contact') }}" class="inline-flex items-center text-neon-cyan font-bold uppercase text-sm tracking-widest hover:text-electric-blue transition">
                    Learn More <i class="fa-solid fa-arrow-right ml-2"></i>
                </a>
            </div>

            <!-- Nutrition Counseling -->
            <div class="glass-card p-8 rounded-xl hover-lift group">
                <div class="w-20 h-20 bg-electric-blue/20 rounded-xl flex items-center justify-center mb-6 group-hover:bg-electric-blue/40 transition duration-300">
                    <i class="fa-solid fa-bowl-food text-4xl text-electric-blue"></i>
                </div>
                <h3 class="text-2xl font-heading font-bold text-white uppercase mb-4">Nutrition Counseling</h3>
                <p class="text-gray-400 mb-6 leading-relaxed">Expert nutrition guidance and personalized meal plans to fuel your fitness journey.</p>
                <ul class="space-y-2 mb-6">
                    <li class="flex items-center text-gray-300 text-sm">
                        <i class="fa-solid fa-check text-electric-blue mr-2"></i> Custom meal plans
                    </li>
                    <li class="flex items-center text-gray-300 text-sm">
                        <i class="fa-solid fa-check text-electric-blue mr-2"></i> Macro tracking
                    </li>
                    <li class="flex items-center text-gray-300 text-sm">
                        <i class="fa-solid fa-check text-electric-blue mr-2"></i> Supplement guidance
                    </li>
                </ul>
                <a href="{{ route('contact') }}" class="inline-flex items-center text-electric-blue font-bold uppercase text-sm tracking-widest hover:text-neon-cyan transition">
                    Learn More <i class="fa-solid fa-arrow-right ml-2"></i>
                </a>
            </div>

            <!-- Body Composition Analysis -->
            <div class="glass-card p-8 rounded-xl hover-lift group">
                <div class="w-20 h-20 bg-neon-cyan/20 rounded-xl flex items-center justify-center mb-6 group-hover:bg-neon-cyan/40 transition duration-300">
                    <i class="fa-solid fa-chart-line text-4xl text-neon-cyan"></i>
                </div>
                <h3 class="text-2xl font-heading font-bold text-white uppercase mb-4">Body Analysis</h3>
                <p class="text-gray-400 mb-6 leading-relaxed">Advanced body composition analysis to track your progress accurately.</p>
                <ul class="space-y-2 mb-6">
                    <li class="flex items-center text-gray-300 text-sm">
                        <i class="fa-solid fa-check text-neon-cyan mr-2"></i> BMI & body fat %
                    </li>
                    <li class="flex items-center text-gray-300 text-sm">
                        <i class="fa-solid fa-check text-neon-cyan mr-2"></i> Muscle mass tracking
                    </li>
                    <li class="flex items-center text-gray-300 text-sm">
                        <i class="fa-solid fa-check text-neon-cyan mr-2"></i> Progress reports
                    </li>
                </ul>
                <a href="{{ route('contact') }}" class="inline-flex items-center text-neon-cyan font-bold uppercase text-sm tracking-widest hover:text-electric-blue transition">
                    Learn More <i class="fa-solid fa-arrow-right ml-2"></i>
                </a>
            </div>

            <!-- Recovery Services -->
            <div class="glass-card p-8 rounded-xl hover-lift group">
                <div class="w-20 h-20 bg-electric-blue/20 rounded-xl flex items-center justify-center mb-6 group-hover:bg-electric-blue/40 transition duration-300">
                    <i class="fa-solid fa-spa text-4xl text-electric-blue"></i>
                </div>
                <h3 class="text-2xl font-heading font-bold text-white uppercase mb-4">Recovery Services</h3>
                <p class="text-gray-400 mb-6 leading-relaxed">Essential recovery services to help your body heal and perform at its best.</p>
                <ul class="space-y-2 mb-6">
                    <li class="flex items-center text-gray-300 text-sm">
                        <i class="fa-solid fa-check text-electric-blue mr-2"></i> Massage therapy
                    </li>
                    <li class="flex items-center text-gray-300 text-sm">
                        <i class="fa-solid fa-check text-electric-blue mr-2"></i> Stretching sessions
                    </li>
                    <li class="flex items-center text-gray-300 text-sm">
                        <i class="fa-solid fa-check text-electric-blue mr-2"></i> Foam rolling
                    </li>
                </ul>
                <a href="{{ route('contact') }}" class="inline-flex items-center text-electric-blue font-bold uppercase text-sm tracking-widest hover:text-neon-cyan transition">
                    Learn More <i class="fa-solid fa-arrow-right ml-2"></i>
                </a>
            </div>

            <!-- 24/7 Access -->
            <div class="glass-card p-8 rounded-xl hover-lift group">
                <div class="w-20 h-20 bg-neon-cyan/20 rounded-xl flex items-center justify-center mb-6 group-hover:bg-neon-cyan/40 transition duration-300">
                    <i class="fa-solid fa-clock text-4xl text-neon-cyan"></i>
                </div>
                <h3 class="text-2xl font-heading font-bold text-white uppercase mb-4">24/7 Access</h3>
                <p class="text-gray-400 mb-6 leading-relaxed">Train on your schedule with round-the-clock access to our premium facilities.</p>
                <ul class="space-y-2 mb-6">
                    <li class="flex items-center text-gray-300 text-sm">
                        <i class="fa-solid fa-check text-neon-cyan mr-2"></i> Anytime access
                    </li>
                    <li class="flex items-center text-gray-300 text-sm">
                        <i class="fa-solid fa-check text-neon-cyan mr-2"></i> Secure entry system
                    </li>
                    <li class="flex items-center text-gray-300 text-sm">
                        <i class="fa-solid fa-check text-neon-cyan mr-2"></i> Premium amenities
                    </li>
                </ul>
                <a href="{{ route('plans') }}" class="inline-flex items-center text-neon-cyan font-bold uppercase text-sm tracking-widest hover:text-electric-blue transition">
                    View Plans <i class="fa-solid fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Equipment Section -->
<section class="py-24 bg-black relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="text-center mb-16">
            <h4 class="text-electric-blue font-bold uppercase tracking-widest mb-4">Premium Equipment</h4>
            <h2 class="text-4xl md:text-5xl font-heading font-bold text-white uppercase mb-6">
                World-Class <span class="text-neon-cyan">Facilities</span>
            </h2>
            <p class="text-xl text-gray-400 max-w-2xl mx-auto">State-of-the-art equipment from leading fitness brands</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="glass-card p-6 rounded-xl text-center hover-lift">
                <i class="fa-solid fa-dumbbell text-5xl text-electric-blue mb-4"></i>
                <h3 class="text-xl font-heading font-bold text-white uppercase mb-2">Free Weights</h3>
                <p class="text-gray-400 text-sm">Complete range of dumbbells, barbells, and plates</p>
            </div>
            <div class="glass-card p-6 rounded-xl text-center hover-lift">
                <i class="fa-solid fa-dumbbell text-5xl text-neon-cyan mb-4"></i>
                <h3 class="text-xl font-heading font-bold text-white uppercase mb-2">Cardio Machines</h3>
                <p class="text-gray-400 text-sm">Treadmills, ellipticals, bikes, and rowing machines</p>
            </div>
            <div class="glass-card p-6 rounded-xl text-center hover-lift">
                <i class="fa-solid fa-dumbbell text-5xl text-electric-blue mb-4"></i>
                <h3 class="text-xl font-heading font-bold text-white uppercase mb-2">Strength Equipment</h3>
                <p class="text-gray-400 text-sm">Cable machines, Smith machines, and functional trainers</p>
            </div>
            <div class="glass-card p-6 rounded-xl text-center hover-lift">
                <i class="fa-solid fa-dumbbell text-5xl text-neon-cyan mb-4"></i>
                <h3 class="text-xl font-heading font-bold text-white uppercase mb-2">Functional Zone</h3>
                <p class="text-gray-400 text-sm">TRX, battle ropes, kettlebells, and more</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-24 bg-gradient-to-br from-black via-secondary to-black relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-electric-blue/10 via-transparent to-neon-cyan/10"></div>
    <div class="max-w-4xl mx-auto px-6 text-center relative z-10">
        <h2 class="text-4xl md:text-5xl font-heading font-bold text-white uppercase tracking-wider mb-8">
            Ready to Experience <span class="text-transparent bg-clip-text bg-gradient-to-r from-electric-blue to-neon-cyan">Premium Fitness</span>?
        </h2>
        <p class="text-xl text-gray-300 mb-12 leading-relaxed">
            Join thousands of members who have transformed their lives with our comprehensive fitness services.
        </p>
        <div class="flex flex-col sm:flex-row gap-6 justify-center">
            <a href="{{ route('plans') }}" class="px-12 py-5 bg-electric-blue text-black font-heading font-bold uppercase text-xl tracking-widest hover:bg-neon-cyan transition duration-300 shadow-glow-blue-lg hover-lift rounded-xl">
                View Membership Plans
            </a>
            <a href="{{ route('contact') }}" class="px-12 py-5 glass border-2 border-electric-blue text-electric-blue font-heading font-bold uppercase text-xl tracking-widest hover:bg-electric-blue hover:text-black transition duration-300 hover-lift rounded-xl">
                Schedule a Tour
            </a>
        </div>
    </div>
</section>
@endsection

