@extends('layout')

@section('content')
<!-- Page Header -->
<section class="relative py-32 bg-black overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1596357395217-80de13130e92?q=80&w=2071&auto=format&fit=crop" class="w-full h-full object-cover opacity-20">
        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/90 to-black/80"></div>
    </div>
    <div class="relative z-10 text-center px-4 max-w-7xl mx-auto">
        <h4 class="text-electric-blue font-bold uppercase tracking-widest mb-6 text-lg">Get In Touch</h4>
        <h1 class="text-5xl md:text-7xl font-heading font-bold text-white uppercase tracking-wider mb-8">
            Contact <span class="text-transparent bg-clip-text bg-gradient-to-r from-electric-blue to-neon-cyan">Us</span>
        </h1>
        <p class="text-xl md:text-2xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
            Have questions? We're here to help you crush your goals. Reach out to our team anytime.
        </p>
    </div>
</section>

<section class="py-24 bg-secondary relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-electric-blue/5 via-transparent to-neon-cyan/5"></div>
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Contact Info -->
            <div class="glass-card p-10 rounded-xl hover-lift">
                <h3 class="text-3xl font-heading font-bold text-white uppercase tracking-wider mb-10">Contact Information</h3>
                
                <div class="space-y-8">
                    <div class="flex items-start group">
                        <div class="w-16 h-16 bg-electric-blue/20 rounded-xl flex items-center justify-center text-electric-blue text-2xl mr-6 flex-shrink-0 group-hover:bg-electric-blue/40 transition duration-300">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <h4 class="text-xl font-heading font-bold text-white uppercase mb-2">Our Location</h4>
                            <p class="text-gray-300 text-lg leading-relaxed">123 Fitness Avenue, Sector 5<br>New Delhi, Delhi 110001<br>India</p>
                        </div>
                    </div>

                    <div class="flex items-start group">
                        <div class="w-16 h-16 bg-neon-cyan/20 rounded-xl flex items-center justify-center text-neon-cyan text-2xl mr-6 flex-shrink-0 group-hover:bg-neon-cyan/40 transition duration-300">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <h4 class="text-xl font-heading font-bold text-white uppercase mb-2">Email Us</h4>
                            <p class="text-gray-300 text-lg">support@gymapp.in</p>
                            <p class="text-gray-400 text-sm mt-1">We respond within 24 hours</p>
                        </div>
                    </div>

                    <div class="flex items-start group">
                        <div class="w-16 h-16 bg-electric-blue/20 rounded-xl flex items-center justify-center text-electric-blue text-2xl mr-6 flex-shrink-0 group-hover:bg-electric-blue/40 transition duration-300">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <h4 class="text-xl font-heading font-bold text-white uppercase mb-2">Call Us</h4>
                            <p class="text-gray-300 text-lg">+91 98765 43210</p>
                            <p class="text-gray-400 text-sm mt-1">Mon-Sat: 6 AM - 10 PM</p>
                        </div>
                    </div>

                    <div class="flex items-start group">
                        <div class="w-16 h-16 bg-neon-cyan/20 rounded-xl flex items-center justify-center text-neon-cyan text-2xl mr-6 flex-shrink-0 group-hover:bg-neon-cyan/40 transition duration-300">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        <div>
                            <h4 class="text-xl font-heading font-bold text-white uppercase mb-2">Opening Hours</h4>
                            <p class="text-gray-300 text-lg">24/7 Access for Members</p>
                            <p class="text-gray-400 text-sm mt-1">Staff Available: 6 AM - 10 PM</p>
                        </div>
                    </div>
                </div>

                <!-- Social Media -->
                <div class="mt-12 pt-8 border-t border-gray-800">
                    <h4 class="text-white font-bold uppercase tracking-widest mb-6">Follow Us</h4>
                    <div class="flex gap-4">
                        <a href="#" class="w-12 h-12 bg-electric-blue/20 rounded-xl flex items-center justify-center text-electric-blue hover:bg-electric-blue hover:text-black transition duration-300">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-neon-cyan/20 rounded-xl flex items-center justify-center text-neon-cyan hover:bg-neon-cyan hover:text-black transition duration-300">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-electric-blue/20 rounded-xl flex items-center justify-center text-electric-blue hover:bg-electric-blue hover:text-black transition duration-300">
                            <i class="fa-brands fa-twitter"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-neon-cyan/20 rounded-xl flex items-center justify-center text-neon-cyan hover:bg-neon-cyan hover:text-black transition duration-300">
                            <i class="fa-brands fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="glass-card p-10 rounded-xl hover-lift">
                <h3 class="text-3xl font-heading font-bold text-white uppercase tracking-wider mb-8">Send a Message</h3>
                <form action="{{ route('contact.post') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    @if(session('success'))
                        <div class="bg-green-900/50 border border-green-500 text-green-300 px-4 py-3 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="bg-red-900/50 border border-red-500 text-red-300 px-4 py-3 rounded">
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" class="w-full bg-black/50 border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300 placeholder-gray-600" placeholder="Your Name" required>
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" class="w-full bg-black/50 border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300 placeholder-gray-600" placeholder="your@email.com" required>
                        </div>
                    </div>

                    <div>
                        <label for="subject" class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Subject</label>
                        <input type="text" name="subject" id="subject" value="{{ old('subject') }}" class="w-full bg-black/50 border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300 placeholder-gray-600" placeholder="What's this about?" required>
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-bold text-gray-400 uppercase tracking-widest mb-2">Message</label>
                        <textarea name="message" id="message" rows="6" class="w-full bg-black/50 border-2 border-gray-800 text-white px-4 py-3 rounded-xl focus:outline-none focus:border-electric-blue transition duration-300 placeholder-gray-600 resize-none" placeholder="Tell us how we can help..." required>{{ old('message') }}</textarea>
                    </div>

                    <button type="submit" class="w-full bg-electric-blue text-black font-heading font-bold uppercase text-lg tracking-widest py-4 rounded-xl hover:bg-neon-cyan transition duration-300 shadow-glow-blue hover-lift">
                        Send Message <i class="fa-solid fa-arrow-right ml-2"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Map Section (Optional) -->
<section class="py-16 bg-black">
    <div class="max-w-7xl mx-auto px-6">
        <div class="glass-card p-8 rounded-xl">
            <h3 class="text-2xl font-heading font-bold text-white uppercase mb-6 text-center">Find Us</h3>
            <div class="aspect-video bg-gray-900 rounded-xl flex items-center justify-center border-2 border-gray-800">
                <div class="text-center">
                    <i class="fa-solid fa-map-location-dot text-6xl text-electric-blue mb-4"></i>
                    <p class="text-gray-400">123 Fitness Avenue, Sector 5, New Delhi, Delhi 110001</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
