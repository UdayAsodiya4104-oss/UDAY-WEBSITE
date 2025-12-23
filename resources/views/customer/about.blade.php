@extends('layout')

@section('content')
<!-- Hero Section -->
<section class="relative py-32 bg-black overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1574680096145-d05b474e2155?q=80&w=2069&auto=format&fit=crop" class="w-full h-full object-cover opacity-20">
        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/90 to-black/80"></div>
    </div>
    <div class="relative max-w-7xl mx-auto px-6 text-center z-10">
        <h4 class="text-electric-blue font-bold uppercase tracking-widest mb-6 text-lg">Our Story</h4>
        <h1 class="text-5xl md:text-7xl font-heading font-bold text-white uppercase tracking-wider mb-8">
            About <span class="text-transparent bg-clip-text bg-gradient-to-r from-electric-blue to-neon-cyan">Us</span>
        </h1>
        <p class="text-xl md:text-2xl text-gray-300 max-w-4xl mx-auto leading-relaxed">
            We are more than just a gym. We are a sanctuary for those who refuse to settle for average. Join the movement that's transforming lives across India.
        </p>
    </div>
</section>

<!-- Mission & Vision -->
<section class="py-24 bg-secondary relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-electric-blue/5 via-transparent to-neon-cyan/5"></div>
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center mb-24">
            <div class="relative">
                <div class="absolute -top-6 -left-6 w-32 h-32 border-t-4 border-l-4 border-electric-blue opacity-50"></div>
                <div class="absolute -bottom-6 -right-6 w-32 h-32 border-b-4 border-r-4 border-neon-cyan opacity-50"></div>
                <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=2000&auto=format&fit=crop" class="relative rounded-xl shadow-2xl grayscale hover:grayscale-0 transition duration-700 transform hover:-translate-y-2 z-10">
            </div>
            <div>
                <h4 class="text-electric-blue font-bold uppercase tracking-widest mb-4 text-lg">Our Mission</h4>
                <h2 class="text-4xl md:text-5xl font-heading font-bold text-white uppercase mb-6 leading-tight">
                    Empowering Your <span class="text-neon-cyan">Journey</span>
                </h2>
                <p class="text-gray-300 mb-6 leading-relaxed text-lg">
                    Our mission is to provide the ultimate fitness experience by combining state-of-the-art equipment, expert coaching, and a supportive community. We believe that fitness is not just a destination, but a way of life that transforms your body, mind, and spirit.
                </p>
                <p class="text-gray-400 leading-relaxed">
                    Every member who walks through our doors becomes part of a family dedicated to excellence. We're committed to providing personalized attention, cutting-edge facilities, and unwavering support to help you achieve goals you never thought possible.
                </p>
            </div>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div>
                <h4 class="text-neon-cyan font-bold uppercase tracking-widest mb-4 text-lg">Our Vision</h4>
                <h2 class="text-4xl md:text-5xl font-heading font-bold text-white uppercase mb-6 leading-tight">
                    Redefining <span class="text-electric-blue">Fitness</span>
                </h2>
                <p class="text-gray-300 mb-6 leading-relaxed text-lg">
                    To be the leading fitness brand in India, recognized for our commitment to excellence, innovation, and member results. We envision a world where everyone has the tools, motivation, and support to reach their peak potential.
                </p>
                <p class="text-gray-400 leading-relaxed mb-8">
                    Our vision extends beyond physical transformation. We're building a community that celebrates progress, embraces challenges, and creates lasting change. Through our innovative programs and dedicated team, we're setting new standards in the fitness industry.
                </p>
                <ul class="space-y-4">
                    <li class="flex items-center text-gray-200 text-lg">
                        <i class="fa-solid fa-check-circle text-electric-blue mr-4 text-xl"></i> 
                        Industry-Leading Facilities
                    </li>
                    <li class="flex items-center text-gray-200 text-lg">
                        <i class="fa-solid fa-check-circle text-neon-cyan mr-4 text-xl"></i> 
                        Certified Expert Trainers
                    </li>
                    <li class="flex items-center text-gray-200 text-lg">
                        <i class="fa-solid fa-check-circle text-electric-blue mr-4 text-xl"></i> 
                        Personalized Training Programs
                    </li>
                </ul>
            </div>
            <div class="relative">
                <div class="absolute -inset-4 bg-gradient-to-br from-electric-blue/20 to-neon-cyan/20 rounded-xl transform rotate-3 blur-xl"></div>
                <img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?q=80&w=2000&auto=format&fit=crop" class="relative rounded-xl shadow-2xl grayscale hover:grayscale-0 transition duration-700 transform hover:scale-105 z-10">
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-24 bg-black relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-electric-blue/5 to-transparent"></div>
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div class="glass-card p-8 rounded-xl hover-lift">
                <h3 class="text-5xl md:text-6xl font-heading font-bold text-electric-blue mb-4">5+</h3>
                <p class="text-gray-300 uppercase tracking-widest text-sm font-bold">Years Experience</p>
            </div>
            <div class="glass-card p-8 rounded-xl hover-lift">
                <h3 class="text-5xl md:text-6xl font-heading font-bold text-neon-cyan mb-4">{{ \App\Models\User::whereNotNull('plan_id')->count() }}+</h3>
                <p class="text-gray-300 uppercase tracking-widest text-sm font-bold">Active Members</p>
            </div>
            <div class="glass-card p-8 rounded-xl hover-lift">
                <h3 class="text-5xl md:text-6xl font-heading font-bold text-electric-blue mb-4">15+</h3>
                <p class="text-gray-300 uppercase tracking-widest text-sm font-bold">Expert Trainers</p>
            </div>
            <div class="glass-card p-8 rounded-xl hover-lift">
                <h3 class="text-5xl md:text-6xl font-heading font-bold text-neon-cyan mb-4">24/7</h3>
                <p class="text-gray-300 uppercase tracking-widest text-sm font-bold">Access</p>
            </div>
        </div>
    </div>
</section>

<!-- Core Values -->
<section class="py-24 bg-secondary relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="text-center mb-16">
            <h4 class="text-electric-blue font-bold uppercase tracking-widest mb-4">Our Values</h4>
            <h2 class="text-4xl md:text-5xl font-heading font-bold text-white uppercase mb-6">
                What Drives <span class="text-neon-cyan">Us</span>
            </h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="glass-card p-8 rounded-xl hover-lift text-center">
                <div class="w-20 h-20 bg-electric-blue/20 rounded-xl flex items-center justify-center mx-auto mb-6">
                    <i class="fa-solid fa-heart text-4xl text-electric-blue"></i>
                </div>
                <h3 class="text-2xl font-heading font-bold text-white uppercase mb-4">Passion</h3>
                <p class="text-gray-400 leading-relaxed">We're driven by an unwavering passion for fitness and helping others achieve their goals.</p>
            </div>
            
            <div class="glass-card p-8 rounded-xl hover-lift text-center">
                <div class="w-20 h-20 bg-neon-cyan/20 rounded-xl flex items-center justify-center mx-auto mb-6">
                    <i class="fa-solid fa-star text-4xl text-neon-cyan"></i>
                </div>
                <h3 class="text-2xl font-heading font-bold text-white uppercase mb-4">Excellence</h3>
                <p class="text-gray-400 leading-relaxed">We strive for excellence in everything we do, from equipment to training programs.</p>
            </div>
            
            <div class="glass-card p-8 rounded-xl hover-lift text-center">
                <div class="w-20 h-20 bg-electric-blue/20 rounded-xl flex items-center justify-center mx-auto mb-6">
                    <i class="fa-solid fa-users text-4xl text-electric-blue"></i>
                </div>
                <h3 class="text-2xl font-heading font-bold text-white uppercase mb-4">Community</h3>
                <p class="text-gray-400 leading-relaxed">We believe in building a supportive community where everyone can thrive together.</p>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="py-24 bg-black relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="text-center mb-16">
            <h4 class="text-neon-cyan font-bold uppercase tracking-widest mb-4">Our Team</h4>
            <h2 class="text-4xl md:text-5xl font-heading font-bold text-white uppercase mb-6">
                Meet The <span class="text-electric-blue">Elite</span>
            </h2>
            <p class="text-xl text-gray-400 max-w-2xl mx-auto">Our certified trainers bring years of experience and passion to help you succeed.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Trainer 1 -->
            <div class="group relative overflow-hidden rounded-xl glass-card hover-lift">
                <div class="relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1567013127542-490d757e51fc?q=80&w=1000&auto=format&fit=crop" class="w-full h-96 object-cover transition duration-500 group-hover:scale-110 grayscale group-hover:grayscale-0">
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-80"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-heading font-bold text-white uppercase mb-2">Rajesh Kumar</h3>
                    <p class="text-electric-blue text-sm uppercase tracking-widest mb-4">Head Trainer</p>
                    <p class="text-gray-400 text-sm">15+ years of experience in strength training and bodybuilding. IFBB certified professional.</p>
                    <div class="flex gap-3 mt-4">
                        <a href="#" class="w-10 h-10 bg-electric-blue/20 rounded-full flex items-center justify-center text-electric-blue hover:bg-electric-blue hover:text-black transition">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-electric-blue/20 rounded-full flex items-center justify-center text-electric-blue hover:bg-electric-blue hover:text-black transition">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Trainer 2 -->
            <div class="group relative overflow-hidden rounded-xl glass-card hover-lift">
                <div class="relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1611672585731-fa10603fb8c8?q=80&w=1000&auto=format&fit=crop" class="w-full h-96 object-cover transition duration-500 group-hover:scale-110 grayscale group-hover:grayscale-0">
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-80"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-heading font-bold text-white uppercase mb-2">Priya Singh</h3>
                    <p class="text-neon-cyan text-sm uppercase tracking-widest mb-4">Yoga Specialist</p>
                    <p class="text-gray-400 text-sm">Certified yoga instructor with expertise in Vinyasa, Hatha, and Power Yoga. 10+ years of teaching experience.</p>
                    <div class="flex gap-3 mt-4">
                        <a href="#" class="w-10 h-10 bg-neon-cyan/20 rounded-full flex items-center justify-center text-neon-cyan hover:bg-neon-cyan hover:text-black transition">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-neon-cyan/20 rounded-full flex items-center justify-center text-neon-cyan hover:bg-neon-cyan hover:text-black transition">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Trainer 3 -->
            <div class="group relative overflow-hidden rounded-xl glass-card hover-lift">
                <div class="relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1597347343908-2937e7dcc560?q=80&w=1000&auto=format&fit=crop" class="w-full h-96 object-cover transition duration-500 group-hover:scale-110 grayscale group-hover:grayscale-0">
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-80"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-heading font-bold text-white uppercase mb-2">Amit Sharma</h3>
                    <p class="text-electric-blue text-sm uppercase tracking-widest mb-4">CrossFit Coach</p>
                    <p class="text-gray-400 text-sm">Level 3 CrossFit trainer specializing in functional movement and high-intensity training.</p>
                    <div class="flex gap-3 mt-4">
                        <a href="#" class="w-10 h-10 bg-electric-blue/20 rounded-full flex items-center justify-center text-electric-blue hover:bg-electric-blue hover:text-black transition">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-electric-blue/20 rounded-full flex items-center justify-center text-electric-blue hover:bg-electric-blue hover:text-black transition">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-24 bg-gradient-to-br from-black via-secondary to-black relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-electric-blue/10 via-transparent to-neon-cyan/10"></div>
    <div class="max-w-4xl mx-auto px-6 text-center relative z-10">
        <h2 class="text-4xl md:text-5xl font-heading font-bold text-white uppercase tracking-wider mb-8">
            Ready to Join <span class="text-transparent bg-clip-text bg-gradient-to-r from-electric-blue to-neon-cyan">Us</span>?
        </h2>
        <p class="text-xl text-gray-300 mb-12 leading-relaxed">
            Become part of India's premier fitness community and start your transformation today.
        </p>
        <div class="flex flex-col sm:flex-row gap-6 justify-center">
            <a href="{{ route('plans') }}" class="px-12 py-5 bg-electric-blue text-black font-heading font-bold uppercase text-xl tracking-widest hover:bg-neon-cyan transition duration-300 shadow-glow-blue-lg hover-lift rounded-xl">
                View Membership Plans
            </a>
            <a href="{{ route('contact') }}" class="px-12 py-5 glass border-2 border-electric-blue text-electric-blue font-heading font-bold uppercase text-xl tracking-widest hover:bg-electric-blue hover:text-black transition duration-300 hover-lift rounded-xl">
                Contact Us
            </a>
        </div>
    </div>
</section>
@endsection
