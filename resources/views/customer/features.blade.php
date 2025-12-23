@extends('layout')

@section('content')
<!-- Hero Section -->
<section class="relative py-20 bg-zinc-900 overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=2070&auto=format&fit=crop" class="w-full h-full object-cover opacity-20">
        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/80 to-transparent"></div>
    </div>
    <div class="relative max-w-7xl mx-auto px-6 text-center">
        <h1 class="text-5xl md:text-6xl font-heading font-bold text-white uppercase tracking-wider mb-6">World Class <span class="text-accent">Features</span></h1>
        <p class="text-xl text-gray-400 max-w-3xl mx-auto">
            Everything you need to succeed. From premium equipment to luxury amenities, we have it all.
        </p>
    </div>
</section>

<!-- Amenities Grid -->
<section class="py-24 bg-black">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <!-- Feature 1 -->
            <div class="bg-secondary p-8 border-2 border-gray-800 hover:border-accent transition duration-300 group">
                <div class="w-16 h-16 bg-zinc-900 rounded-full flex items-center justify-center text-accent text-3xl mb-6 group-hover:bg-accent group-hover:text-black transition duration-300">
                    <i class="fa-solid fa-dumbbell"></i>
                </div>
                <h3 class="text-2xl font-heading font-bold text-white uppercase mb-4">Premium Equipment</h3>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Train with the best. Our gym is stocked with the latest Hammer Strength and Life Fitness machines to ensure maximum effective muscle targeting.
                </p>
            </div>

            <!-- Feature 2 -->
            <div class="bg-secondary p-8 border-2 border-gray-800 hover:border-accent transition duration-300 group">
                <div class="w-16 h-16 bg-zinc-900 rounded-full flex items-center justify-center text-accent text-3xl mb-6 group-hover:bg-accent group-hover:text-black transition duration-300">
                    <i class="fa-solid fa-heart-pulse"></i>
                </div>
                <h3 class="text-2xl font-heading font-bold text-white uppercase mb-4">Cardio Zone</h3>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Endless endurance options including treadmills, stairmasters, assault bikes, and rowing machines, all equipped with heart rate monitoring.
                </p>
            </div>

            <!-- Feature 3 -->
            <div class="bg-secondary p-8 border-2 border-gray-800 hover:border-accent transition duration-300 group">
                <div class="w-16 h-16 bg-zinc-900 rounded-full flex items-center justify-center text-accent text-3xl mb-6 group-hover:bg-accent group-hover:text-black transition duration-300">
                    <i class="fa-solid fa-users"></i>
                </div>
                <h3 class="text-2xl font-heading font-bold text-white uppercase mb-4">Group Classes</h3>
                <p class="text-gray-400 text-sm leading-relaxed">
                    From high-intensity HIIT to calming Yoga, our scheduled group classes keep you motivated and engaged with the community.
                </p>
            </div>

            <!-- Feature 4 -->
            <div class="bg-secondary p-8 border-2 border-gray-800 hover:border-accent transition duration-300 group">
                <div class="w-16 h-16 bg-zinc-900 rounded-full flex items-center justify-center text-accent text-3xl mb-6 group-hover:bg-accent group-hover:text-black transition duration-300">
                    <i class="fa-solid fa-user-ninja"></i>
                </div>
                <h3 class="text-2xl font-heading font-bold text-white uppercase mb-4">Personal Training</h3>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Get 1-on-1 coaching from certified professionals who build custom plans tailored to your specific body type and goals.
                </p>
            </div>

            <!-- Feature 5 -->
            <div class="bg-secondary p-8 border-2 border-gray-800 hover:border-accent transition duration-300 group">
                <div class="w-16 h-16 bg-zinc-900 rounded-full flex items-center justify-center text-accent text-3xl mb-6 group-hover:bg-accent group-hover:text-black transition duration-300">
                    <i class="fa-solid fa-hot-tub-person"></i>
                </div>
                <h3 class="text-2xl font-heading font-bold text-white uppercase mb-4">Sauna & Steam</h3>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Recover faster and relax after a hard workout in our luxury steam rooms and saunas, available to all premium members.
                </p>
            </div>

            <!-- Feature 6 -->
            <div class="bg-secondary p-8 border-2 border-gray-800 hover:border-accent transition duration-300 group">
                <div class="w-16 h-16 bg-zinc-900 rounded-full flex items-center justify-center text-accent text-3xl mb-6 group-hover:bg-accent group-hover:text-black transition duration-300">
                    <i class="fa-solid fa-mobile-screen"></i>
                </div>
                <h3 class="text-2xl font-heading font-bold text-white uppercase mb-4">Smart App</h3>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Track your workouts, diet, and BMI progress directly from our custom app. Book classes and manage your membership on the go.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="bg-accent py-16">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-heading font-bold text-black uppercase tracking-wider mb-6">Ready to Experience It?</h2>
        <a href="{{ route('plans') }}" class="inline-block px-10 py-4 bg-black text-white font-heading font-bold uppercase text-lg tracking-widest hover:bg-zinc-800 transition duration-300">
            Check Our Plans
        </a>
    </div>
</section>
@endsection
