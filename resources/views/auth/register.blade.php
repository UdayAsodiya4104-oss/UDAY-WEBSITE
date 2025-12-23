@extends('layout')

@section('content')
<section class="min-h-screen grid grid-cols-1 md:grid-cols-2">
    <!-- Image Side (Left) -->
    <div class="relative hidden md:block order-2">
        <img src="https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?q=80&w=2070&auto=format&fit=crop" alt="Gym Motivation" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/60 flex items-center justify-center">
            <div class="text-center p-12">
                <h2 class="text-5xl font-heading font-bold text-white uppercase tracking-wider mb-4">Join the Elite</h2>
                <p class="text-gray-300 text-lg">Start your journey today. Access professional plans and expert guidance.</p>
            </div>
        </div>
    </div>

    <!-- Form Side (Right) -->
    <div class="flex items-center justify-center bg-zinc-900 px-6 py-20 order-1">
        <div class="w-full max-w-md">
            <h2 class="text-4xl font-heading font-bold text-white uppercase tracking-widest mb-8 text-center">Create <span class="text-accent">Account</span></h2>
            
            <form action="{{ route('register.post') }}" method="POST" class="space-y-6">
                @csrf
                
                <div>
                    <label for="name" class="block text-sm font-bold text-gray-400 uppercase tracking-wider mb-2">Full Name</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                            <i class="fa-solid fa-user"></i>
                        </span>
                        <input type="text" name="name" id="name" class="w-full bg-black border-2 border-gray-800 text-white pl-10 pr-4 py-3 rounded-xl focus:outline-none focus:border-accent transition duration-300 placeholder-zinc-600" placeholder="John Doe" required>
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-sm font-bold text-gray-400 uppercase tracking-wider mb-2">Email Address</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                            <i class="fa-solid fa-envelope"></i>
                        </span>
                        <input type="email" name="email" id="email" class="w-full bg-black border-2 border-gray-800 text-white pl-10 pr-4 py-3 rounded-xl focus:outline-none focus:border-accent transition duration-300 placeholder-zinc-600" placeholder="you@example.com" required>
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-bold text-gray-400 uppercase tracking-wider mb-2">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" name="password" id="password" class="w-full bg-black border-2 border-gray-800 text-white pl-10 pr-4 py-3 rounded-xl focus:outline-none focus:border-accent transition duration-300 placeholder-zinc-600" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" id="terms" class="w-4 h-4 text-accent bg-black border-zinc-700 rounded-lg focus:ring-accent" required>
                    <label for="terms" class="ml-2 text-sm text-gray-400">I agree to the <a href="#" class="text-accent hover:underline">Terms & Conditions</a></label>
                </div>

                <button type="submit" class="w-full bg-accent text-black font-heading font-bold uppercase text-lg tracking-widest py-4 hover:bg-white transition duration-300 rounded-xl">
                    Register Now
                </button>
            </form>

            <div class="mt-8 text-center border-t border-zinc-800 pt-6">
                <p class="text-gray-400">Already a member? <a href="{{ route('login') }}" class="text-accent font-bold hover:text-white transition uppercase tracking-wide">Log In</a></p>
            </div>
        </div>
    </div>
</section>
@endsection
